<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));
define('PRIVATE_DIR', getenv('GFM_PRIVATE_DIR') ?: dirname(APP_ROOT) . '/github-file-manager-private');
define('STORAGE_DIR', PRIVATE_DIR . '/storage');
define('STAGING_DIR', STORAGE_DIR . '/staging');
define('CACHE_DIR', STORAGE_DIR . '/cache');
define('LOG_DIR', STORAGE_DIR . '/logs');

function bootstrap_fail(string $msg): void {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode(['success'=>false,'message'=>$msg,'data'=>null,'error'=>['code'=>'BOOTSTRAP_FAILED']], JSON_UNESCAPED_SLASHES);
    exit;
}

foreach ([PRIVATE_DIR, STORAGE_DIR, STAGING_DIR, CACHE_DIR, LOG_DIR] as $dir) {
    if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) {
        bootstrap_fail('Folder private storage tidak dapat dibuat di: ' . PRIVATE_DIR . '. Atur environment variable GFM_PRIVATE_DIR atau izinkan mkdir.');
    }
}
if (!extension_loaded('curl') || !extension_loaded('openssl')) {
    bootstrap_fail('Ekstensi PHP cURL dan OpenSSL wajib aktif.');
}
if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_name('GFMSESSID');
    session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$secure,'httponly'=>true,'samesite'=>'Strict']);
    session_start();
}
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/github-client.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/repositories.php';
require_once __DIR__ . '/files.php';
require_once __DIR__ . '/workspace.php';
require_once __DIR__ . '/staging.php';
require_once __DIR__ . '/git.php';
require_once __DIR__ . '/zip.php';