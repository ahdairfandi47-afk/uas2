<?php
require_once 'includes/config.php';

echo "<h1>🔍 Debug Pesanan</h1>";

// Cek semua pesanan
$stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = $stmt->fetchAll();

echo "<h2>📋 Total Pesanan: " . count($orders) . "</h2>";

if (count($orders) > 0) {
    echo "<table border='1' cellpadding='10' style='border-collapse:collapse;'>";
    echo "<tr>
            <th>ID</th>
            <th>Order Number</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Created At</th>
          </tr>";
    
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
    echo "<p style='color:red;'>❌ Belum ada pesanan di database!</p>";
}

echo "<h2>🔔 Session Notification:</h2>";
session_start();
if (isset($_SESSION['admin_notification'])) {
    echo "<pre>";
    print_r($_SESSION['admin_notification']);
    echo "</pre>";
} else {
    echo "<p>Tidak ada notifikasi di session</p>";
}

echo "<br><a href='admin/orders.php'>Ke Halaman Admin</a>";
?>