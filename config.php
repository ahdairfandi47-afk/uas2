<?php
// ============================================
// KONFIGURASI DATABASE - SIKOLA COFFEE
// ============================================
$host = 'localhost';
$dbname = 'sikola_coffee';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("❌ Koneksi gagal: " . $e->getMessage());
}

// ============================================
// KONFIGURASI UMUM
// ============================================
define('SITE_NAME', 'SIKOLA Coffee');
define('SITE_URL', 'http://localhost/sikola/');
define('BASE_PATH', __DIR__ . '/../');

// ============================================
// SESSION
// ============================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// FUNGSI-FUNGSI
// ============================================

function isAdmin() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function redirect($url) {
    header("Location: " . SITE_URL . $url);
    exit;
}

function formatRupiah($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}
?>