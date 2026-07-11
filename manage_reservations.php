<?php
require_once '../includes/config.php';

if (!isAdmin()) {
    header('Location: login.php');
    exit;
}

$message = '';

if (isset($_POST['update_status'])) {
    $reservation_id = $_POST['reservation_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE reservations SET status = ? WHERE id = ?");
    if ($stmt->execute([$status, $reservation_id])) {
        $message = '✅ Status reservasi diupdate!';
    }
}

$reservations = $pdo->query("SELECT * FROM reservations ORDER BY reservation_date DESC, reservation_time DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Reservasi - Admin SIKOLA</title>
    <!-- CSS External -->
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        /* Form specific styles (since not in admin.css) */
        form { display: inline; }
        select { padding: 5px; border-radius: 4px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <span class="icon">☕</span>
                <h2>SIKOLA Admin</h2>
            </div>
            
            <div class="user-info">
                <div class="name">👤 <?php echo htmlspecialchars($_SESSION['admin_name'] ?? $_SESSION['admin_username'] ?? 'Admin'); ?></div>
                <div class="role">Administrator</div>
            </div>
            
            <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <span class="icon">📊</span> Dashboard
            </a>
            <a href="manage_menu.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_menu.php' ? 'active' : ''; ?>">
                <span class="icon">📋</span> Kelola Menu
            </a>
            <a href="manage_orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_orders.php' ? 'active' : ''; ?>">
                <span class="icon">📦</span> Pesanan
            </a>
            <a href="manage_reservations.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_reservations.php' ? 'active' : ''; ?>">
                <span class="icon">📅</span> Reservasi
            </a>
            
            <div class="menu-divider"></div>
            
            <a href="logout.php" class="logout">
                <span class="icon">🚪</span> Logout
            </a>
        </div>
        
        <div class="main-content">
            <h1>📅 Kelola Reservasi</h1>
            
            <?php if(isset($message)): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <div class="table-container">
                <h3>Semua Reservasi</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Tamu</th>
                            <th>Tipe Meja</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($reservations) > 0): ?>
                            <?php foreach($reservations as $res): ?>
                            <tr>
                                <td>#<?php echo $res['id']; ?></td>
                                <td><?php echo $res['customer_name']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($res['reservation_date'])); ?></td>
                                <td><?php echo date('H:i', strtotime($res['reservation_time'])); ?></td>
                                <td><?php echo $res['guests']; ?> org</td>
                                <td><?php echo ucfirst($res['table_type']); ?></td>
                                <td><span class="badge badge-<?php echo $res['status']; ?>"><?php echo ucfirst($res['status']); ?></span></td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="reservation_id" value="<?php echo $res['id']; ?>">
                                        <select name="status" onchange="this.form.submit()">
                                            <option value="pending" <?php echo $res['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="confirmed" <?php echo $res['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="completed" <?php echo $res['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                            <option value="cancelled" <?php echo $res['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="8" style="text-align: center; padding: 20px;">Belum ada reservasi</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>