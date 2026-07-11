<?php
session_start();
require_once '../includes/config.php';

// Cek login admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// ============================================
// PROSES HAPUS PESANAN
// ============================================
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $order_id = (int)$_GET['id'];
    
    try {
        // Hapus order_items dulu (foreign key cascade akan otomatis)
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->execute([$order_id]);
        
        $_SESSION['success'] = '✅ Pesanan berhasil dihapus!';
        header('Location: orders.php');
        exit;
    } catch(Exception $e) {
        $_SESSION['error'] = '❌ Gagal menghapus pesanan: ' . $e->getMessage();
        header('Location: orders.php');
        exit;
    }
}

// ============================================
// PROSES UPDATE STATUS
// ============================================
if (isset($_POST['update_status']) && isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $order_id]);
    $_SESSION['success'] = "✅ Status pesanan berhasil diupdate!";
    
    // Hapus notifikasi jika sudah diproses
    if (isset($_SESSION['admin_notification'])) {
        unset($_SESSION['admin_notification']);
    }
    
    header('Location: orders.php');
    exit;
}

// ============================================
// AMBIL DATA
// ============================================
$orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();

// Cek notifikasi dari session
$notif = null;
if (isset($_SESSION['admin_notification'])) {
    $notif = $_SESSION['admin_notification'];
}

// Statistik
$total_pending = $pdo->query("SELECT COUNT(*) as total FROM orders WHERE status = 'pending'")->fetch();
$total_today = $pdo->query("SELECT COUNT(*) as total FROM orders WHERE DATE(created_at) = CURDATE()")->fetch();
$total_all = $pdo->query("SELECT COUNT(*) as total FROM orders")->fetch();

