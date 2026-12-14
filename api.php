<?php
error_reporting(0);
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/mikrotik.php';

function api_response($status, $data = [], $httpCode = 200) {
    http_response_code($httpCode);
    echo json_encode(array_merge(['status' => $status], $data), JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function api_connect_router() {
    $router = get_active_router();
    if (empty($router['connected']) || empty($router['host'])) {
        api_response('error', ['message' => 'Silakan hubungkan MikroTik terlebih dahulu.'], 401);
    }
    $mk = new MikrotikAPI();
    if (!$mk->connectRouter($router)) {
        api_response('error', ['message' => 'Koneksi MikroTik gagal: ' . $mk->getLastError()], 503);
    }
    return $mk;
}

function api_require_post() {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        api_response('error', ['message' => 'Metode request tidak diizinkan.'], 405);
    }
    if (!validate_csrf_request()) {
        api_response('error', ['message' => 'Token keamanan tidak valid. Muat ulang halaman dan coba lagi.'], 403);
    }
}

function api_rate_limit_valid($rateLimit) {
    return $rateLimit === '' || preg_match('/^\d+(?:\.\d+)?[kKmMgG]?\/\d+(?:\.\d+)?[kKmMgG]?$/', $rateLimit) === 1;
}

function api_voucher_code($characters, $length) {
    $code = '';
    $max = strlen($characters) - 1;
    for ($i = 0; $i < $length; $i++) {
        $code .= $characters[random_int(0, $max)];
    }
    return $code;
}

function api_find_customer($customers, $identifier) {
    foreach ($customers as $customer) {
        if (strcasecmp($customer['username'] ?? '', $identifier) === 0 ||
            strcasecmp($customer['id'] ?? '', $identifier) === 0 ||
            strcasecmp($customer['whatsapp'] ?? '', $identifier) === 0) {
            return $customer;
        }
    }
    return null;
}

$action = $_GET['action'] ?? '';

if ($action === 'check_session') {
    $router = get_active_router();
    $connected = !empty($router['connected']);
    unset($router['pass']);
    api_response('success', [
        'connected' => $connected,
        'router' => $connected ? $router : null,
        'csrf_token' => csrf_token()
    ]);
}

if ($action === 'login_router') {
    api_require_post();
    $host = trim((string)($_POST['host'] ?? ''));
    $user = trim((string)($_POST['user'] ?? ''));
    $pass = (string)($_POST['pass'] ?? '');
    if ($host === '' || $user === '') {
        api_response('error', ['message' => 'Host dan username router wajib diisi.'], 422);
    }

    $clean = sanitize_router_host($host);
    $mk = new MikrotikAPI();
    if (!$mk->connect($clean['host'], $clean['port'], $user, $pass)) {
        api_response('error', ['message' => 'Gagal login ke MikroTik: ' . $mk->getLastError()], 503);
    }
    $identity = $mk->queryPrint('/system/identity/print');
    $routerName = $identity[0]['name'] ?? 'MikroTik';
    $mk->disconnect();
    $router = set_active_router($clean['host'], $clean['port'], $user, $pass, $routerName, $routerName);
    unset($router['pass']);
    api_response('success', ['router' => $router, 'csrf_token' => csrf_token()]);
}

if ($action === 'logout_router') {
    api_require_post();
    destroy_active_router();
    api_response('success');
}

if ($action === 'ping_router') {
    $mk = api_connect_router();
    $identity = $mk->queryPrint('/system/identity/print');
    $resource = $mk->queryPrint('/system/resource/print');
    $error = $mk->getLastError();
    $mk->disconnect();
    if ($error !== '') api_response('error', ['message' => $error], 502);
    $router = get_active_router();
    api_response('success', [
        'router' => $identity[0]['name'] ?? ($router['nama'] ?? 'MikroTik'),
        'host' => $router['host'] ?? '',
        'uptime' => $resource[0]['uptime'] ?? '-',
        'cpu_load' => $resource[0]['cpu-load'] ?? '-'
    ]);
}

if ($action === 'list_profiles') {
    $service = strtoupper((string)($_GET['service'] ?? ''));
    $mk = api_connect_router();
    $profiles = $mk->pullProfiles($service);
    $error = $mk->getLastError();
    $mk->disconnect();
    if ($profiles === false || $error !== '') {
        api_response('error', ['message' => $error ?: 'Gagal membaca profile dari MikroTik.'], 502);
    }
    api_response('success', ['profiles' => $profiles]);
}

if ($action === 'save_profile') {
    api_require_post();
    $service = strtoupper(trim((string)($_POST['service'] ?? '')));
    $name = trim((string)($_POST['name'] ?? ''));
    $rateLimit = trim((string)($_POST['rate_limit'] ?? ''));
    $profileId = trim((string)($_POST['profile_id'] ?? ''));
    if (!api_rate_limit_valid($rateLimit)) {
        api_response('error', ['message' => 'Format bandwidth tidak valid.'], 422);
    }

    $mk = api_connect_router();
    $ok = $mk->saveProfile($service, $name, $rateLimit, $profileId);
    $error = $mk->getLastError();
    $mk->disconnect();
    if (!$ok) api_response('error', ['message' => $error ?: 'Gagal menyimpan profile di MikroTik.'], 422);
    api_response('success', ['message' => 'Profile berhasil disimpan di MikroTik.']);
}

if ($action === 'delete_profile') {
    api_require_post();
    $service = strtoupper(trim((string)($_POST['service'] ?? '')));
    $profileId = trim((string)($_POST['profile_id'] ?? ''));
    $mk = api_connect_router();
    $ok = $mk->deleteProfile($service, $profileId);
    $error = $mk->getLastError();
    $mk->disconnect();
    if (!$ok) api_response('error', ['message' => $error ?: 'Gagal menghapus profile dari MikroTik.'], 422);
    api_response('success', ['message' => 'Profile berhasil dihapus dari MikroTik.']);
}

if ($action === 'save_user') {
    api_require_post();
    $service = strtoupper(trim((string)($_POST['tipe_layanan'] ?? '')));
    $username = trim((string)($_POST['username'] ?? ''));
    $profile = trim((string)($_POST['profile'] ?? 'default'));
    $rateLimit = trim((string)($_POST['rate_limit'] ?? ''));
    $accountStatus = (string)($_POST['status'] ?? 'Aktif');
    if (!in_array($service, ['PPPOE', 'HOTSPOT', 'IP_ISOLIR', 'IP_BINDING'], true) ||
        $username === '' || strlen($username) > 64 || preg_match('/[\r\n]/', $username) ||
        !in_array($accountStatus, ['Aktif', 'Isolir'], true)) {
        api_response('error', ['message' => 'Tipe layanan atau username tidak valid.'], 422);
    }
    if (!api_rate_limit_valid($rateLimit)) {
        api_response('error', ['message' => 'Format bandwidth tidak valid.'], 422);
    }

    $mk = api_connect_router();
    if ($service === 'PPPOE' || $service === 'HOTSPOT') {
        $profiles = $mk->pullProfiles($service);
        if ($profiles === false) {
            $error = $mk->getLastError();
            $mk->disconnect();
            api_response('error', ['message' => 'Gagal membaca daftar profile MikroTik: ' . $error], 502);
        }
        $profileExists = false;
        if (is_array($profiles)) {
            foreach ($profiles as $available) {
                if ($available['name'] === $profile) {
                    $profileExists = true;
                    $rateLimit = $available['rate_limit'];
                    break;
                }
            }
        }
        if ($service === 'PPPOE' && strcasecmp($profile, 'ISOLIR') === 0) {
            $profileExists = false;
        }
        if (!$profileExists) {
            $mk->disconnect();
            api_response('error', ['message' => 'Pilih profile yang tersedia pada MikroTik untuk layanan ini.'], 422);
        }
    }

    $data = [
        'username' => $username,
        'password' => (string)($_POST['password'] ?? ''),
        'profile' => $profile,
        'original_profile' => $profile,
        'rate_limit' => $rateLimit,
        'remote_ip' => trim((string)($_POST['remote_ip'] ?? '')),
        'ip_target' => trim((string)($_POST['ip_target'] ?? '')),
        'mac_address' => strtoupper(trim((string)($_POST['mac_address'] ?? ''))),
        'nama' => trim((string)($_POST['nama'] ?? '')),
        'alamat' => trim((string)($_POST['alamat'] ?? '')),
        'whatsapp' => trim((string)($_POST['whatsapp'] ?? '')),
        'paket' => trim((string)($_POST['paket'] ?? '')),
        'harga' => (int)($_POST['harga'] ?? 0),
        'jatuh_tempo' => trim((string)($_POST['jatuh_tempo'] ?? '')),
        'komentar_lama' => trim((string)($_POST['komentar_lama'] ?? '')),
        'status' => $accountStatus
    ];
    if (($service === 'PPPOE' || $service === 'HOTSPOT') && $data['password'] === '') {
        $mk->disconnect();
        api_response('error', ['message' => 'Password wajib diisi untuk akun PPPoE dan Hotspot.'], 422);
    }

    $ok = $mk->syncCustomerRouter($service, 'save', $data);
    $error = $mk->getLastError();
    $mk->disconnect();
    if (!$ok) api_response('error', ['message' => $error ?: 'Gagal menyimpan akun ke MikroTik.'], 502);
    api_response('success', ['message' => 'Akun berhasil disimpan dan disinkronkan ke MikroTik.']);
}

if ($action === 'toggle_isolir') {
    api_require_post();
    $username = trim((string)($_POST['username'] ?? ''));
    $service = strtoupper(trim((string)($_POST['tipe_layanan'] ?? '')));
    $mk = api_connect_router();
    $customers = $mk->pullAllRouterUsers();
    $customer = null;
    foreach ($customers as $entry) {
        if (strcasecmp($entry['username'] ?? '', $username) === 0 &&
            strtoupper($entry['tipe_layanan'] ?? '') === $service) {
            $customer = $entry;
            break;
        }
    }
    if (!$customer) {
        $mk->disconnect();
        api_response('error', ['message' => 'Akun tidak ditemukan di MikroTik.'], 404);
    }
    $customer['status'] = ($customer['status'] ?? '') === 'Aktif' ? 'Isolir' : 'Aktif';
    $ok = $mk->syncCustomerRouter($service, 'toggle', $customer);
    $error = $mk->getLastError();
    $mk->disconnect();
    if (!$ok) api_response('error', ['message' => $error ?: 'Gagal mengubah status akun.'], 502);
    api_response('success', ['new_status' => $customer['status'], 'message' => 'Status akun berhasil diperbarui.']);
}

if ($action === 'delete_user') {
    api_require_post();
    $username = trim((string)($_POST['username'] ?? ''));
    $service = strtoupper(trim((string)($_POST['tipe_layanan'] ?? '')));
    $mk = api_connect_router();
    $customers = $mk->pullAllRouterUsers();
    $customer = null;
    foreach ($customers as $entry) {
        if (strcasecmp($entry['username'] ?? '', $username) === 0 &&
            strtoupper($entry['tipe_layanan'] ?? '') === $service) {
            $customer = $entry;
            break;
        }
    }
    if (!$customer) {
        $mk->disconnect();
        api_response('error', ['message' => 'Akun tidak ditemukan di MikroTik.'], 404);
    }
    $ok = $mk->syncCustomerRouter($service, 'delete', $customer);
    $error = $mk->getLastError();
    $mk->disconnect();
    if (!$ok) api_response('error', ['message' => $error ?: 'Gagal menghapus akun dari MikroTik.'], 502);
    api_response('success', ['message' => 'Akun berhasil dihapus dari MikroTik.']);
}

if ($action === 'generate_vouchers') {
    api_require_post();
    $qty = filter_var($_POST['qty'] ?? null, FILTER_VALIDATE_INT);
    $charLength = filter_var($_POST['char_len'] ?? null, FILTER_VALIDATE_INT);
    $prefix = strtoupper(trim((string)($_POST['prefix'] ?? '')));
    $batchName = strtoupper(trim(preg_replace('/[^A-Z0-9_-]+/i', '-', trim((string)($_POST['custom_batch'] ?? ''))), '-'));
    $mode = (string)($_POST['mode'] ?? 'same');
    $profile = trim((string)($_POST['profile'] ?? 'default'));
    $timeLimit = trim((string)($_POST['time_limit'] ?? ''));
    $price = filter_var($_POST['harga'] ?? 0, FILTER_VALIDATE_INT);
    $type = (string)($_POST['char_type'] ?? 'mix');
    if ($qty === false || $qty < 1 || $qty > 200 || !in_array($charLength, [4, 5, 6], true) ||
        strlen($prefix) > 32 || preg_match('/[^A-Z0-9_-]/', $prefix) ||
        strlen($batchName) > 32 ||
        !in_array($mode, ['same', 'diff'], true) || !in_array($type, ['mix', 'num', 'lower'], true) ||
        $price === false || $price < 0 ||
        ($timeLimit !== '' && preg_match('/^(?:\d+[wdhms])+$/', $timeLimit) !== 1)) {
        api_response('error', ['message' => 'Pengaturan voucher tidak valid. Periksa jumlah, prefix, karakter, harga, dan limit waktunya.'], 422);
    }

    $mk = api_connect_router();
    $profiles = $mk->pullProfiles('HOTSPOT');
    if ($profiles === false) {
        $error = $mk->getLastError();
        $mk->disconnect();
        api_response('error', ['message' => 'Gagal membaca profile Hotspot: ' . $error], 502);
    }
    $profileExists = false;
    if (is_array($profiles)) {
        foreach ($profiles as $available) {
            if ($available['name'] === $profile) {
                $profileExists = true;
                break;
            }
        }
    }
    if (!$profileExists) {
        $mk->disconnect();
        api_response('error', ['message' => 'Pilih profile Hotspot yang tersedia di MikroTik.'], 422);
    }

    $existing = [];
    foreach ($mk->queryPrint('/ip/hotspot/user/print') as $user) {
        if (!empty($user['name'])) $existing[strtolower($user['name'])] = true;
    }
    if ($mk->getLastError() !== '') {
        $error = $mk->getLastError();
        $mk->disconnect();
        api_response('error', ['message' => 'Gagal memeriksa akun Hotspot: ' . $error], 502);
    }
    $characters = $type === 'num' ? '0123456789' : ($type === 'lower' ? 'abcdefghijklmnopqrstuvwxyz' : 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789');
    $vouchers = [];
    $attempts = 0;
    while (count($vouchers) < $qty && $attempts < $qty * 20) {
        $attempts++;
        $username = $prefix . api_voucher_code($characters, $charLength);
        $key = strtolower($username);
        if (isset($existing[$key])) continue;
        $existing[$key] = true;
        $password = $mode === 'same' ? $username : api_voucher_code($characters, $charLength);
        $vouchers[] = [
            'username' => $username,
            'password' => $password,
            'profile' => $profile,
            'time_limit' => $timeLimit,
            'harga' => $price
        ];
    }
    if (count($vouchers) !== $qty) {
        $mk->disconnect();
        api_response('error', ['message' => 'Tidak berhasil membuat kode voucher unik. Ubah prefix atau panjang karakter.'], 422);
    }

    $stamp = date('ymdHis');
    $batchId = ($batchName !== '' ? $batchName : 'VCH') . '-' . $stamp;
    $comment = 'BATCH:' . $batchId . ' PRICE:' . $price;
    $created = $mk->batchCreateHotspotUsers($vouchers, $profile, $comment);
    if ($created !== $qty) {
        $mk->removeHotspotVouchersByPattern('BATCH:' . $batchId);
        $mk->disconnect();
        api_response('error', ['message' => "Hanya {$created} dari {$qty} voucher yang berhasil dibuat; batch tersebut sudah dibersihkan dari router."], 502);
    }
    $mk->disconnect();
    api_response('success', [
        'message' => "{$qty} voucher berhasil dibuat di MikroTik.",
        'batch_id' => $batchId,
        'vouchers' => array_map(function($voucher) use ($batchId) {
            $voucher['batch_id'] = $batchId;
            return $voucher;
        }, $vouchers)
    ]);
}

if ($action === 'get_vouchers') {
    $mk = api_connect_router();
    $vouchers = $mk->pullAllVouchers();
    $error = $mk->getLastError();
    $mk->disconnect();
    if ($error !== '') api_response('error', ['message' => $error], 502);
    api_response('success', ['data' => $vouchers]);
}

if ($action === 'delete_voucher_single') {
    api_require_post();
    $username = trim((string)($_POST['username'] ?? ''));
    $mk = api_connect_router();
    $vouchers = $mk->pullAllVouchers();
    $isVoucher = false;
    foreach ($vouchers as $voucher) {
        if (($voucher['username'] ?? '') === $username) {
            $isVoucher = true;
            break;
        }
    }
    $ok = $isVoucher ? $mk->removeHotspotVoucherSingle($username) : false;
    $mk->disconnect();
    if (!$ok) api_response('error', ['message' => 'Voucher tidak ditemukan atau gagal dihapus.'], 404);
    api_response('success', ['message' => 'Voucher berhasil dihapus dari MikroTik.']);
}

if ($action === 'delete_voucher_batch') {
    api_require_post();
    $batchId = trim((string)($_POST['batch_id'] ?? ''));
    $mk = api_connect_router();
    $vouchers = $mk->pullAllVouchers();
    $batchExists = false;
    foreach ($vouchers as $voucher) {
        if (($voucher['batch_id'] ?? '') === $batchId) {
            $batchExists = true;
            break;
        }
    }
    $deleted = $batchExists ? $mk->removeHotspotVouchersByPattern('BATCH:' . $batchId) : 0;
    $mk->disconnect();
    if (!$deleted) api_response('error', ['message' => 'Batch voucher tidak ditemukan atau gagal dihapus.'], 404);
    api_response('success', ['message' => "{$deleted} voucher dari batch {$batchId} berhasil dihapus."]);
}

if ($action === 'add_voucher_uptime') {
    api_require_post();
    $username = trim((string)($_POST['username'] ?? ''));
    $extraTime = trim((string)($_POST['extra_time'] ?? ''));
    if (preg_match('/^(?:\d+[wdhms])+$/', $extraTime) !== 1) {
        api_response('error', ['message' => 'Format tambahan waktu tidak valid.'], 422);
    }
    $mk = api_connect_router();
    $vouchers = $mk->pullAllVouchers();
    $isVoucher = false;
    foreach ($vouchers as $voucher) {
        if (($voucher['username'] ?? '') === $username) {
            $isVoucher = true;
            break;
        }
    }
    $ok = $isVoucher ? $mk->addVoucherUptime($username, $extraTime) : false;
    $mk->disconnect();
    if (!$ok) api_response('error', ['message' => 'Voucher tidak ditemukan atau waktu gagal ditambahkan.'], 404);
    api_response('success', ['message' => 'Waktu voucher berhasil ditambahkan.']);
}

if ($action === 'get_settings') {
    api_response('success', ['settings' => get_app_settings()]);
}

if ($action === 'save_settings') {
    api_require_post();
    $isolirMode = strtoupper((string)($_POST['isolir_mode'] ?? 'DROP'));
    $timeMode = (string)($_POST['time_mode'] ?? 'auto');
    $proxyPort = filter_var($_POST['proxy_port'] ?? 8080, FILTER_VALIDATE_INT);
    $httpPort = filter_var($_POST['landing_http_port'] ?? 80, FILTER_VALIDATE_INT);
    $manualDiff = filter_var($_POST['manual_time_diff'] ?? 0, FILTER_VALIDATE_INT);
    if (!in_array($isolirMode, ['DROP', 'PROXY'], true) || !in_array($timeMode, ['auto', 'manual'], true) ||
        $proxyPort === false || $proxyPort < 1 || $proxyPort > 65535 ||
        $httpPort === false || $httpPort < 1 || $httpPort > 65535 || $manualDiff === false) {
        api_response('error', ['message' => 'Pengaturan yang dikirim tidak valid.'], 422);
    }
    $settings = [
        'isolir_mode' => $isolirMode,
        'proxy_port' => $proxyPort,
        'landing_http_port' => $httpPort,
        'time_mode' => $timeMode,
        'manual_time_diff' => $manualDiff
    ];
    $mk = api_connect_router();
    $ok = $mk->setupIsolirFirewallRules($isolirMode, $proxyPort);
    $error = $mk->getLastError();
    $mk->disconnect();
    if (!$ok) api_response('error', ['message' => $error ?: 'Gagal menerapkan pengaturan isolir pada MikroTik.'], 502);
    $settings = save_app_settings($settings);
    api_response('success', ['message' => 'Pengaturan berhasil disimpan dan diterapkan.', 'settings' => $settings]);
}

if ($action === 'get_network_health') {
    $mk = api_connect_router();
    $resource = $mk->queryPrint('/system/resource/print');
    $interfaces = $mk->pullInterfaces();
    $active = $mk->pullActiveConnections();
    $leases = $mk->pullDhcpLeases();
    $error = $mk->getLastError();
    $mk->disconnect();
    if ($error !== '') api_response('error', ['message' => $error], 502);
    api_response('success', [
        'resource' => $resource[0] ?? [],
        'interfaces' => $interfaces,
        'active_connections' => $active,
        'dhcp_leases' => $leases
    ]);
}

if ($action === 'set_interface_status') {
    api_require_post();
    $name = trim((string)($_POST['name'] ?? ''));
    $disabled = (string)($_POST['disabled'] ?? '');
    if ($name === '' || !in_array($disabled, ['yes', 'no'], true)) {
        api_response('error', ['message' => 'Interface atau status tidak valid.'], 422);
    }
    $mk = api_connect_router();
    $ok = $mk->setInterfaceDisabled($name, $disabled === 'yes');
    $error = $mk->getLastError();
    $mk->disconnect();
    if (!$ok) api_response('error', ['message' => $error ?: 'Gagal mengubah status interface.'], 502);
    api_response('success', ['message' => 'Status interface berhasil diperbarui.']);
}

if ($action === 'kick_active') {
    api_require_post();
    $username = trim((string)($_POST['username'] ?? ''));
    $service = strtoupper(trim((string)($_POST['service'] ?? '')));
    if ($username === '' || !in_array($service, ['PPPOE', 'HOTSPOT'], true)) {
        api_response('error', ['message' => 'Akun aktif tidak valid.'], 422);
    }
    $mk = api_connect_router();
    $ok = $mk->kickActiveConnection($username, $service);
    $error = $mk->getLastError();
    $mk->disconnect();
    if (!$ok) api_response('error', ['message' => $error ?: 'Gagal memutus sesi aktif.'], 502);
    api_response('success', ['message' => "Sesi {$username} berhasil diputus."]);
}

if ($action === 'get_presets') {
    $proxyPreset = <<<'HTML'
<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Akses Internet Terisolir</title><style>body{font:16px system-ui;background:#0f172a;color:#e2e8f0;display:grid;place-items:center;min-height:100vh;margin:0}.card{max-width:480px;padding:32px;border:1px solid #334155;border-radius:20px;background:#1e293b;text-align:center}h1{color:#fbbf24}p{line-height:1.6}</style><main class="card"><h1>Akses Internet Terisolir</h1><p>Layanan internet Anda sementara dibatasi karena tagihan belum dibayar. Silakan hubungi pengelola jaringan untuk informasi pembayaran dan aktivasi kembali.</p></main></html>
HTML;
    $voucherPreset = <<<'HTML'
<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Voucher WiFi</title><style>body{font:16px system-ui;background:#f1f5f9;color:#0f172a;display:grid;place-items:center;min-height:100vh;margin:0}.card{max-width:480px;padding:32px;border-radius:20px;background:#fff;box-shadow:0 12px 40px #0f172a22;text-align:center}h1{color:#2563eb}input,button{box-sizing:border-box;width:100%;padding:12px;margin:6px 0;border-radius:10px;border:1px solid #cbd5e1}button{background:#2563eb;color:#fff;font-weight:700}</style><main class="card"><h1>WiFi RTRW-Net</h1><form action="$(link-login-only)" method="post"><input name="username" placeholder="Kode voucher" required><input name="password" placeholder="Password"><input type="hidden" name="dst" value="$(link-orig)"><input type="hidden" name="popup" value="true"><button type="submit">Hubungkan</button></form></main></html>
HTML;
    api_response('success', ['proxy_preset' => $proxyPreset, 'voucher_preset' => $voucherPreset]);
}

if ($action === 'client_cek') {
    api_require_post();
    $identifier = trim((string)($_POST['query'] ?? ''));
    if ($identifier === '') api_response('error', ['message' => 'Masukkan ID pelanggan atau WhatsApp.'], 422);
    $mk = api_connect_router();
    $customers = $mk->pullAllRouterUsers();
    $error = $mk->getLastError();
    $mk->disconnect();
    if ($error !== '') api_response('error', ['message' => $error], 502);
    $customer = api_find_customer($customers, $identifier);
    if (!$customer) api_response('error', ['message' => 'Data pelanggan tidak ditemukan.'], 404);
    api_response('success', ['pelanggan' => $customer]);
}

if ($action === 'confirm_payment') {
    api_require_post();
    $username = trim((string)($_POST['username'] ?? ''));
    $mk = api_connect_router();
    $customers = $mk->pullAllRouterUsers();
    $customer = api_find_customer($customers, $username);
    if (!$customer) {
        $mk->disconnect();
        api_response('error', ['message' => 'Akun pelanggan tidak ditemukan.'], 404);
    }
    $baseDate = (!empty($customer['jatuh_tempo']) && $customer['jatuh_tempo'] > date('Y-m-d'))
        ? $customer['jatuh_tempo'] : date('Y-m-d');
    $customer['jatuh_tempo'] = date('Y-m-d', strtotime($baseDate . ' +30 days'));
    $customer['status'] = 'Aktif';
    $ok = $mk->syncCustomerRouter($customer['tipe_layanan'], 'toggle', $customer);
    $error = $mk->getLastError();
    $mk->disconnect();
    if (!$ok) api_response('error', ['message' => $error ?: 'Gagal mengaktifkan kembali akun pelanggan.'], 502);
    api_response('success', ['message' => "Pembayaran {$username} dikonfirmasi. Tempo diperpanjang sampai {$customer['jatuh_tempo']}."]);
}

if ($action === 'run_scheduler') {
    api_require_post();
    $settings = get_app_settings();
    if (empty($settings['auto_isolir'])) {
        api_response('success', ['message' => 'Auto-isolir dinonaktifkan di pengaturan.', 'total_isolated' => 0, 'isolated_users' => []]);
    }
    $graceDays = max(0, (int)($settings['grace_days'] ?? GRACE_PERIOD_DAYS));
    $cutoff = date('Y-m-d', strtotime('-' . $graceDays . ' days'));
    $mk = api_connect_router();
    $customers = $mk->pullAllRouterUsers();
    $isolated = [];
    foreach ($customers as $customer) {
        if (($customer['status'] ?? '') !== 'Aktif' || empty($customer['jatuh_tempo']) ||
            $customer['jatuh_tempo'] > $cutoff) continue;
        $customer['status'] = 'Isolir';
        if ($mk->syncCustomerRouter($customer['tipe_layanan'], 'toggle', $customer)) {
            $isolated[] = $customer['username'];
        } else {
            $error = $mk->getLastError();
            $mk->disconnect();
            api_response('error', ['message' => 'Gagal mengisolir ' . $customer['username'] . ': ' . ($error ?: 'RouterOS menolak perubahan.')], 502);
        }
    }
    $mk->disconnect();
    api_response('success', [
        'message' => 'Pemeriksaan jatuh tempo selesai.',
        'total_isolated' => count($isolated),
        'isolated_users' => $isolated
    ]);
}

if ($action === 'dashboard_data') {
    $mk = api_connect_router();
    $customers = $mk->pullAllRouterUsers();
    $error = $mk->getLastError();
    if ($error !== '') {
        $mk->disconnect();
        api_response('error', ['message' => $error], 502);
    }
    $logs = $mk->pullRecentLogs(15);
    $mk->disconnect();
    $active = 0;
    $isolir = 0;
    $income = 0;
    foreach ($customers as $customer) {
        if (($customer['status'] ?? '') === 'Aktif') $active++;
        if (($customer['status'] ?? '') === 'Isolir') $isolir++;
        if (($customer['status'] ?? '') === 'Aktif') $income += (int)($customer['harga'] ?? 0);
    }
    api_response('success', ['data' => [
        'pelanggan' => $customers,
        'total_user' => count($customers),
        'aktif' => $active,
        'isolir' => $isolir,
        'pendapatan' => $income,
        'logs' => array_map(function($log) {
            return ['aksi' => $log['message'] ?? ($log['topics'] ?? 'RouterOS'), 'waktu' => $log['time'] ?? ''];
        }, $logs)
    ]]);
}

api_response('error', ['message' => 'Aksi API tidak tersedia: ' . $action], 404);
