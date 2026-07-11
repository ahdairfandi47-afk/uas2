<?php
require_once 'includes/config.php';

$type_filter = isset($_GET['type']) ? $_GET['type'] : '';

$sql = "SELECT m.*, c.name as category_name, c.type 
        FROM menu_items m 
        LEFT JOIN categories c ON m.category_id = c.id 
        WHERE m.is_available = 1";
if ($type_filter == 'makanan' || $type_filter == 'minuman') {
    $sql .= " AND c.type = '$type_filter'";
}
$sql .= " ORDER BY c.type, c.name, m.name";
$menu_items = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #0a0a0a;
            color: #fff;
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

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
        .nav-links a.active::after { width: 100%; }
        .nav-links a:hover,
        .nav-links a.active { color: #fff; }
        .nav-cta {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            padding: 8px 20px;
            border-radius: 50px;
            color: #0a0a0a !important;
            font-weight: 700 !important;
        }
        .nav-cta::after { display: none !important; }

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
        .menu-toggle.active span:nth-child(2) { opacity: 0; }
        .menu-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(6px, -6px);
        }

        .menu-page { padding: 120px 0 60px; }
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

        .menu-tabs {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }
        .filter-btn {
            padding: 12px 30px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 50px;
            text-decoration: none;
            color: #888;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .filter-btn:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
        }
        .filter-btn.active {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
            border-color: transparent;
        }

        .menu-grid-full {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }
        .menu-card-full {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.4s ease;
            position: relative;
        }
        .menu-card-full:hover {
            transform: translateY(-10px);
            border-color: rgba(255, 107, 107, 0.3);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }

        .menu-image-full {
            height: 200px;
            background: linear-gradient(135deg, #1a1a1a, #2a2a2a);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        .menu-image-full img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .menu-card-full:hover .menu-image-full img {
            transform: scale(1.05);
        }

        .badge-featured {
            position: absolute;
            top: 15px;
            left: 15px;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
            padding: 4px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            z-index: 2;
        }
        .badge-category {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0, 0, 0, 0.7);
            color: #fff;
            padding: 4px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
            z-index: 2;
            backdrop-filter: blur(10px);
        }

        .menu-info-full { padding: 25px; }
        .menu-info-full h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .menu-info-full .category-tag {
            display: inline-block;
            padding: 2px 14px;
            background: rgba(255, 107, 107, 0.15);
            color: #ff6b6b;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            margin: 5px 0 10px;
        }
        .menu-info-full .description {
            color: #888;
            font-size: 14px;
            line-height: 1.6;
            margin: 10px 0 15px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .menu-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }
        .price {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .status-label {
            display: inline-block;
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
        }
        .status-label.available {
            background: rgba(46, 204, 113, 0.15);
            color: #2ecc71;
        }
        .status-label.unavailable {
            background: rgba(231, 76, 60, 0.15);
            color: #e74c3c;
        }

        .empty-message {
            text-align: center;
            padding: 60px;
            color: #888;
            font-size: 18px;
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: rgba(10, 10, 10, 0.98);
                backdrop-filter: blur(20px);
                flex-direction: column;
                padding: 20px;
                gap: 15px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            }
            .nav-links.open { display: flex; }
            .menu-toggle { display: flex; }
            .page-title { font-size: 32px; }
            .menu-grid-full { grid-template-columns: 1fr; }
            .menu-tabs { gap: 8px; }
            .filter-btn { padding: 8px 16px; font-size: 12px; }
            .menu-footer { flex-direction: column; align-items: stretch; text-align: center; }
        }

        @media (max-width: 480px) {
            .page-title { font-size: 26px; }
            .menu-image-full { height: 160px; }
            .price { font-size: 20px; }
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
                    <li><a href="menu.php" class="active">☕ Menu</a></li>
                    <li><a href="cart.php">🛍️ Pesan</a></li>
                    <li><a href="reservation.php">📅 Reservasi</a></li>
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

    <!-- ===== MENU PAGE ===== -->
    <section class="menu-page">
        <div class="container">
            <h1 class="page-title">☕ <span class="highlight">Menu</span> Kami</h1>
            <p class="page-subtitle">Nikmati berbagai pilihan menu favorit dari SIKOLA</p>

            <!-- FILTER TABS -->
            <div class="menu-tabs">
                <a href="menu.php" class="filter-btn <?php echo $type_filter == '' ? 'active' : ''; ?>">🔥 Semua</a>
                <a href="menu.php?type=minuman" class="filter-btn <?php echo $type_filter == 'minuman' ? 'active' : ''; ?>">☕ Minuman</a>
                <a href="menu.php?type=makanan" class="filter-btn <?php echo $type_filter == 'makanan' ? 'active' : ''; ?>">🍽️ Makanan</a>
            </div>

            <!-- MENU GRID -->
            <div class="menu-grid-full">
                <?php if (count($menu_items) > 0): ?>
                    <?php foreach ($menu_items as $item): ?>
                        <div class="menu-card-full">
                            <div class="menu-image-full">
                                <?php
                                $folder = $item['type'] == 'makanan' ? 'makanan' : 'minuman';
                                $image_path = 'uploads/' . $folder . '/' . $item['image'];
                                $image_exists = false;

                                // LOGIKA PENGECEKAN GAMBAR (MENGATASI SPASI PADA NAMA FILE)
                                $possible_names = [
                                    $item['image'],
                                    strtolower($item['image']),
                                    strtoupper($item['image']),
                                    str_replace(' ', '_', $item['image']),
                                    str_replace(' ', '', $item['image'])
                                ];

                                foreach ($possible_names as $name) {
                                    if (file_exists('uploads/' . $folder . '/' . $name)) {
                                        $image_path = 'uploads/' . $folder . '/' . $name;
                                        $image_exists = true;
                                        break;
                                    }
                                }

                                if ($item['image'] && $image_exists):
                                ?>
                                    <img src="<?php echo $image_path; ?>" alt="<?php echo $item['name']; ?>">
                                <?php else: ?>
                                    <!-- KOTAK ABU-ABU KOSONG TANPA IKON -->
                                    <div style="width:100%; height:100%; background:#1a1a1a;"></div>
                                <?php endif; ?>
                                <?php if ($item['is_featured']): ?>
                                    <span class="badge-featured">⭐ Favorit</span>
                                <?php endif; ?>
                                <span class="badge-category"><?php echo $item['category_name']; ?></span>
                            </div>
                            <div class="menu-info-full">
                                <h3><?php echo $item['name']; ?></h3>
                                <span class="category-tag"><?php echo $item['category_name']; ?></span>
                                <p class="description"><?php echo $item['description']; ?></p>
                                <div class="menu-footer">
                                    <span class="price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></span>
                                    <?php if ($item['is_available']): ?>
                                        <span class="status-label available">✅ Tersedia</span>
                                    <?php else: ?>
                                        <span class="status-label unavailable">❌ Habis</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty-message">😅 Belum ada menu di kategori ini. Coba kategori lain yuk!</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ===== JAVASCRIPT ===== -->
    <script>
        // ===== MOBILE MENU =====
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');
        menuToggle.addEventListener('click', () => {
            menuToggle.classList.toggle('active');
            navLinks.classList.toggle('open');
        });
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                menuToggle.classList.remove('active');
                navLinks.classList.remove('open');
            });
        });
    </script>

</body>
</html>