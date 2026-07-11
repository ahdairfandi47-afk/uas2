<?php
require_once 'includes/config.php';

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['customer_name'] ?? '';
    $phone = $_POST['customer_phone'] ?? '';
    $email = $_POST['customer_email'] ?? '';
    $date = $_POST['reservation_date'] ?? '';
    $time = $_POST['reservation_time'] ?? '';
    $guests = (int)($_POST['guests'] ?? 0);
    $table_type = $_POST['table_type'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    if (empty($name) || empty($phone) || empty($date) || empty($time) || $guests < 1) {
        $message = '⚠️ Silakan lengkapi semua data yang diperlukan.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO reservations (customer_name, customer_phone, customer_email, reservation_date, reservation_time, guests, table_type, notes, status, created_at) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
            if ($stmt->execute([$name, $phone, $email, $date, $time, $guests, $table_type, $notes])) {
                $success = true;
                $message = '✅ Reservasi berhasil! Kami akan mengonfirmasi segera.';
            } else {
                $message = '❌ Gagal melakukan reservasi. Silakan coba lagi.';
            }
        } catch (Exception $e) {
            $message = '❌ Error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #0a0a0a;
            color: #fff;
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

        /* ===== HEADER ===== */
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(10, 10, 10, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 15px 0;
        }
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .logo h1 {
            font-size: 28px;
            font-weight: 900;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .logo span {
            font-size: 12px;
            color: #888;
        }
        .nav-links {
            list-style: none;
            display: flex;
            gap: 30px;
            align-items: center;
        }
        .nav-links a {
            color: #aaa;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            position: relative;
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #ff6b6b, #f5c842);
            transition: width 0.3s ease;
        }
        .nav-links a:hover::after,
        .nav-links a.active::after {
            width: 100%;
        }
        .nav-links a:hover,
        .nav-links a.active {
            color: #fff;
        }
        .nav-cta {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            padding: 8px 20px;
            border-radius: 50px;
            color: #0a0a0a !important;
            font-weight: 700 !important;
        }
        .nav-cta::after {
            display: none !important;
        }

        /* ===== CART ICON ===== */
        .cart-icon {
            position: relative;
            font-size: 22px;
            padding: 5px 10px !important;
            color: #fff !important;
        }
        .cart-icon .cart-count {
            position: absolute;
            top: -8px;
            right: -5px;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
            font-size: 11px;
            font-weight: 800;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .cart-icon .cart-count.empty {
            display: none;
        }

        .menu-toggle {
            display: none;
            flex-direction: column;
            gap: 6px;
            cursor: pointer;
        }
        .menu-toggle span {
            width: 28px;
            height: 3px;
            background: #fff;
            border-radius: 3px;
            transition: all 0.3s ease;
        }
        .menu-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translate(6px, 6px);
        }
        .menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }
        .menu-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(6px, -6px);
        }

        /* ===== RESERVATION PAGE ===== */
        .reservation-page {
            padding: 120px 0 60px;
        }
        .page-title {
            text-align: center;
            font-size: 48px;
            font-weight: 900;
            margin-bottom: 10px;
        }
        .page-title .highlight {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .page-subtitle {
            text-align: center;
            color: #888;
            margin-bottom: 40px;
        }

        .reservation-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            max-width: 1100px;
            margin: 0 auto;
        }

        /* ===== INFO BOX ===== */
        .reservation-info h2 {
            font-size: 28px;
            margin-bottom: 15px;
        }
        .reservation-info h2 span {
            color: #ff6b6b;
        }
        .reservation-info p {
            color: #aaa;
            line-height: 1.8;
            margin-bottom: 20px;
        }
        .info-box {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 16px;
            padding: 25px;
            margin-top: 20px;
        }
        .info-box h3 {
            font-size: 18px;
            margin-bottom: 15px;
            color: #ff6b6b;
        }
        .info-box ul {
            list-style: none;
        }
        .info-box ul li {
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            color: #aaa;
            display: flex;
            justify-content: space-between;
        }
        .info-box ul li:last-child {
            border-bottom: none;
        }
        .info-box ul li strong {
            color: #fff;
        }
        .info-box ul li span {
            color: #f5c842;
        }

        /* ===== FORM ===== */
        .reservation-form {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 35px;
        }
        .reservation-form h2 {
            font-size: 22px;
            margin-bottom: 20px;
            text-align: center;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 14px;
            color: #aaa;
        }
        .form-group label .required {
            color: #ff6b6b;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            font-size: 14px;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #ff6b6b;
            outline: none;
            background: rgba(255,255,255,0.08);
        }
        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #555;
        }
        .form-group textarea {
            min-height: 60px;
            resize: vertical;
        }
        .form-group select option {
            background: #1a1a1a;
            color: #fff;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        /* ===== ALERT ===== */
        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
            transition: opacity 0.5s ease;
        }
        .alert-success {
            background: rgba(46,204,113,0.15);
            color: #2ecc71;
            border: 1px solid rgba(46,204,113,0.2);
        }
        .alert-error {
            background: rgba(231,76,60,0.15);
            color: #e74c3c;
            border: 1px solid rgba(231,76,60,0.2);
        }

        /* ===== BUTTONS ===== */
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            text-align: center;
        }
        .btn-primary {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
            width: 100%;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(255,107,107,0.3);
        }
        .btn-secondary {
            background: rgba(255,255,255,0.05);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .btn-secondary:hover {
            background: rgba(255,255,255,0.1);
        }
        .btn-block {
            width: 100%;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .reservation-wrapper {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: rgba(10,10,10,0.98);
                backdrop-filter: blur(20px);
                flex-direction: column;
                padding: 20px;
                gap: 15px;
                border-bottom: 1px solid rgba(255,255,255,0.05);
            }
            .nav-links.open {
                display: flex;
            }
            .menu-toggle {
                display: flex;
            }
            .page-title {
                font-size: 32px;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
            .reservation-form {
                padding: 25px 20px;
            }
            .info-box ul li {
                flex-direction: column;
                gap: 5px;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 26px;
            }
            .reservation-info h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

    <!-- ===== HEADER ===== -->
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">
                    <h1>SIKOLA</h1>
                    <span>Coffee & Eatery</span>
                </a>
                <ul class="nav-links" id="navLinks">
                    <li><a href="index.php">🏠 Home</a></li>
                    <li><a href="menu.php">☕ Menu</a></li>
                    <li><a href="order.php">🛍️ Pesan</a></li>
                    <li><a href="reservation.php" class="active">📅 Reservasi</a></li>
                    <li>
                        <a href="cart.php" class="cart-icon">
                            🛒
                            <span class="cart-count" id="cartCount">0</span>
                        </a>
                    </li>
                    <li><a href="admin/login.php" class="nav-cta">🔐 Admin</a></li>
                </ul>
                <div class="menu-toggle" id="menuToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
        </div>
    </header>

    <!-- ===== RESERVATION PAGE ===== -->
    <section class="reservation-page">
        <div class="container">
            <h1 class="page-title">📅 <span class="highlight">Reservasi</span> Meja</h1>
            <p class="page-subtitle">Pesan tempat terbaik Anda untuk menikmati Sikola Vibes!</p>

            <div class="reservation-wrapper">
                <!-- ===== INFO ===== -->
                <div class="reservation-info">
                    <h2>Nongkrong Lebih Seru di <span>SIKOLA</span></h2>
                    <p>
                        Mau WFC (Work From Cafe) yang produktif, ngerayain ulang tahun bareng circle terdekat, 
                        atau sekadar healing di spot outdoor terbaik kami? Reservasi tempat kamu sekarang agar 
                        tidak kehabisan meja favorit.
                    </p>
                    <div class="info-box">
                        <h3>📋 Ketentuan Reservasi</h3>
                        <ul>
                            <li><strong>🕐 Jam Operasional</strong> <span>24 Jam Nonstop</span></li>
                            <li><strong>👥 Kapasitas Meja</strong> <span>2 s/d 20 Orang</span></li>
                            <li><strong>🏠 Ruang VIP</strong> <span>Min. Purchase Rp 750.000</span></li>
                            <li><strong>📞 Kontak</strong> <span>+62 823-1759-8686</span></li>
                        </ul>
                    </div>
                </div>

                <!-- ===== FORM ===== -->
                <div class="reservation-form">
                    <h2>📝 Form Reservasi</h2>

                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $success ? 'success' : 'error'; ?>">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!$success): ?>
                        <form method="POST" onsubmit="return validateReservation()">
                            <div class="form-group">
                                <label>Nama Lengkap <span class="required">*</span></label>
                                <input type="text" name="customer_name" id="customer_name" placeholder="Nama Anda" required>
                            </div>
                            <div class="form-group">
                                <label>Nomor WhatsApp <span class="required">*</span></label>
                                <input type="text" name="customer_phone" id="customer_phone" placeholder="Contoh: 08123456789" required>
                            </div>
                            <div class="form-group">
                                <label>Alamat Email</label>
                                <input type="email" name="customer_email" id="customer_email" placeholder="nama@email.com">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Tanggal <span class="required">*</span></label>
                                    <input type="date" name="reservation_date" id="reservation_date" required>
                                </div>
                                <div class="form-group">
                                    <label>Jam <span class="required">*</span></label>
                                    <input type="time" name="reservation_time" id="reservation_time" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Jumlah Tamu <span class="required">*</span></label>
                                    <input type="number" name="guests" id="guests" min="1" max="20" placeholder="2" required>
                                </div>
                                <div class="form-group">
                                    <label>Tipe Meja</label>
                                    <select name="table_type" id="table_type">
                                        <option value="regular">Reguler</option>
                                        <option value="vip">VIP (Min. 10 orang)</option>
                                        <option value="outdoor">Outdoor</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Catatan</label>
                                <textarea name="notes" id="notes" placeholder="Permintaan khusus, alergi makanan, dll."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">📅 Kirim Reservasi</button>
                        </form>
                    <?php else: ?>
                        <div style="text-align:center; padding:30px 0;">
                            <p style="font-size:48px; margin-bottom:15px;">🎉</p>
                            <h3 style="color:#2ecc71; margin-bottom:10px;">Reservasi Berhasil!</h3>
                            <p style="color:#888;">Kami akan mengonfirmasi reservasi Anda melalui WhatsApp.</p>
                            <br>
                            <a href="reservation.php" class="btn btn-secondary">🔄 Reservasi Lagi</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== JAVASCRIPT (EKSTERNAL) ===== -->
    <script src="assets/js/reservation.js"></script>

</body>
</html>