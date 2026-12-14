<?php
// api.php - High-Performance Stateless Multi-Router Controller (Scale 500+ Users & Direct Shot Engine)
error_reporting(0);
ini_set('display_errors', '0');

// Deteksi eksekusi via CLI (Crontab Termux) atau HTTP Browser
if (php_sapi_name() === 'cli') {
    parse_str(implode('&', array_slice($argv, 1)), $_CLI_ARGS);
    $action = $_CLI_ARGS['action'] ?? ($argv[1] ?? '');
} else {
    header('Content-Type: application/json; charset=utf-8');
    $action = $_GET['action'] ?? ($_POST['action'] ?? '');
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/mikrotik.php';

// Helper Sesi Log Aktivitas Sementara di Memori Sesi
function log_activity($pesan) {
    if (!isset($_SESSION['sys_logs']) || !is_array($_SESSION['sys_logs'])) {
        $_SESSION['sys_logs'] = [];
    }
    array_unshift($_SESSION['sys_logs'], [
        'waktu' => date('Y-m-d H:i:s'),
        'aksi'  => $pesan
    ]);
    if (count($_SESSION['sys_logs']) > 30) {
        array_pop($_SESSION['sys_logs']);
    }
}

// Helper Pengosongan Cache Memori (Auto-Flush)
function flush_dashboard_cache() {
    unset($_SESSION['dashboard_cache']);
    unset($_SESSION['dashboard_cache_time']);
}

// Helper Generator Kode Acak Voucher
function generate_random_code($len = 4, $type = 'mix') {
    if ($type === 'num') {
        $chars = '23456789';
    } elseif ($type === 'lower') {
        $chars = 'abcdefghjkmnpqrstuvwxyz';
    } else {
        $chars = '23456789abcdefghjkmnpqrstuvwxyz';
    }
    $out = '';
    $max = strlen($chars) - 1;
    for ($i = 0; $i < $len; $i++) {
        $out .= $chars[random_int(0, $max)];
    }
    return $out;
}

// Ambil konfigurasi router aktif dari sesi login
$activeRouter = get_active_router();

// -------------------------------------------------------------
// 1. MANAJEMEN AUTENTIKASI & SESI ROUTER
// -------------------------------------------------------------
if ($action === 'login_router') {
    $rawHost = trim($_POST['host'] ?? '');
    $user    = trim($_POST['user'] ?? '');
    $pass    = (string)($_POST['pass'] ?? '');

    if (empty($rawHost) || empty($user)) {
        echo json_encode(['status' => 'error', 'message' => 'Host/IP Router dan Username wajib diisi!']);
        exit;
    }

    $clean = sanitize_router_host($rawHost);
    $mk = new MikrotikAPI();

    if ($mk->connect($clean['host'], $clean['port'], $user, $pass)) {
        $identity = $mk->queryPrint('/system/identity/print', ['=.proplist=name']);
        $routerName = !empty($identity[0]['name']) ? $identity[0]['name'] : 'MikroTik CHR';
        
        // Setup firewall isolir awal sesuai konfigurasi sistem
        $appSettings = get_app_settings();
        $mk->setupIsolirFirewallRules($appSettings['isolir_mode'] ?? 'DROP', $appSettings['proxy_port'] ?? 8080);
        $mk->disconnect();

        flush_dashboard_cache();
        set_active_router($clean['host'], $clean['port'], $user, $pass, $routerName);
        log_activity("Berhasil login ke router: $routerName ({$clean['host']}:{$clean['port']})");

        echo json_encode([
            'status'  => 'success',
            'message' => "Terhubung ke MikroTik [$routerName]!",
            'router'  => get_active_router()
        ]);
    } else {
        echo json_encode([
            'status'  => 'error',
            'message' => "Gagal terhubung ke {$clean['host']}:{$clean['port']}. Periksa host dan password!"
        ]);
    }
    exit;
}

if ($action === 'logout_router') {
    log_activity("Keluar dari sesi router.");
    flush_dashboard_cache();
    destroy_active_router();
    echo json_encode(['status' => 'success', 'message' => 'Sesi koneksi router telah ditutup.']);
    exit;
}

if ($action === 'check_session') {
    $router = get_active_router();
    $isOnline = false;

    if (!empty($router['connected'])) {
        $mk = new MikrotikAPI();
        if ($mk->connectRouter($router)) {
            $isOnline = true;
            $mk->disconnect();
        }
    }

    echo json_encode([
        'status'      => 'success',
        'connected'   => $isOnline,
        'router'      => $router,
        'system_time' => get_current_system_time(),
        'settings'    => get_app_settings()
    ]);
    exit;
}

// -------------------------------------------------------------
// 2. PING ROUTER STATUS, HARDWARE INFO & WAKTU SISTEM
// -------------------------------------------------------------
if ($action === 'ping_router') {
    $mk = new MikrotikAPI();
    if ($mk->connectRouter($activeRouter)) {
        $res = $mk->queryPrint('/system/resource/print', [
            '=.proplist=version,uptime,cpu-load,free-memory'
        ]);
        $resource = $res[0] ?? [];
        $mk->disconnect();

        echo json_encode([
            'status'      => 'success',
            'message'     => 'Online',
            'router'      => $activeRouter['nama'],
            'host'        => $activeRouter['host'] . ':' . $activeRouter['port'],
            'version'     => $resource['version'] ?? 'RouterOS',
            'uptime'      => $resource['uptime'] ?? '-',
            'cpu_load'    => ($resource['cpu-load'] ?? 0) . '%',
            'free_ram'    => round(($resource['free-memory'] ?? 0) / 1048576, 1) . ' MB',
            'system_time' => get_current_system_time()
        ]);
    } else {
        echo json_encode([
            'status'      => 'error',
            'message'     => 'Offline',
            'router'      => $activeRouter['nama'],
            'host'        => $activeRouter['host'] . ':' . $activeRouter['port'],
            'system_time' => get_current_system_time()
        ]);
    }
    exit;
}

// -------------------------------------------------------------
// 3. DASHBOARD DATA (HIGH-PERFORMANCE WITH MICRO CACHE)
// -------------------------------------------------------------
if ($action === 'dashboard_data') {
    $force = !empty($_GET['force']) || !empty($_POST['force']);
    $now   = time();

    // Micro-Caching 3 Detik
    if (!$force && !empty($_SESSION['dashboard_cache']) && ($now - (int)($_SESSION['dashboard_cache_time'] ?? 0) <= 3)) {
        echo json_encode(['status' => 'success', 'data' => $_SESSION['dashboard_cache'], 'source' => 'cache']);
        exit;
    }

    $mk = new MikrotikAPI();
    if (!$mk->connectRouter($activeRouter)) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Router sedang offline atau belum login.',
            'data'    => [
                'active_router' => $activeRouter,
                'total_user'    => 0,
                'aktif'         => 0,
                'isolir'        => 0,
                'pendapatan'    => 0,
                'stats_service' => ['PPPOE' => 0, 'HOTSPOT' => 0, 'IP_ISOLIR' => 0, 'IP_BINDING' => 0],
                'pelanggan'     => [],
                'vouchers'      => [],
                'logs'          => $_SESSION['sys_logs'] ?? [],
                'system_time'   => get_current_system_time(),
                'settings'      => get_app_settings()
            ]
        ]);
        exit;
    }

    $pelanggan  = $mk->pullAllRouterUsers();
    $vouchers   = $mk->pullAllVouchers();
    $recentLogs = $mk->pullRecentLogs(15);
    $mk->disconnect();

    $total_user = count($pelanggan);
    $aktif      = 0;
    $isolir     = 0;
    $pendapatan = 0;

    $stats_service = [
        'PPPOE'      => 0,
        'HOTSPOT'    => 0,
        'IP_ISOLIR'  => 0,
        'IP_BINDING' => 0
    ];

    foreach ($pelanggan as $p) {
        if (($p['status'] ?? '') === 'Aktif') {
            $aktif++;
            $pendapatan += (int)($p['harga'] ?? 0);
        } else {
            $isolir++;
        }

        $srv = strtoupper($p['tipe_layanan'] ?? 'PPPOE');
        if (isset($stats_service[$srv])) {
            $stats_service[$srv]++;
        }
    }

    $combinedLogs = $_SESSION['sys_logs'] ?? [];
    if (!empty($recentLogs)) {
        foreach ($recentLogs as $rl) {
            $combinedLogs[] = [
                'waktu' => $rl['time'] ?? date('H:i:s'),
                'aksi'  => '[' . ($rl['topics'] ?? 'system') . '] ' . ($rl['message'] ?? '')
            ];
        }
    }

    $payload = [
        'active_router' => $activeRouter,
        'total_user'    => $total_user,
        'aktif'         => $aktif,
        'isolir'        => $isolir,
        'pendapatan'    => $pendapatan,
        'total_voucher' => count($vouchers),
        'stats_service' => $stats_service,
        'pelanggan'     => $pelanggan,
        'vouchers'      => $vouchers,
        'logs'          => array_slice($combinedLogs, 0, 20),
        'system_time'   => get_current_system_time(),
        'settings'      => get_app_settings()
    ];

    $_SESSION['dashboard_cache']      = $payload;
    $_SESSION['dashboard_cache_time'] = $now;

    echo json_encode(['status' => 'success', 'data' => $payload, 'source' => 'live']);
    exit;
}

