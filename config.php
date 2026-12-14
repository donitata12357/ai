<?php
// config.php - Konfigurasi Utama Sistem Billing RTRW-Net Stateless, Termux CHR & Multi-Mode Engine
error_reporting(0);
ini_set('display_errors', '0');

// Inisialisasi PHP Session untuk penyimpanan kredensial login dinamis
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =============================================================
// 1. ZONA WAKTU & PENGATURAN WAKTU DINAMIS (WIB)
// =============================================================
define('DEFAULT_TIMEZONE', 'Asia/Jakarta');
date_default_timezone_set(DEFAULT_TIMEZONE);

define('SETTINGS_FILE', __DIR__ . '/settings.json');

/**
 * Mengambil setelan aplikasi (Isolir, Waktu, Proxy Landing, Voucher Template).
 */
function get_app_settings() {
    $defaults = [
        'isolir_mode'      => 'DROP',         // 'DROP' (Filter Firewall Drop) atau 'PROXY' (NAT Redirect Landing)
        'proxy_port'        => 8080,          // Port Web-Proxy MikroTik untuk landing
        'landing_http_port' => 80,            // Port target redirect HTTP
        'time_mode'         => 'auto',        // 'auto' (NTP Server/WIB) atau 'manual'
        'manual_time_diff'  => 0,             // Selisih waktu dalam detik jika mode manual
        'auto_isolir'       => true,
        'grace_days'        => 0
    ];

    if (file_exists(SETTINGS_FILE)) {
        $json = @file_get_contents(SETTINGS_FILE);
        $data = json_decode($json, true);
        if (is_array($data)) {
            return array_merge($defaults, $data);
        }
    }
    return $defaults;
}

/**
 * Menyimpan setelan aplikasi ke file JSON ringan.
 */
function save_app_settings($newSettings) {
    $current = get_app_settings();
    $merged = array_merge($current, $newSettings);
    @file_put_contents(SETTINGS_FILE, json_encode($merged, JSON_PRETTY_PRINT));
    return $merged;
}

/**
 * Helper mendapatkan waktu sistem terkini (WIB + penyesuaian manual).
 */
function get_current_system_time() {
    $set = get_app_settings();
    $ts = time();
    if (($set['time_mode'] ?? 'auto') === 'manual') {
        $ts += (int)($set['manual_time_diff'] ?? 0);
    }
    return [
        'timestamp' => $ts,
        'datetime'  => date('Y-m-d H:i:s', $ts),
        'date'      => date('Y-m-d', $ts),
        'time'      => date('H:i:s', $ts),
        'timezone'  => 'WIB',
        'mode'      => $set['time_mode'] ?? 'auto'
    ];
}

// =============================================================
// 2. KREDENSIAL DEFAULT ROUTER (FALLBACK CHR TERMUX)
// =============================================================
define('DEFAULT_ROUTER_HOST', '127.0.0.1');
define('DEFAULT_ROUTER_PORT', 8728);
define('DEFAULT_ROUTER_USER', 'admin');
define('DEFAULT_ROUTER_PASS', '');
define('DEFAULT_ROUTER_ID',   'CHR-TERMUX');

// =============================================================
// 3. SISTEM ISOLIR & PROFIL ROUTEROS
// =============================================================
define('PPP_ISOLIR_PROFILE',  'ISOLIR');     // Profile isolir di /ppp/profile
define('PPP_DEFAULT_PROFILE', 'default');    // Profile standar pelanggan aktif
define('AUTO_ISOLIR_ENABLED', true);         // Status cron auto-isolir
define('GRACE_PERIOD_DAYS',   0);            // 0 = cut-off tepat pada tanggal tempo

// =============================================================
// 4. KEAMANAN WEBHOOK SIGNATURE & API TOKEN
// =============================================================
define('PAYMENT_WEBHOOK_SECRET', 'rtrw_pay_secret_key_2026');
define('API_SECRET_TOKEN',       'rtrw_internal_api_token_secure');

// =============================================================
// 5. SMART HOST & URL SANITIZER (AUTO-CLEAN INPUT)
// =============================================================
/**
 * Membersihkan input IP/Host sembarang menjadi Host murni dan Port numerik.
 */
function sanitize_router_host($rawInput, $defaultPort = DEFAULT_ROUTER_PORT) {
    $input = trim((string)$rawInput);

    if (empty($input)) {
        return [
            'host' => DEFAULT_ROUTER_HOST,
            'port' => (int)$defaultPort
        ];
    }

    // Buang skema http://, https://, ftp://, dll
    $input = preg_replace('#^https?://#i', '', $input);
    
    // Buang path garis miring di ujung
    $input = trim(explode('/', $input)[0]);

    $host = $input;
    $port = (int)$defaultPort;

    // Deteksi jika mengandung pemisah port (host:port)
    if (strpos($input, ':') !== false) {
        $parts = explode(':', $input);
        $host  = trim($parts[0]);
        $pVal  = (int)($parts[1] ?? 0);
        if ($pVal > 0 && $pVal <= 65535) {
            $port = $pVal;
        }
    }

    if (empty($host)) {
        $host = DEFAULT_ROUTER_HOST;
    }

    return [
        'host' => $host,
        'port' => $port
    ];
}

// =============================================================
// 6. SESSION CONNECTION MANAGER (STATELESS CHR ENGINE)
// =============================================================
/**
 * Mengambil konfigurasi router yang sedang aktif pada sesi login browser.
 */
function get_active_router() {
    if (!empty($_SESSION['active_router']) && is_array($_SESSION['active_router'])) {
        return $_SESSION['active_router'];
    }

    // Default fallback jika belum ada session aktif
    return [
        'id'        => DEFAULT_ROUTER_ID,
        'nama'      => 'MikroTik CHR (Localhost)',
        'host'      => DEFAULT_ROUTER_HOST,
        'port'      => DEFAULT_ROUTER_PORT,
        'user'      => DEFAULT_ROUTER_USER,
        'pass'      => DEFAULT_ROUTER_PASS,
        'connected' => false
    ];
}

/**
 * Menyimpan kredensial router ke dalam sesi login browser.
 */
function set_active_router($host, $port, $user, $pass, $nama = 'MikroTik CHR', $routerId = 'CHR-ACTIVE') {
    $clean = sanitize_router_host($host, $port);
    $_SESSION['active_router'] = [
        'id'        => $routerId,
        'nama'      => $nama ?: 'MikroTik CHR',
        'host'      => $clean['host'],
        'port'      => $clean['port'],
        'user'      => trim($user),
        'pass'      => (string)$pass,
        'connected' => true,
        'login_at'  => date('Y-m-d H:i:s')
    ];
    return $_SESSION['active_router'];
}

/**
 * Menghapus sesi login router (Logout).
 */
function destroy_active_router() {
    unset($_SESSION['active_router']);
}