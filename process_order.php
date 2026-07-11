<?php
session_start();
require_once 'includes/config.php';

// ============================================
// AMBIL DATA DARI POST
// ============================================
$customer_name = '';
$customer_phone = '';
$customer_email = '';
$order_type = 'dine_in';
$notes = '';
$items = [];

// ============================================
// CEK DATA DARI CART.PHP (order_data)
// ============================================
if (isset($_POST['order_data'])) {
    $orderData = json_decode($_POST['order_data'], true);
    if ($orderData) {
        // Ambil data dengan default jika kosong
        $customer_name = trim($orderData['customer_name'] ?? 'Pelanggan');
        $customer_phone = trim($orderData['customer_phone'] ?? '08123456789');
        $customer_email = trim($orderData['customer_email'] ?? '');
        $order_type = $orderData['order_type'] ?? 'dine_in';
        $notes = trim($orderData['notes'] ?? '');
        $items = $orderData['items'] ?? [];
    }
}

// ============================================
// CEK DARI FORM BIASA (order.php)
// ============================================
if (empty($items)) {
    $customer_name = trim($_POST['customer_name'] ?? 'Pelanggan');
    $customer_phone = trim($_POST['customer_phone'] ?? '08123456789');
    $order_type = $_POST['order_type'] ?? 'dine_in';
    $notes = trim($_POST['notes'] ?? '');
    $items = json_decode($_POST['order_items'] ?? '[]', true);
}

// ============================================
// VALIDASI - PASTIKAN ADA ITEMS
// ============================================
if (empty($items) || count($items) == 0) {
    $_SESSION['error'] = '⚠️ Silakan pilih menu terlebih dahulu!';
    header('Location: order.php');
    exit;
}

// ============================================
// SIMPAN KE DATABASE
// ============================================
try {
    $pdo->beginTransaction();
    
    // Hitung total
    $total = 0;
    foreach($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
    // Generate nomor order
    $order_number = 'SIKOLA-' . date('Ymd') . '-' . rand(1000, 9999);
    
    // Insert ke tabel orders
    $stmt = $pdo->prepare("INSERT INTO orders (order_number, customer_name, customer_phone, customer_email, order_type, total_amount, notes, status, created_at) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, 'completed', NOW())");
    $stmt->execute([$order_number, $customer_name, $customer_phone, $customer_email, $order_type, $total, $notes]);
    $order_id = $pdo->lastInsertId();
    
    // Insert detail order
    foreach($items as $item) {
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price, notes) 
                               VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price'], '']);
    }
    
    $pdo->commit();
    
    // ============================================
    // SIMPAN NOTIFIKASI KE SESSION (UNTUK ADMIN)
    // ============================================
    $_SESSION['admin_notification'] = [
        'type' => 'new_order',
        'order_id' => $order_id,
        'order_number' => $order_number,
        'customer_name' => $customer_name,
        'total' => $total,
        'time' => date('H:i:s')
    ];
    
    // ============================================
    // SIMPAN DATA UNTUK HALAMAN SUKSES
    // ============================================
    $_SESSION['order_success'] = [
        'order_number' => $order_number,
        'customer_name' => $customer_name,
        'total' => $total,
        'order_type' => $order_type
    ];
    
    // Kosongkan keranjang
    $_SESSION['clear_cart'] = true;
    
    // ============================================
    // REDIRECT KE HALAMAN TERIMA KASIH
    // ============================================
    header('Location: order_success.php');
    exit;
    
} catch(Exception $e) {
    $pdo->rollBack();
    $_SESSION['error'] = '❌ Gagal memproses pesanan: ' . $e->getMessage();
    header('Location: order.php');
    exit;
}
?>