// -------------------------------------------------------------
// 4. DIRECT TARGET SHOT ISOLIR
// -------------------------------------------------------------
if ($action === 'toggle_isolir') {
    $username     = trim($_POST['username'] ?? '');
    $tipe_layanan = strtoupper(trim($_POST['tipe_layanan'] ?? 'PPPOE'));
    $status       = trim($_POST['status'] ?? '');

    if (empty($username)) {
        echo json_encode(['status' => 'error', 'message' => 'Username tidak valid!']);
        exit;
    }

    $mk = new MikrotikAPI();
    if (!$mk->connectRouter($activeRouter)) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal terhubung ke MikroTik!']);
        exit;
    }

    $targetFlip = ($status === 'Aktif') ? 'Isolir' : (($status === 'Isolir') ? 'Aktif' : null);
    $directResult = $mk->toggleUserDirect($username, $tipe_layanan, $targetFlip);

    if ($directResult !== null) {
        $mk->disconnect();
        flush_dashboard_cache();
        log_activity("Status {$username} ({$tipe_layanan}) diubah menjadi: {$directResult}");
        echo json_encode(['status' => 'success', 'new_status' => $directResult]);
        exit;
    }

    if ($tipe_layanan === 'IP_ISOLIR') {
        $ip = trim($_POST['ip_target'] ?? '');
        if (empty($ip)) {
            $q = $mk->queryPrint('/queue/simple/print', [
                '?name=QUEUE_' . $username,
                '=.proplist=target'
            ]);
            $ip = explode('/', $q[0]['target'] ?? '')[0];
        }
        if (!empty($ip)) {
            $isIsolirNow = !empty($mk->queryPrint('/ip/firewall/address-list/print', [
                '?list=ISOLIR',
                '?address=' . $ip,
                '=.proplist=.id'
            ]));
            $newStatus = $isIsolirNow ? 'Aktif' : 'Isolir';
            $mk->setIsolirIP($ip, !$isIsolirNow);
            $mk->disconnect();
            flush_dashboard_cache();
            log_activity("Status Static IP {$username} diubah menjadi: {$newStatus}");
            echo json_encode(['status' => 'success', 'new_status' => $newStatus]);
            exit;
        }
    } elseif ($tipe_layanan === 'IP_BINDING') {
        $mac = trim($_POST['mac_address'] ?? '');
        if (empty($mac)) {
            $b = $mk->queryPrint('/ip/hotspot/ip-binding/print', [
                '?comment=*' . $username . '*',
                '=.proplist=mac-address,type'
            ]);
            $mac = $b[0]['mac-address'] ?? '';
            $currType = $b[0]['type'] ?? 'bypassed';
        } else {
            $b = $mk->queryPrint('/ip/hotspot/ip-binding/print', [
                '?mac-address=' . $mac,
                '=.proplist=type'
            ]);
            $currType = $b[0]['type'] ?? 'bypassed';
        }
        if (!empty($mac)) {
            $newStatus = ($currType === 'blocked') ? 'Aktif' : 'Isolir';
            $mk->setStatusIpBinding($mac, ($newStatus === 'Aktif'));
            $mk->disconnect();
            flush_dashboard_cache();
            log_activity("Status IP-Binding {$username} diubah menjadi: {$newStatus}");
            echo json_encode(['status' => 'success', 'new_status' => $newStatus]);
            exit;
        }
    }

    $all = $mk->pullAllRouterUsers();
    $target = null;
    foreach ($all as $u) {
        if (strcasecmp($u['username'], $username) === 0) {
            $target = $u;
            break;
        }
    }

    if ($target) {
        $target['status'] = ($target['status'] === 'Aktif') ? 'Isolir' : 'Aktif';
        $mk->syncCustomerRouter($target['tipe_layanan'], 'toggle', $target);
        $mk->disconnect();
        flush_dashboard_cache();
        log_activity("Status {$target['username']} diubah menjadi: {$target['status']}");
        echo json_encode(['status' => 'success', 'new_status' => $target['status']]);
        exit;
    }

    $mk->disconnect();
    echo json_encode(['status' => 'error', 'message' => 'Pelanggan tidak ditemukan di router!']);
    exit;
}