// Pesan session
$success_msg = $_SESSION['success'] ?? null;
$error_msg = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - SIKOLA Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #0a0a0a;
            color: #fff;
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 260px;
            background: rgba(255,255,255,0.02);
            border-right: 1px solid rgba(255,255,255,0.05);
            padding: 30px 20px;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            overflow-y: auto;
            z-index: 100;
        }
        .sidebar .logo { text-align: center; padding-bottom: 30px; border-bottom: 1px solid rgba(255,255,255,0.05); margin-bottom: 25px; }
        .sidebar .logo h1 { font-size: 28px; font-weight: 900; background: linear-gradient(135deg, #ff6b6b, #f5c842); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .sidebar .logo span { display: block; font-size: 12px; color: #888; }
        .sidebar .user-info { text-align: center; padding: 15px 0; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .sidebar .user-info .avatar { font-size: 40px; display: block; margin-bottom: 5px; }
        .sidebar .user-info .name { font-weight: 600; font-size: 16px; }
        .sidebar .user-info .role { font-size: 12px; color: #888; }
        .sidebar .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            color: #aaa;
            text-decoration: none;
            transition: all 0.3s ease;
            margin-bottom: 5px;
            position: relative;
        }
        .sidebar .nav-item:hover { background: rgba(255,255,255,0.05); color: #fff; }
        .sidebar .nav-item.active { background: rgba(255,107,107,0.1); color: #ff6b6b; }
        .sidebar .nav-item .badge {
            position: absolute;
            right: 16px;
            background: #ff6b6b;
            color: #0a0a0a;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 10px;
            border-radius: 50px;
        }
        .main-content { margin-left: 260px; padding: 30px 40px; width: 100%; }
        .page-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 30px; }
        .page-header h1 { font-size: 28px; font-weight: 800; }
        .page-header h1 .highlight { color: #ff6b6b; }

        /* NOTIFIKASI BESAR */
        .notif-banner {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
            padding: 20px 30px;
            border-radius: 16px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            animation: pulse-banner 1.5s ease-in-out infinite;
            box-shadow: 0 10px 40px rgba(255,107,107,0.3);
        }
        @keyframes pulse-banner {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.01); }
        }
        .notif-banner .notif-icon { font-size: 40px; }
        .notif-banner .notif-text { flex: 1; }
        .notif-banner .notif-text strong { font-size: 22px; display: block; }
        .notif-banner .notif-text span { font-size: 15px; opacity: 0.8; }
        .btn-close-notif {
            background: rgba(0,0,0,0.2);
            color: #0a0a0a;
            border: none;
            padding: 8px 20px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .btn-close-notif:hover { background: rgba(0,0,0,0.3); }

        .alert { padding: 15px 20px; border-radius: 12px; margin-bottom: 20px; }
        .alert-success { background: rgba(46,204,113,0.15); color: #2ecc71; border: 1px solid rgba(46,204,113,0.2); }
        .alert-error { background: rgba(231,76,60,0.15); color: #e74c3c; border: 1px solid rgba(231,76,60,0.2); }

        .table-wrapper {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 16px;
            overflow: hidden;
            overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; min-width: 1000px; }
        th { background: rgba(255,255,255,0.03); padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 700; color: #888; text-transform: uppercase; border-bottom: 1px solid rgba(255,255,255,0.05); }
        td { padding: 14px 16px; border-bottom: 1px solid rgba(255,255,255,0.03); font-size: 14px; }
        tr:hover td { background: rgba(255,255,255,0.02); }
        tr.new-order td { background: rgba(255,107,107,0.1); border-left: 4px solid #ff6b6b; }

        .status-badge { padding: 4px 14px; border-radius: 50px; font-size: 12px; font-weight: 600; }
        .status-badge.pending { background: rgba(245,200,66,0.15); color: #f5c842; }
        .status-badge.processed { background: rgba(52,152,219,0.15); color: #3498db; }
        .status-badge.completed { background: rgba(46,204,113,0.15); color: #2ecc71; }
        .status-badge.cancelled { background: rgba(231,76,60,0.15); color: #e74c3c; }

        .status-select {
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.05);
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            cursor: pointer;
        }
        .status-select:focus { outline: none; border-color: #ff6b6b; }

        .btn {
            padding: 6px 16px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary { background: linear-gradient(135deg, #ff6b6b, #f5c842); color: #0a0a0a; }
        .btn-primary:hover { transform: scale(1.05); }
        .btn-danger { background: rgba(231,76,60,0.15); color: #e74c3c; border: 1px solid rgba(231,76,60,0.2); }
        .btn-danger:hover { background: rgba(231,76,60,0.25); }
        .btn-sm { padding: 4px 12px; font-size: 11px; }

        .empty-message { text-align: center; padding: 50px; color: #888; }
        .empty-message .icon { font-size: 50px; display: block; margin-bottom: 15px; }

        .stat-box {
            display: inline-block;
            padding: 10px 30px;
            background: rgba(255,255,255,0.03);
            border-radius: 12px;
            margin-right: 15px;
            text-align: center;
            margin-bottom: 10px;
        }
        .stat-box .number { font-size: 28px; font-weight: 800; color: #f5c842; }
        .stat-box .label { font-size: 12px; color: #888; }

        .action-buttons {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        @media (max-width: 768px) {
            .sidebar { width: 60px; padding: 15px 10px; }
            .sidebar .logo h1 { font-size: 18px; }
            .sidebar .logo span, .sidebar .user-info, .sidebar .nav-item span { display: none; }
            .sidebar .nav-item { justify-content: center; padding: 12px; }
            .main-content { margin-left: 60px; padding: 20px; }
            .stat-box { display: block; margin-right: 0; margin-bottom: 10px; }
            .notif-banner { flex-direction: column; text-align: center; }
            .action-buttons { flex-direction: column; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo">
            <h1>SIKOLA</h1>
            <span>Admin Panel</span>
        </div>
        <div class="user-info">
            <span class="avatar">👤</span>
            <div class="name"><?php echo $_SESSION['admin_username'] ?? 'Admin'; ?></div>
            <div class="role">Administrator</div>
        </div>
        <a href="dashboard.php" class="nav-item">📊 Dashboard</a>
        <a href="manage_menu.php" class="nav-item">☕ Kelola Menu</a>
        <a href="categories.php" class="nav-item">🏷️ Kategori</a>
        <a href="orders.php" class="nav-item active">
            📋 Pesanan
            <span class="badge"><?php echo $total_pending['total'] ?? 0; ?></span>
        </a>
        <a href="reservations.php" class="nav-item">📅 Reservasi</a>
        <a href="change_password.php" class="nav-item">🔑 Ganti Password</a>
        <a href="logout.php" class="nav-item" style="color:#e74c3c; margin-top:10px; border-top:1px solid rgba(255,255,255,0.05); padding-top:15px;">🚪 Logout</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="page-header">
            <h1>📋 <span class="highlight">Kelola</span> Pesanan</h1>
            <a href="../cart.php" class="btn btn-primary" style="padding:10px 24px; background:linear-gradient(135deg,#f5c842,#ff6b6b);">🛒 Buat Pesanan</a>
        </div>

        <!-- STATISTIK -->
        <div style="margin-bottom:25px;">
            <div class="stat-box">
                <div class="number"><?php echo $total_pending['total'] ?? 0; ?></div>
                <div class="label">⏳ Menunggu</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo $total_today['total'] ?? 0; ?></div>
                <div class="label">📅 Hari Ini</div>
            </div>
            <div class="stat-box">
                <div class="number"><?php echo $total_all['total'] ?? 0; ?></div>
                <div class="label">📋 Total Pesanan</div>
            </div>
        </div>

        <!-- NOTIFIKASI -->
        <?php if ($notif): ?>
            <div class="notif-banner">
                <span class="notif-icon">🔔</span>
                <div class="notif-text">
                    <strong>PESANAN BARU!</strong>
                    <span>
                        📋 <?php echo $notif['order_number']; ?> 
                        | 👤 <?php echo $notif['customer_name']; ?> 
                        | 💰 Rp <?php echo number_format($notif['total'], 0, ',', '.'); ?>
                        | ⏰ <?php echo $notif['time'] ?? date('H:i:s'); ?>
                    </span>
                </div>
                <a href="orders.php?close_notif=1" class="btn-close-notif">✅ Selesai</a>
            </div>
        <?php endif; ?>

        <!-- PESAN SUKSES/ERROR -->
        <?php if ($success_msg): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>
        <?php if ($error_msg): ?>
            <div class="alert alert-error"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <!-- TABEL PESANAN -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>NO. ORDER</th>
                        <th>PELANGGAN</th>
                        <th>TOTAL</th>
                        <th>TIPE</th>
                        <th>CATATAN</th>
                        <th>STATUS</th>
                        <th>TANGGAL</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($orders) > 0): ?>
                        <?php $newId = $notif['order_id'] ?? null; ?>
                        <?php foreach ($orders as $order): ?>
                            <tr class="<?php echo ($newId && $order['id'] == $newId) ? 'new-order' : ''; ?>">
                                <td><strong><?php echo $order['order_number']; ?></strong></td>
                                <td><?php echo $order['customer_name']; ?></td>
                                <td>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php
                                    $tipe = ['dine_in' => '🍽️ Dine In', 'takeaway' => '🛍️ Takeaway', 'delivery' => '🛵 Delivery'];
                                    echo $tipe[$order['order_type']] ?? $order['order_type'];
                                    ?>
                                </td>
                                <td><?php echo $order['notes'] ?: '-'; ?></td>
                                <td>
                                    <span class="status-badge <?php echo $order['status']; ?>">
                                        <?php
                                        $status_labels = [
                                            'pending' => '⏳ Menunggu',
                                            'processed' => '🔄 Diproses',
                                            'completed' => '✅ Selesai',
                                            'cancelled' => '❌ Dibatalkan'
                                        ];
                                        echo $status_labels[$order['status']] ?? $order['status'];
                                        ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <!-- FORM UPDATE STATUS -->
                                        <form method="POST" style="display:inline-flex; gap:3px; flex-wrap:wrap;">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <select name="status" class="status-select">
                                                <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>⏳ Menunggu</option>
                                                <option value="processed" <?php echo $order['status'] == 'processed' ? 'selected' : ''; ?>>🔄 Diproses</option>
                                                <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>✅ Selesai</option>
                                                <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>❌ Dibatalkan</option>
                                            </select>
                                            <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
                                        </form>
                                        
                                        <!-- TOMBOL HAPUS -->
                                        <a href="orders.php?delete=1&id=<?php echo $order['id']; ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('Yakin ingin menghapus pesanan <?php echo $order['order_number']; ?>?')">
                                           🗑️ Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8">
                                <div class="empty-message">
                                    <span class="icon">📭</span>
                                    Belum ada pesanan.<br>
                                    <span style="font-size:13px; color:#555;">Tunggu pelanggan memesan menu.</span>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- AUTO REFRESH -->
    <script>
        // Refresh halaman setiap 10 detik untuk cek notifikasi baru
        setTimeout(function() {
            location.reload();
        }, 10000);
        console.log('🔄 Auto refresh setiap 10 detik');
        
        // Konfirmasi hapus
        document.querySelectorAll('.btn-danger').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                if (!confirm('Yakin ingin menghapus pesanan ini?')) {
                    e.preventDefault();
                }
            });
        });
    </script>

</body>
</html>