<?php
session_start();
require_once 'includes/config.php';

$menu_items = $pdo->query("SELECT m.*, c.name as category_name, c.type 
                          FROM menu_items m 
                          LEFT JOIN categories c ON m.category_id = c.id 
                          WHERE m.is_available = 1 
                          ORDER BY c.type, c.name, m.name")->fetchAll();

$message = '';
$success = false;

if (isset($_SESSION['success'])) {
    $message = $_SESSION['success'];
    $success = true;
    unset($_SESSION['success']);
} elseif (isset($_SESSION['error'])) {
    $message = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Online - <?php echo SITE_NAME; ?></title>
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
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .cart-icon:hover { color: #ff6b6b !important; transform: scale(1.05); }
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
        .cart-icon .cart-count.empty { display: none; }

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

        /* ===== ORDER PAGE ===== */
        .order-page {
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

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }
        .alert-success {
            background: rgba(46,204,113,0.15);
            color: #2ecc71;
            border: 1px solid rgba(46,204,113,0.2);
        }
        .alert-success .order-number {
            font-size: 18px;
            display: block;
            margin-top: 5px;
            color: #f5c842;
        }
        .alert-error {
            background: rgba(231,76,60,0.15);
            color: #e74c3c;
            border: 1px solid rgba(231,76,60,0.2);
        }

        /* ===== MENU GRID ===== */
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
        }
        .menu-card-full:hover {
            transform: translateY(-10px);
            border-color: rgba(255, 107, 107, 0.3);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }
        .menu-image-full {
            height: 220px;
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
        }
        .menu-image-full .no-image {
            font-size: 60px;
            opacity: 0.3;
        }
        .menu-image-full .placeholder-text {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.7);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            color: #fff;
            white-space: nowrap;
        }
        .menu-info-full { padding: 25px; }
        .menu-info-full h3 {
            font-size: 20px;
            margin-bottom: 5px;
        }
        .category-tag {
            display: inline-block;
            padding: 2px 14px;
            background: rgba(255, 107, 107, 0.15);
            color: #ff6b6b;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            margin: 5px 0 10px;
        }
        .menu-info-full p {
            color: #888;
            font-size: 14px;
            line-height: 1.6;
            margin: 10px 0 15px;
        }
        .menu-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .price {
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* ===== TOMBOL PESAN - BUTTON BUKAN LINK ===== */
        .btn-pesan {
            display: inline-block;
            padding: 8px 24px;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }
        .btn-pesan:hover {
            transform: scale(1.05);
            box-shadow: 0 0 30px rgba(255, 107, 107, 0.3);
        }
        .btn-pesan:active {
            transform: scale(0.95);
        }
        .btn-disabled {
            background: rgba(255, 255, 255, 0.05);
            color: #555;
            padding: 8px 24px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            cursor: not-allowed;
        }

        .text-center {
            text-align: center;
            margin-top: 40px;
        }
        .btn-large {
            padding: 16px 50px;
            font-size: 18px;
        }

        .empty-message {
            text-align: center;
            padding: 60px;
            color: #888;
            font-size: 18px;
        }

        /* ===== TOAST ===== */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: rgba(46, 204, 113, 0.95);
            color: #fff;
            padding: 15px 25px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            z-index: 9999;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.4s ease;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
        }
        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        /* ===== RESPONSIVE ===== */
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
            .menu-grid-full {
                grid-template-columns: 1fr 1fr;
            }
            .toast {
                bottom: 20px;
                right: 20px;
                left: 20px;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 26px;
            }
            .menu-grid-full {
                grid-template-columns: 1fr;
            }
            .btn-large {
                padding: 14px 30px;
                font-size: 16px;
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
                    <li><a href="order.php" class="active">🛍️ Pesan</a></li>
                    <li><a href="reservation.php">📅 Reservasi</a></li>
                    <li>
                        <a href="cart.php" class="cart-icon">
                            🛒
                            <span class="cart-count empty" id="cartCount">0</span>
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

    <!-- ===== ORDER PAGE ===== -->
    <section class="order-page">
        <div class="container">
            <h1 class="page-title">🛍️ <span class="highlight">Pesan</span> Sekarang</h1>
            <p class="page-subtitle">Pilih menu favoritmu dan langsung checkout!</p>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $success ? 'success' : 'error'; ?>">
                    <?php echo $message; ?>
                    <?php if ($success && isset($_SESSION['order_number'])): ?>
                        <span class="order-number">📋 Nomor Order: <?php echo $_SESSION['order_number']; ?></span>
                        <?php unset($_SESSION['order_number']); ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- ===== MENU GRID ===== -->
            <div class="menu-grid-full">
                <?php if (count($menu_items) > 0): ?>
                    <?php foreach ($menu_items as $item): ?>
                        <div class="menu-card-full">
                            <div class="menu-image-full">
                                <?php
                                $folder = $item['type'] == 'makanan' ? 'makanan' : 'minuman';
                                $image_path = 'uploads/' . $folder . '/' . $item['image'];
                                $image_exists = false;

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
                                    <span class="no-image"><?php echo $item['type'] == 'makanan' ? '🍽️' : '☕'; ?></span>
                                    <span class="placeholder-text"><?php echo $item['name']; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="menu-info-full">
                                <h3><?php echo $item['name']; ?></h3>
                                <span class="category-tag"><?php echo $item['category_name']; ?></span>
                                <p><?php echo $item['description']; ?></p>
                                <div class="menu-footer">
                                    <span class="price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></span>
                                    <?php if ($item['is_available']): ?>
                                        <!-- ===== TOMBOL PESAN - BUTTON, BUKAN LINK ===== -->
                                        <button onclick="tambahKeKeranjang(<?php echo $item['id']; ?>, '<?php echo addslashes($item['name']); ?>', <?php echo $item['price']; ?>)" class="btn-pesan">
                                            🛒 Pesan
                                        </button>
                                    <?php else: ?>
                                        <span class="btn-disabled">❌ Habis</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty-message">😅 Belum ada menu tersedia.</p>
                <?php endif; ?>
            </div>

            <!-- ===== TOMBOL LIHAT KERANJANG ===== -->
            <div class="text-center">
                <a href="cart.php" class="btn btn-primary btn-large">
                    🛒 Lihat Keranjang & Checkout
                </a>
            </div>
        </div>
    </section>

    <!-- ===== TOAST ===== -->
    <div class="toast" id="toast">✅ Ditambahkan ke keranjang!</div>

    <!-- ===== JAVASCRIPT ===== -->
    <script>
        // ============================================
        // FUNGSI KERANJANG
        // ============================================
        function getCart() {
            try {
                const data = localStorage.getItem('cart');
                if (data === null) return [];
                return JSON.parse(data);
            } catch (e) {
                return [];
            }
        }

        function saveCart(cart) {
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
        }

        function updateCartCount() {
            const cart = getCart();
            const count = cart.reduce((sum, item) => sum + (item.quantity || 0), 0);
            const badge = document.getElementById('cartCount');
            if (badge) {
                badge.textContent = count;
                if (count === 0) {
                    badge.classList.add('empty');
                } else {
                    badge.classList.remove('empty');
                }
            }
        }

        // ============================================
        // TAMBAH KE KERANJANG - TIDAK PINDAH HALAMAN
        // ============================================
        function tambahKeKeranjang(id, name, price) {
            let cart = getCart();
            
            const existing = cart.find(item => item.id === id);
            
            if (existing) {
                existing.quantity += 1;
            } else {
                cart.push({
                    id: id,
                    name: name,
                    price: price,
                    quantity: 1
                });
            }
            
            saveCart(cart);
            showToast('✅ ' + name + ' ditambahkan ke keranjang!');
            updateCartCount();
        }

        // ============================================
        // SHOW TOAST
        // ============================================
        function showToast(message) {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 2500);
        }

        // ============================================
        // MOBILE MENU
        // ============================================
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

        // ============================================
        // INIT
        // ============================================
        document.addEventListener('DOMContentLoaded', function() {
            updateCartCount();
        });
    </script>

</body>
</html>