// -------------------------------------------------------------
// 5. SIMPAN PELANGGAN (TAMBAH / SETUP / EDIT DENGAN DATA ALAMAT & KOMENTAR ASLI)
// -------------------------------------------------------------
if ($action === 'save_user') {
    $tipe_layanan  = strtoupper(trim($_POST['tipe_layanan'] ?? 'PPPOE'));
    $nama          = trim($_POST['nama'] ?? '');
    $username      = trim($_POST['username'] ?? '');
    $password      = trim($_POST['password'] ?? '123456');
    $profile       = trim($_POST['profile'] ?? PPP_DEFAULT_PROFILE);
    $rate_limit    = trim($_POST['rate_limit'] ?? '2M/10M');
    $ip            = trim($_POST['ip_target'] ?? '');
    $remote_ip     = trim($_POST['remote_ip'] ?? '');
    $mac           = trim($_POST['mac_address'] ?? '');
    $wa            = trim($_POST['whatsapp'] ?? '');
    $paket         = trim($_POST['paket'] ?? '10 Mbps');
    $harga         = (int)($_POST['harga'] ?? 150000);
    $jatuh_tp      = trim($_POST['jatuh_tempo'] ?? date('Y-m-d', strtotime('+30 days')));
    $alamat        = trim($_POST['alamat'] ?? '');
    $komentar_lama = trim($_POST['komentar_lama'] ?? ($_POST['raw_comment'] ?? ''));

    if (empty($nama) || empty($username)) {
        echo json_encode(['status' => 'error', 'message' => 'Nama dan Username wajib diisi!']);
        exit;
    }

    $userData = [
        'tipe_layanan'  => $tipe_layanan,
        'nama'          => $nama,
        'username'      => $username,
        'password'      => $password,
        'profile'       => $profile,
        'rate_limit'    => $rate_limit,
        'ip_target'     => $ip,
        'remote_ip'     => $remote_ip,
        'mac_address'   => $mac,
        'whatsapp'      => $wa,
        'paket'         => $paket,
        'harga'         => $harga,
        'jatuh_tempo'   => $jatuh_tp,
        'alamat'        => $alamat,
        'komentar_lama' => $komentar_lama,
        'status'        => 'Aktif'
    ];

    $mk = new MikrotikAPI();
    if (!$mk->connectRouter($activeRouter)) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal terhubung ke MikroTik!']);
        exit;
    }

    $success = $mk->syncCustomerRouter($tipe_layanan, 'save', $userData);
    $mk->disconnect();

    if ($success) {
        flush_dashboard_cache();
        log_activity("Simpan [$tipe_layanan]: $nama ($username) berhasil diinjeksi ke MikroTik.");
        echo json_encode(['status' => 'success', 'message' => "Pelanggan [$nama] berhasil disimpan langsung ke MikroTik!"]);
    } else {
        echo json_encode(['status' => 'error', 'message' => "Gagal menyimpan akun ke MikroTik."]);
    }
    exit;
}

