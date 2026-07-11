<?php
session_start();
require_once '../includes/config.php';

// Cek login admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');

$last_check = isset($_GET['last_check']) ? (int)$_GET['last_check'] : 0;

try {
    // Cek pesanan baru
    $stmt = $pdo->prepare("SELECT COUNT(*) as new_count 
                           FROM orders 
                           WHERE status = 'pending' 
                           AND UNIX_TIMESTAMP(created_at) > ?");
    $stmt->execute([$last_check]);
    $result = $stmt->fetch();
    
    // Total pending
    $stmt = $pdo->query("SELECT COUNT(*) as total_pending FROM orders WHERE status = 'pending'");
    $total_pending = $stmt->fetch();
    
    // Total hari ini
    $stmt = $pdo->query("SELECT COUNT(*) as total_today FROM orders WHERE DATE(created_at) = CURDATE()");
    $total_today = $stmt->fetch();
    
    // Total semua
    $stmt = $pdo->query("SELECT COUNT(*) as total_orders FROM orders");
    $total_orders = $stmt->fetch();
    
    echo json_encode([
        'success' => true,
        'new_orders' => (int)($result['new_count'] ?? 0),
        'total_pending' => (int)($total_pending['total_pending'] ?? 0),
        'total_today' => (int)($total_today['total_today'] ?? 0),
        'total_orders' => (int)($total_orders['total_orders'] ?? 0),
        'timestamp' => time()
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>