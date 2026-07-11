<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['admin_username'];

// Ambil statistik
$total_menu = $pdo->query("SELECT COUNT(*) FROM menu_items WHERE is_available = 1")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_reservations = $pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

// Pesanan pending
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending' OR status IS NULL")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIKOLA Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #0a0a0a;
            color: #fff;
            min-height: 100vh;
        }
        .main-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 28px;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .header .date {
            color: #888;
            font-size: 14px;
        }
        .welcome {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .welcome span { color: #ff6b6b; }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .stat-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(255,107,107,0.2);
        }
        .stat-card .number {
            font-size: 36px;
            font-weight: 800;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .stat-card .label {
            color: #888;
            font-size: 14px;
            margin-top: 5px;
        }
        .stat-card .icon-big {
            font-size: 30px;
            display: block;
            margin-bottom: 10px;
        }
        .stat-card .badge-pending {
            background: rgba(241,196,15,0.2);
            color: #f1c40f;
            padding: 2px 10px;
            border-radius: 50px;
            font-size: 11px;
            display: inline-block;
            margin-top: 5px;
        }
        .menu-list {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 16px;
            padding: 25px;
            margin-top: 20px;
        }
        .menu-list h2 { margin-bottom: 15px; }
        .menu-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .menu-item:last-child { border-bottom: none; }
        .menu-item .name { color: #fff; font-weight: 600; }
        .menu-item .price { color: #ff6b6b; font-weight: 700; }
        .success {
            background: rgba(46,204,113,0.15);
            color: #2ecc71;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            border: 1px solid rgba(46,204,113,0.2);
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 20px 15px;
                padding-top: 70px;
            }
            .stats {
                grid-template-columns: 1fr 1fr;
            }
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
        @media (max-width: 480px) {
            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="header">
        <h1>📊 Dashboard</h1>
        <span class="date"><?php echo date('l, d F Y'); ?></span>
    </div>

    <div class="success">
        ✅ Selamat datang, <strong><?php echo $username; ?></strong>! Anda berhasil login ke panel admin SIKOLA.
    </div>

    <div class="welcome">
        👋 Halo, <span><?php echo $username; ?></span>!
    </div>
    <p style="color:#888; margin-bottom:10px;">Selamat datang di dashboard admin SIKOLA Coffee & Eatery.</p>

    <div class="stats">
        <div class="stat-card">
            <span class="icon-big">📋</span>
            <div class="number"><?php echo $total_menu; ?></div>
            <div class="label">Menu Tersedia</div>
        </div>
        <div class="stat-card">
            <span class="icon-big">🛍️</span>
            <div class="number"><?php echo $total_orders; ?></div>
            <div class="label">Total Pesanan</div>
            <?php if ($pending_orders > 0): ?>
                <div class="badge-pending">⏳ <?php echo $pending_orders; ?> pending</div>
            <?php endif; ?>
        </div>
        <div class="stat-card">
            <span class="icon-big">📅</span>
            <div class="number"><?php echo $total_reservations; ?></div>
            <div class="label">Reservasi</div>
        </div>
        <div class="stat-card">
            <span class="icon-big">👥</span>
            <div class="number"><?php echo $total_users; ?></div>
            <div class="label">Total User</div>
        </div>
    </div>

    <div class="menu-list">
        <h2>📋 Menu Terbaru</h2>
        <?php
        $stmt = $pdo->query("SELECT name, price FROM menu_items WHERE is_available = 1 ORDER BY id DESC LIMIT 5");
        if ($stmt->rowCount() > 0):
            while ($item = $stmt->fetch()):
        ?>
        <div class="menu-item">
            <span class="name"><?php echo $item['name']; ?></span>
            <span class="price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></span>
        </div>
        <?php 
            endwhile;
        else:
        ?>
        <p style="color:#555; text-align:center; padding:20px;">Belum ada menu. <a href="menu.php" style="color:#ff6b6b;">Tambah menu sekarang</a></p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>