// -------------------------------------------------------------
// 6. HAPUS PELANGGAN
// -------------------------------------------------------------
if ($action === 'delete_user') {
    $username     = trim($_POST['username'] ?? '');
    $tipe_layanan = strtoupper(trim($_POST['tipe_layanan'] ?? 'PPPOE'));
    $mac          = trim($_POST['mac_address'] ?? '');

    if (empty($username)) {
        echo json_encode(['status' => 'error', 'message' => 'Username tidak valid!']);
        exit;
    }

    $mk = new MikrotikAPI();
    if (!$mk->connectRouter($activeRouter)) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal terhubung ke MikroTik!']);
        exit;
    }

    $delData = [
        'username'    => $username,
        'mac_address' => $mac,
        'ip_target'   => trim($_POST['ip_target'] ?? '')
    ];

    $mk->syncCustomerRouter($tipe_layanan, 'delete', $delData);
    $mk->disconnect();

    flush_dashboard_cache();
    log_activity("Hapus akun: $username ($tipe_layanan) dari MikroTik.");
    echo json_encode(['status' => 'success', 'message' => "Pelanggan $username berhasil dihapus dari MikroTik!"]);
    exit;
}

// -------------------------------------------------------------
// 7. GENERATOR & PENGHAPUS VOUCHER (GRUP MANUAL & AKSI INDIVIDUAL)
// -------------------------------------------------------------
if ($action === 'generate_vouchers') {
    $qty         = max(1, min(200, (int)($_POST['qty'] ?? 10)));
    $prefix      = trim($_POST['prefix'] ?? '');
    $char_len    = max(3, min(10, (int)($_POST['char_len'] ?? 4)));
    $char_type   = $_POST['char_type'] ?? 'mix';
    $mode        = $_POST['mode'] ?? 'same';
    $profile     = trim($_POST['profile'] ?? 'default');
    $time_limit  = trim($_POST['time_limit'] ?? '');
    $harga       = (int)($_POST['harga'] ?? 5000);
    $customGroup = trim($_POST['custom_batch'] ?? ($_POST['batch_name'] ?? ''));

    // Tentukan Nama Grup/Batch (Manual Kustom atau Auto Timestamp)
    if (!empty($customGroup)) {
        $cleanGroup = preg_replace('/[^A-Za-z0-9_-]/', '', str_replace(' ', '-', $customGroup));
        $batchId    = strtoupper($cleanGroup);
    } else {
        $batchId = 'VCH-' . date('Ymd-His');
    }

    $comment = 'BATCH:' . $batchId . ' PRICE:' . $harga;
    $vouchers = [];

    $used = [];
    for ($i = 0; $i < $qty; $i++) {
        do {
            $u = $prefix . generate_random_code($char_len, $char_type);
        } while (isset($used[$u]));
        $used[$u] = true;

        $p = ($mode === 'same') ? $u : generate_random_code($char_len, $char_type);
        $vouchers[] = [
            'username'   => $u,
            'password'   => $p,
            'profile'    => $profile,
            'time_limit' => $time_limit,
            'comment'    => $comment,
            'harga'      => $harga
        ];
    }

    $mk = new MikrotikAPI();
    if (!$mk->connectRouter($activeRouter)) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal terhubung ke MikroTik!']);
        exit;
    }

    $created = $mk->batchCreateHotspotUsers($vouchers, $profile, $comment);
    $mk->disconnect();

    flush_dashboard_cache();
    log_activity("Generate Voucher: $created kupon dicetak ke MikroTik (Grup: $batchId)");

    echo json_encode([
        'status'   => 'success',
        'message'  => "Berhasil mencetak $created voucher ke Grup [$batchId]!",
        'batch_id' => $batchId,
        'vouchers' => $vouchers
    ]);
    exit;
}

