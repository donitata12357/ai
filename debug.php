<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h3>Diagnosa Koneksi CHR</h3>";

// Tes 1: Apakah Port 8728 bisa dijangkau?
echo "1. Menghubungi Port 8728: ";
$fp = @fsockopen('127.0.0.1', 8728, $errno, $errstr, 2);
if (!$fp) {
    echo "<b style='color:red'>GAGAL ($errstr)</b><br>";
    echo "👉 <i>Artinya: QEMU CHR belum berjalan, atau parameter 'hostfwd=tcp::8728-:8728' belum aktif.</i>";
    exit;
}
echo "<b style='color:green'>TERBUKA (OK)</b><br><br>";
fclose($fp);

// Tes 2: Apakah Username & Password benar?
require_once 'config.php';
require_once 'mikrotik.php';

echo "2. Mencoba Login API: ";
$mk = new MikrotikAPI();
if ($mk->connect(ROUTER_HOST, ROUTER_PORT, ROUTER_USER, ROUTER_PASS)) {
    echo "<b style='color:green'>BERHASIL LOGIN!</b><br>";
    echo "Status CHR siap digunakan.";
} else {
    echo "<b style='color:red'>GAGAL LOGIN!</b><br>";
    echo "👉 <i>Artinya: Port terbuka, tetapi Username ('" . ROUTER_USER . "') atau Password di config.php salah.</i>";
}
