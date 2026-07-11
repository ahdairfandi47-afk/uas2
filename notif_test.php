<?php
session_start();
require_once '../includes/config.php';

// Cek login admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Cek pesanan pending
$stmt = $pdo->query("SELECT COUNT(*) as total FROM orders WHERE status = 'pending'");
$pending = $stmt->fetch();

// Ambil semua pesanan
$stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Test - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #0a0a0a;
            color: #fff;
            padding: 40px;
        }
        .container { max-width: 1000px; margin: 0 auto; }
        .card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 20px;
        }
        h1 { margin-bottom: 20px; }
        h1 span { color: #ff6b6b; }
        .badge {
            display: inline-block;
            padding: 4px 16px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
        }
        .badge-pending { background: rgba(245,200,66,0.15); color: #f5c842; }
        .badge-processed { background: rgba(52,152,219,0.15); color: #3498db; }
        .badge-completed { background: rgba(46,204,113,0.15); color: #2ecc71; }
        .badge-cancelled { background: rgba(231,76,60,0.15); color: #e74c3c; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { text-align: left; padding: 10px; border-bottom: 1px solid rgba(255,255,255,0.05); color: #888; font-size: 12px; text-transform: uppercase; }
        td { padding: 10px; border-bottom: 1px solid rgba(255,255,255,0.03); }
        .btn {
            padding: 8px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary { background: linear-gradient(135deg, #ff6b6b, #f5c842); color: #0a0a0a; }
        .btn-primary:hover { transform: scale(1.05); }
        .btn-danger { background: rgba(231,76,60,0.15); color: #e74c3c; border: 1px solid rgba(231,76,60,0.2); }
        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .alert-success { background: rgba(46,204,113,0.15); color: #2ecc71; border: 1px solid rgba(46,204,113,0.2); }
        .alert-warning { background: rgba(245,200,66,0.15); color: #f5c842; border: 1px solid rgba(245,200,66,0.2); }
        .alert-danger { background: rgba(231,76,60,0.15); color: #e74c3c; border: 1px solid rgba(231,76,60,0.2); }
        .stat-box {
            display: inline-block;
            padding: 10px 30px;
            background: rgba(255,255,255,0.03);
            border-radius: 12px;
            margin-right: 15px;
            text-align: center;
        }
        .stat-box .number { font-size: 32px; font-weight: 800; color: #f5c842; }
        .stat-box .label { font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔔 <span>Notifikasi</span> Admin</h1>
        
        <!-- Statistik -->
        <div class="card">
            <div class="stat-box">
                <div class="number"><?php echo $pending['total'] ?? 0; ?></div>
                <div class="label">⏳ Menunggu</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo count($orders); ?></div>
                <div class="label">📋 Total Pesanan</div>
            </div>
            <a href="orders.php" class="btn btn-primary" style="float:right; margin-top:10px;">📋 Lihat Semua Pesanan</a>
        </div>

        <!-- Notifikasi dari Session -->
        <div class="card">
            <h3>📨 Notifikasi dari Session</h3>
            <?php
            if (isset($_SESSION['admin_notification'])) {
                $notif = $_SESSION['admin_notification'];
                echo '<div class="alert alert-success">';
                echo '✅ <strong>PESANAN BARU!</strong><br>';
                echo '📋 ' . ($notif['order_number'] ?? 'N/A') . '<br>';
                echo '👤 ' . ($notif['customer_name'] ?? 'N/A') . '<br>';
                echo '💰 Rp ' . number_format($notif['total'] ?? 0, 0, ',', '.');
                echo '</div>';
                // Hapus notifikasi setelah ditampilkan
                unset($_SESSION['admin_notification']);
            } else {
                echo '<div class="alert alert-warning">📭 Tidak ada notifikasi baru di session</div>';
            }
            ?>
        </div>

        <!-- Daftar Pesanan -->
        <div class="card">
            <h3>📋 Daftar Pesanan</h3>
            <?php if (count($orders) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>No. Order</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><strong><?php echo $order['order_number']; ?></strong></td>
                                <td><?php echo $order['customer_name']; ?></td>
                                <td>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                                <td><span class="badge badge-<?php echo $order['status']; ?>"><?php echo $order['status']; ?></span></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-danger">❌ Belum ada pesanan di database!</div>
            <?php endif; ?>
        </div>

        <!-- Tombol Aksi -->
        <div class="card">
            <h3>⚡ Aksi</h3>
            <a href="orders.php" class="btn btn-primary">📋 Buka Kelola Pesanan</a>
            <a href="../order.php" class="btn btn-primary" style="background:linear-gradient(135deg,#f5c842,#ff6b6b);">🛍️ Buat Pesanan Baru</a>
            <a href="notif_test.php" class="btn btn-primary" style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1);">🔄 Refresh</a>
        </div>
    </div>
</body>
</html>