if ($action === 'get_vouchers') {
    $mk = new MikrotikAPI();
    $vouchers = [];
    if ($mk->connectRouter($activeRouter)) {
        $vouchers = $mk->pullAllVouchers();
        $mk->disconnect();
    }
    echo json_encode(['status' => 'success', 'data' => $vouchers]);
    exit;
}

if ($action === 'delete_voucher_batch') {
    $batchId = trim($_POST['batch_id'] ?? '');
    if (!$batchId) {
        echo json_encode(['status' => 'error', 'message' => 'Batch ID tidak valid!']);
        exit;
    }

    $mk = new MikrotikAPI();
    $delCount = 0;
    if ($mk->connectRouter($activeRouter)) {
        $delCount = $mk->removeHotspotVouchersByPattern($batchId);
        $mk->disconnect();
    }

    flush_dashboard_cache();
    log_activity("Hapus Batch Voucher: $batchId ($delCount kupon dibersihkan dari MikroTik)");

    echo json_encode([
        'status'  => 'success',
        'message' => "Grup $batchId dan $delCount akun voucher di MikroTik berhasil dihapus!"
    ]);
    exit;
}

if ($action === 'delete_voucher_single') {
    $username = trim($_POST['username'] ?? '');
    if (empty($username)) {
        echo json_encode(['status' => 'error', 'message' => 'Username voucher wajib diisi!']);
        exit;
    }

    $mk = new MikrotikAPI();
    $ok = false;
    if ($mk->connectRouter($activeRouter)) {
        $ok = $mk->removeHotspotVoucherSingle($username);
        $mk->disconnect();
    }

    if ($ok) {
        flush_dashboard_cache();
        log_activity("Hapus voucher individual: $username dari MikroTik.");
        echo json_encode(['status' => 'success', 'message' => "Voucher $username berhasil dihapus!"]);
    } else {
        echo json_encode(['status' => 'error', 'message' => "Gagal menghapus voucher dari MikroTik."]);
    }
    exit;
}

