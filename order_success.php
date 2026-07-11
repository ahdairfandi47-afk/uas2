<?php
session_start();
require_once 'includes/config.php';

// Cek apakah ada data sukses
if (!isset($_SESSION['order_success'])) {
    header('Location: index.php');
    exit;
}

$data = $_SESSION['order_success'];
$order_number = $data['order_number'] ?? 'N/A';
$customer_name = $data['customer_name'] ?? 'N/A';
$total = $data['total'] ?? 0;
$order_type = $data['order_type'] ?? 'dine_in';

// Hapus session setelah ditampilkan
unset($_SESSION['order_success']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #0a0a0a;
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container { max-width: 600px; margin: 0 auto; padding: 0 20px; text-align: center; }

        .success-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 24px;
            padding: 50px 40px;
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .success-icon {
            font-size: 80px;
            display: block;
            margin-bottom: 20px;
            animation: bounce 1s ease infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        .success-card h1 {
            font-size: 36px;
            font-weight: 900;
            margin-bottom: 5px;
        }
        .success-card h1 .highlight {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .success-card .subtitle {
            color: #888;
            font-size: 16px;
            margin-bottom: 5px;
        }
        .success-card .order-number {
            color: #f5c842;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            display: block;
        }

        .order-info {
            background: rgba(255,255,255,0.03);
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }
        .order-info .row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .order-info .row:last-child { border-bottom: none; }
        .order-info .label { color: #888; }
        .order-info .value { font-weight: 600; }
        .order-info .value.total {
            font-size: 20px;
            font-weight: 800;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .thankyou-message {
            background: rgba(255,107,107,0.08);
            border: 1px solid rgba(255,107,107,0.15);
            border-radius: 12px;
            padding: 15px 20px;
            margin: 15px 0;
            color: #aaa;
            font-size: 14px;
            line-height: 1.8;
        }
        .thankyou-message strong {
            color: #fff;
        }

        .btn {
            padding: 14px 40px;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            margin: 5px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(255,107,107,0.3);
        }
        .btn-secondary {
            background: rgba(255,255,255,0.05);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .btn-secondary:hover { background: rgba(255,255,255,0.1); }

        .actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        @media (max-width: 480px) {
            .success-card { padding: 30px 20px; }
            .success-card h1 { font-size: 28px; }
            .actions { flex-direction: column; }
            .actions .btn { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-card">
            <span class="success-icon">🎉</span>
            <h1>Terima Kasih <span class="highlight"><?php echo $customer_name; ?></span>!</h1>
            <p class="subtitle">Pesanan Anda berhasil kami terima</p>
            <span class="order-number">📋 <?php echo $order_number; ?></span>

            <div class="order-info">
                <div class="row">
                    <span class="label">📋 Nomor Order</span>
                    <span class="value"><?php echo $order_number; ?></span>
                </div>
                <div class="row">
                    <span class="label">👤 Nama Pemesan</span>
                    <span class="value"><?php echo $customer_name; ?></span>
                </div>
                <div class="row">
                    <span class="label">💰 Total</span>
                    <span class="value total">Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                </div>
                <div class="row">
                    <span class="label">📅 Tanggal</span>
                    <span class="value"><?php echo date('d M Y, H:i'); ?></span>
                </div>
            </div>

            <div class="thankyou-message">
                <strong>🙏 Terima kasih telah memesan di SIKOLA!</strong><br>
                Pesanan Anda sedang kami proses. Tim kami akan segera menyiapkan pesanan Anda.<br>
                <span style="color:#555; font-size:13px;">💡 Simpan nomor order ini untuk referensi.</span>
            </div>

            <div class="actions">
                <a href="index.php" class="btn btn-primary">🏠 Kembali ke Beranda</a>
                <a href="menu.php" class="btn btn-secondary">☕ Pesan Lagi</a>
            </div>
        </div>
    </div>
</body>
</html>