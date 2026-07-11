<?php
session_start();
require_once 'includes/config.php';

echo "<h1>🔍 Debug Checkout</h1>";

// Cek apakah ada data POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h2>📩 Data POST:</h2>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    // Cek order_data
    if (isset($_POST['order_data'])) {
        $data = json_decode($_POST['order_data'], true);
        echo "<h2>📦 Data Order:</h2>";
        echo "<pre>";
        print_r($data);
        echo "</pre>";
    }
}

// Cek isi database
echo "<h2>📋 Data Orders di Database:</h2>";
$stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = $stmt->fetchAll();

if (count($orders) > 0) {
    echo "<table border='1' cellpadding='10' style='border-collapse:collapse;'>";
    echo "<tr><th>ID</th><th>Order Number</th><th>Customer</th><th>Total</th><th>Status</th><th>Created At</th></tr>";
    foreach ($orders as $order) {
        echo "<tr>";
        echo "<td>" . $order['id'] . "</td>";
        echo "<td>" . $order['order_number'] . "</td>";
        echo "<td>" . $order['customer_name'] . "</td>";
        echo "<td>Rp " . number_format($order['total_amount'], 0, ',', '.') . "</td>";
        echo "<td>" . $order['status'] . "</td>";
        echo "<td>" . $order['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red;'>❌ Tidak ada data di tabel orders!</p>";
}

echo "<br><a href='cart.php'>🛒 Kembali ke Keranjang</a>";
echo " | <a href='admin/orders.php'>📋 Admin</a>";
?>