if ($action === 'add_voucher_uptime') {
    $username  = trim($_POST['username'] ?? '');
    $extraTime = trim($_POST['extra_time'] ?? '1h'); // Contoh: 30m, 1h, 2h, 1d

    if (empty($username)) {
        echo json_encode(['status' => 'error', 'message' => 'Username voucher wajib diisi!']);
        exit;
    }

    $mk = new MikrotikAPI();
    $newUptime = null;
    if ($mk->connectRouter($activeRouter)) {
        $newUptime = $mk->addVoucherUptime($username, $extraTime);
        $mk->disconnect();
    }

    if ($newUptime !== null) {
        flush_dashboard_cache();
        log_activity("Tambah Waktu Voucher: $username ditambah +$extraTime (Total limit: $newUptime)");
        echo json_encode([
            'status'     => 'success',
            'message'    => "Waktu voucher $username berhasil ditambah! Batas aktif baru: $newUptime",
            'new_uptime' => $newUptime
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => "Gagal menambahkan waktu voucher di MikroTik."]);
    }
    exit;
}

// -------------------------------------------------------------
// 8. AUTO-ISOLIR SCHEDULER
// -------------------------------------------------------------
if ($action === 'run_scheduler') {
    if (!AUTO_ISOLIR_ENABLED) {
        echo json_encode(['status' => 'error', 'message' => 'Auto isolir dinonaktifkan di konfigurasi.']);
        exit;
    }

    $mk = new MikrotikAPI();
    if (!$mk->connectRouter($activeRouter)) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal terhubung ke MikroTik!']);
        exit;
    }

    $all = $mk->pullAllRouterUsers();
    $today = date('Y-m-d');
    $toleranceDays = (int)GRACE_PERIOD_DAYS;
    $cutOffDate = date('Y-m-d', strtotime("-$toleranceDays days"));

    $isolatedList = [];

    foreach ($all as $p) {
        if ($p['status'] === 'Aktif') {
            $tempo = $p['jatuh_tempo'] ?? '';
            if (!empty($tempo) && $tempo < $cutOffDate) {
                $p['status'] = 'Isolir';
                $mk->syncCustomerRouter($p['tipe_layanan'], 'toggle', $p);
                $isolatedList[] = $p['username'];
                log_activity("Auto-Isolir Scheduler: {$p['nama']} ({$p['username']}) - Tempo: $tempo");
            }
        }
    }

    $mk->disconnect();
    flush_dashboard_cache();

    echo json_encode([
        'status'         => 'success',
        'message'        => 'Scheduler auto-isolir selesai dijalankan.',
        'total_isolated' => count($isolatedList),
        'isolated_users' => $isolatedList,
        'execution_time' => date('Y-m-d H:i:s')
    ]);
    exit;
}

// -------------------------------------------------------------
// 9. DISPENSASI JANJI BAYAR 24 JAM
// -------------------------------------------------------------
if ($action === 'janji_bayar') {
    $username = trim($_POST['username'] ?? '');

    $mk = new MikrotikAPI();
    if (!$mk->connectRouter($activeRouter)) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal terhubung ke MikroTik!']);
        exit;
    }

    $all = $mk->pullAllRouterUsers();
    $target = null;
    foreach ($all as $u) {
        if (strcasecmp($u['username'], $username) === 0) {
            $target = $u;
            break;
        }
    }

    if (!$target) {
        $mk->disconnect();
        echo json_encode(['status' => 'error', 'message' => 'Pelanggan tidak ditemukan!']);
        exit;
    }

    $target['status'] = 'Aktif';
    $target['jatuh_tempo'] = date('Y-m-d', strtotime('+1 day'));
    $mk->syncCustomerRouter($target['tipe_layanan'], 'toggle', $target);
    $mk->disconnect();

    flush_dashboard_cache();
    log_activity("Dispensasi 24 Jam: {$target['username']} diaktifkan kembali.");
    echo json_encode(['status' => 'success', 'message' => "Dispensasi 24 jam diaktifkan untuk {$target['username']}!"]);
    exit;
}

// -------------------------------------------------------------
// 10. KONFIRMASI PEMBAYARAN LUNAS (+30 HARI)
// -------------------------------------------------------------
if ($action === 'confirm_payment') {
    $username = trim($_POST['username'] ?? '');

    $mk = new MikrotikAPI();
    if (!$mk->connectRouter($activeRouter)) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal terhubung ke MikroTik!']);
        exit;
    }

    $all = $mk->pullAllRouterUsers();
    $target = null;
    foreach ($all as $u) {
        if (strcasecmp($u['username'], $username) === 0) {
            $target = $u;
            break;
        }
    }

    if (!$target) {
        $mk->disconnect();
        echo json_encode(['status' => 'error', 'message' => 'Pelanggan tidak ditemukan!']);
        exit;
    }

    $target['status'] = 'Aktif';
    $baseDate = (!empty($target['jatuh_tempo']) && $target['jatuh_tempo'] > date('Y-m-d')) 
        ? $target['jatuh_tempo'] 
        : date('Y-m-d');
    $target['jatuh_tempo'] = date('Y-m-d', strtotime($baseDate . ' +30 days'));

    $mk->syncCustomerRouter($target['tipe_layanan'], 'toggle', $target);
    $mk->disconnect();

    flush_dashboard_cache();
    log_activity("Pembayaran dikonfirmasi: {$target['nama']} ({$target['username']}) - Tempo diperpanjang hingga {$target['jatuh_tempo']}");

    echo json_encode([
        'status'     => 'success',
        'message'    => "Pembayaran {$target['username']} disetujui! Jatuh tempo diperpanjang dan isolir dibuka.",
        'new_tempo'  => $target['jatuh_tempo']
    ]);
    exit;
}

// -------------------------------------------------------------
// 11. PORTAL CEK TAGIHAN MANDIRI
// -------------------------------------------------------------
if ($action === 'client_cek') {
    $q = trim($_POST['query'] ?? '');

    $mk = new MikrotikAPI();
    if (!$mk->connectRouter($activeRouter)) {
        echo json_encode(['status' => 'error', 'message' => 'Sistem billing sedang offline.']);
        exit;
    }

    $all = $mk->pullAllRouterUsers();
    $mk->disconnect();

    $found = null;
    foreach ($all as $p) {
        if (strcasecmp($p['username'], $q) === 0 || strcasecmp($p['id'], $q) === 0 || strcasecmp($p['whatsapp'], $q) === 0) {
            $found = $p;
            break;
        }
    }

    if ($found) {
        echo json_encode([
            'status'    => 'success',
            'pelanggan' => $found
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Data pelanggan atau tagihan tidak ditemukan.']);
    }
    exit;
}

// -------------------------------------------------------------
// 12. PENGATURAN SISTEM & JAM DINAMIS WIB
// -------------------------------------------------------------
if ($action === 'get_settings') {
    echo json_encode([
        'status'      => 'success',
        'settings'    => get_app_settings(),
        'system_time' => get_current_system_time()
    ]);
    exit;
}

if ($action === 'save_settings') {
    $isolir_mode       = strtoupper(trim($_POST['isolir_mode'] ?? 'DROP'));
    $proxy_port        = (int)($_POST['proxy_port'] ?? 8080);
    $landing_http_port = (int)($_POST['landing_http_port'] ?? 80);
    $time_mode         = trim($_POST['time_mode'] ?? 'auto');
    $manual_time_diff  = (int)($_POST['manual_time_diff'] ?? 0);

    $saved = save_app_settings([
        'isolir_mode'       => in_array($isolir_mode, ['DROP', 'PROXY']) ? $isolir_mode : 'DROP',
        'proxy_port'        => $proxy_port > 0 ? $proxy_port : 8080,
        'landing_http_port' => $landing_http_port > 0 ? $landing_http_port : 80,
        'time_mode'         => in_array($time_mode, ['auto', 'manual']) ? $time_mode : 'auto',
        'manual_time_diff'  => $manual_time_diff
    ]);

    // Update rule isolir ke router jika sedang terkoneksi
    $mk = new MikrotikAPI();
    if ($mk->connectRouter($activeRouter)) {
        $mk->setupIsolirFirewallRules($saved['isolir_mode'], $saved['proxy_port']);
        $mk->disconnect();
    }

    flush_dashboard_cache();
    log_activity("Pengaturan diperbarui: Mode Isolir = {$saved['isolir_mode']}, Waktu = {$saved['time_mode']}");

    echo json_encode([
        'status'      => 'success',
        'message'     => 'Pengaturan sistem berhasil disimpan dan diterapkan ke router!',
        'settings'    => $saved,
        'system_time' => get_current_system_time()
    ]);
    exit;
}

if ($action === 'get_system_time') {
    echo json_encode([
        'status' => 'success',
        'time'   => get_current_system_time()
    ]);
    exit;
}

// -------------------------------------------------------------
// 13. GENERATOR PRESET TEMPLATE LANDING PAGE & VOUCHER
// -------------------------------------------------------------
if ($action === 'get_presets') {
    $proxyPreset = '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemberitahuan: Akses Internet Terisolir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-slate-800 border border-rose-500/30 rounded-3xl p-6 shadow-2xl text-center space-y-4">
        <div class="w-16 h-16 bg-rose-500/20 text-rose-400 rounded-2xl flex items-center justify-center mx-auto text-2xl font-bold">
            ⚠️
        </div>
        <h1 class="text-xl font-black text-rose-400">AKSES INTERNET TERISOLIR</h1>
        <p class="text-xs text-slate-300 leading-relaxed">
            Yth. Pelanggan RTRW-Net, koneksi internet Anda sementara waktu kami nonaktifkan karena melewati batas tanggal jatuh tempo pembayaran tagihan.
        </p>
        <div class="bg-slate-900/80 p-4 rounded-2xl border border-slate-700 text-left text-xs space-y-2">
            <div class="flex justify-between"><span class="text-slate-400">Layanan:</span><span class="font-bold text-white">RTRW-Net Dedicated</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Status:</span><span class="text-rose-400 font-bold">Menunggu Pembayaran</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Pembayaran:</span><span class="text-emerald-400 font-bold">Transfer / Tunai</span></div>
        </div>
        <p class="text-[11px] text-slate-400">Silakan hubungi admin atau lakukan pembayaran agar internet Anda aktif kembali otomatis.</p>
        <a href="tel:08123456789" class="block w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3 rounded-xl text-xs uppercase tracking-wider transition shadow-lg shadow-emerald-600/30">Hubungi Admin RTRW-Net</a>
    </div>
</body>
</html>';

    $voucherPreset = '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Hotspot RTRW-Net</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-xs w-full bg-slate-800 border border-slate-700 rounded-3xl p-6 shadow-2xl text-center space-y-4">
        <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto text-white text-xl font-bold">📶</div>
        <h2 class="text-base font-extrabold text-white">RTRW-NET HOTSPOT</h2>
        <p class="text-xs text-slate-400">Masukkan kode voucher Anda untuk berselancar</p>
        <form name="login" action="$(link-login-only)" method="post" class="space-y-3">
            <input type="hidden" name="dst" value="$(link-orig)" />
            <input type="hidden" name="popup" value="true" />
            <input type="text" name="username" placeholder="Kode Voucher" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-white text-center font-mono font-bold text-sm uppercase tracking-wider outline-none focus:ring-2 focus:ring-blue-500" required>
            <input type="hidden" name="password">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-2.5 rounded-xl text-xs uppercase tracking-wider transition shadow-lg shadow-blue-600/30">Hubungkan Sekarang</button>
        </form>
        <div class="text-[10px] text-slate-500 border-t border-slate-700/80 pt-2">Tersedia paket 2 Jam, 12 Jam, dan Harian.</div>
    </div>
</body>
</html>';

    echo json_encode([
        'status'         => 'success',
        'proxy_preset'   => $proxyPreset,
        'voucher_preset' => $voucherPreset
    ]);
    exit;
}

http_response_code(400);
echo json_encode(['status' => 'error', 'message' => 'Aksi API tidak valid!']);