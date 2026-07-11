<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - <?php echo SITE_NAME; ?></title>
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
            border-bottom: 1px solid rgba(255,255,255,0.05);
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

        .cart-icon {
            position: relative;
            font-size: 22px;
            padding: 5px 10px !important;
            color: #fff !important;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .cart-icon:hover { color: #ff6b6b !important; }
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
        .menu-toggle.active span:nth-child(2) { opacity: 0; }
        .menu-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(6px, -6px);
        }

        /* ===== CART PAGE ===== */
        .cart-page {
            padding: 120px 0 60px;
            min-height: 80vh;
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

        .cart-wrapper {
            max-width: 800px;
            margin: 0 auto;
        }

        /* ===== FORM DATA DIRI ===== */
        .data-diri {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
        }
        .data-diri h2 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 20px;
            text-align: center;
        }
        .data-diri h2 span {
            color: #ff6b6b;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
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
            font-size: 14px;
            transition: all 0.3s ease;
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

        /* ===== CART EMPTY ===== */
        .cart-empty {
            text-align: center;
            padding: 80px 20px;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 20px;
        }
        .cart-empty .icon {
            font-size: 80px;
            display: block;
            margin-bottom: 20px;
        }
        .cart-empty h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .cart-empty p {
            color: #888;
            margin-bottom: 20px;
        }

        /* ===== CART ITEM ===== */
        .cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 16px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            flex-wrap: wrap;
            gap: 10px;
        }
        .cart-item:hover {
            border-color: rgba(255,107,107,0.2);
        }
        .cart-item .item-info {
            flex: 1;
            min-width: 120px;
        }
        .cart-item .item-name {
            font-size: 18px;
            font-weight: 600;
        }
        .cart-item .item-price {
            color: #ff6b6b;
            font-weight: 700;
            font-size: 14px;
        }
        .cart-item .item-quantity {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .cart-item .qty-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.05);
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .cart-item .qty-btn:hover {
            background: rgba(255,107,107,0.2);
            border-color: #ff6b6b;
        }
        .cart-item .qty-number {
            font-weight: 700;
            font-size: 18px;
            min-width: 30px;
            text-align: center;
        }
        .cart-item .item-total {
            font-weight: 700;
            font-size: 18px;
            min-width: 100px;
            text-align: right;
        }
        .cart-item .btn-remove {
            background: rgba(231,76,60,0.15);
            border: 1px solid rgba(231,76,60,0.2);
            color: #e74c3c;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .cart-item .btn-remove:hover {
            background: rgba(231,76,60,0.3);
        }

        /* ===== CART SUMMARY ===== */
        .cart-summary {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 30px;
            margin-top: 30px;
        }
        .cart-summary .row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
        }
        .cart-summary .total {
            font-size: 24px;
            font-weight: 800;
            border-top: 2px solid rgba(255,255,255,0.05);
            padding-top: 15px;
            margin-top: 10px;
        }
        .cart-summary .total .amount {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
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
        .btn-secondary:hover {
            background: rgba(255,255,255,0.1);
        }
        .btn-danger {
            background: rgba(231,76,60,0.15);
            color: #e74c3c;
            border: 1px solid rgba(231,76,60,0.2);
        }
        .btn-danger:hover {
            background: rgba(231,76,60,0.25);
        }
        .btn-checkout {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
            padding: 14px 40px;
            font-size: 16px;
        }
        .btn-checkout:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(255,107,107,0.3);
        }

        .cart-actions {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .cart-actions .btn {
            flex: 1;
            text-align: center;
            min-width: 150px;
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
            .nav-links.open { display: flex; }
            .menu-toggle { display: flex; }
            .page-title { font-size: 32px; }
            .cart-item {
                flex-direction: column;
                align-items: stretch;
            }
            .cart-item .item-info { text-align: center; }
            .cart-item .item-quantity { justify-content: center; }
            .cart-item .item-total { text-align: center; min-width: unset; }
            .cart-item .btn-remove { align-self: center; }
            .cart-actions { flex-direction: column; }
            .cart-actions .btn { flex: unset; width: 100%; min-width: unset; }
            .cart-summary .total { font-size: 20px; }
            .form-row { grid-template-columns: 1fr; }
            .data-diri { padding: 20px; }
            .toast {
                bottom: 20px;
                right: 20px;
                left: 20px;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .cart-item .item-name { font-size: 16px; }
            .cart-item .qty-btn { width: 28px; height: 28px; font-size: 14px; }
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
                    <li><a href="reservation.php">📅 Reservasi</a></li>
                    <li>
                        <a href="cart.php" class="cart-icon active">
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

    <!-- ===== CART PAGE ===== -->
    <section class="cart-page">
        <div class="container">
            <div class="cart-wrapper">
                <h1 class="page-title">🛒 <span class="highlight">Keranjang</span> Saya</h1>
                <p class="page-subtitle">Daftar pesanan yang sudah kamu pilih</p>

                <!-- ========================================== -->
                <!-- FORM DATA DIRI - TANPA EMAIL              -->
                <!-- ========================================== -->
                <div class="data-diri">
                    <h2>📝 <span>Data</span> Pemesan</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nama Lengkap <span class="required">*</span></label>
                            <input type="text" id="customer_name" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="form-group">
                            <label>Nomor WhatsApp <span class="required">*</span></label>
                            <input type="text" id="customer_phone" placeholder="08xxxxxxxxxx" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Tipe Pesanan</label>
                        <select id="order_type">
                            <option value="dine_in">🍽️ Makan di Tempat</option>
                            <option value="takeaway">🛍️ Takeaway</option>
                            <option value="delivery">🛵 Delivery</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Catatan</label>
                        <textarea id="notes" placeholder="Misal: tingkat kepedasan, alergi, permintaan khusus"></textarea>
                    </div>
                </div>

                <!-- ===== CART CONTAINER ===== -->
                <div id="cart-container">
                    <!-- Akan diisi oleh JavaScript -->
                </div>
            </div>
        </div>
    </section>

    <!-- ===== TOAST ===== -->
    <div class="toast" id="toast">✅ Berhasil!</div>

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

        function formatRupiah(angka) {
            return 'Rp ' + Number(angka).toLocaleString('id-ID');
        }

        // ============================================
        // RENDER CART
        // ============================================
        function renderCart() {
            const container = document.getElementById('cart-container');
            const cart = getCart();

            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="cart-empty">
                        <span class="icon">🛒</span>
                        <h2>Keranjang Kosong</h2>
                        <p>Belum ada pesanan nih. Yuk, pilih menu favoritmu!</p>
                        <a href="menu.php" class="btn btn-primary">Lihat Menu</a>
                    </div>
                `;
                return;
            }

            let html = '';
            let subtotal = 0;

            cart.forEach((item, index) => {
                const itemTotal = (item.price || 0) * (item.quantity || 0);
                subtotal += itemTotal;

                html += `
                    <div class="cart-item">
                        <div class="item-info">
                            <div class="item-name">${item.name || 'Menu'}</div>
                            <div class="item-price">${formatRupiah(item.price || 0)}</div>
                        </div>
                        <div class="item-quantity">
                            <button class="qty-btn" onclick="updateQuantity(${index}, -1)">−</button>
                            <span class="qty-number">${item.quantity || 0}</span>
                            <button class="qty-btn" onclick="updateQuantity(${index}, 1)">+</button>
                        </div>
                        <div class="item-total">${formatRupiah(itemTotal)}</div>
                        <button class="btn-remove" onclick="removeItem(${index})" title="Hapus">✕</button>
                    </div>
                `;
            });

            html += `
                <div class="cart-summary">
                    <div class="row">
                        <span>Subtotal</span>
                        <span>${formatRupiah(subtotal)}</span>
                    </div>
                    <div class="row total">
                        <span>Total</span>
                        <span class="amount">${formatRupiah(subtotal)}</span>
                    </div>
                    <div class="cart-actions">
                        <a href="menu.php" class="btn btn-secondary">➕ Tambah Pesanan</a>
                        <button onclick="goToCheckout()" class="btn btn-primary btn-checkout">🛍️ Checkout</button>
                        <button onclick="clearCart()" class="btn btn-danger">🗑️ Kosongkan</button>
                    </div>
                </div>
            `;

            container.innerHTML = html;
        }

        // ============================================
        // UPDATE QUANTITY
        // ============================================
        function updateQuantity(index, change) {
            const cart = getCart();
            if (index >= 0 && index < cart.length) {
                cart[index].quantity = (cart[index].quantity || 0) + change;
                if (cart[index].quantity <= 0) {
                    cart.splice(index, 1);
                }
                saveCart(cart);
                renderCart();
                showToast('✅ Jumlah diperbarui');
            }
        }

        function removeItem(index) {
            const cart = getCart();
            if (index >= 0 && index < cart.length) {
                cart.splice(index, 1);
                saveCart(cart);
                renderCart();
                showToast('🗑️ Item dihapus dari keranjang');
            }
        }

        function clearCart() {
            if (confirm('Yakin ingin mengosongkan keranjang?')) {
                saveCart([]);
                renderCart();
                showToast('🗑️ Keranjang telah dikosongkan');
            }
        }

        // ============================================
        // CHECKOUT - DENGAN DATA DIRI (TANPA EMAIL)
        // ============================================
        function goToCheckout() {
            const cart = getCart();
            
            if (cart.length === 0) {
                alert('⚠️ Keranjang kosong! Silakan pilih menu terlebih dahulu.');
                return;
            }

            // Ambil data diri
            const name = document.getElementById('customer_name').value.trim();
            const phone = document.getElementById('customer_phone').value.trim();
            const orderType = document.getElementById('order_type').value;
            const notes = document.getElementById('notes').value.trim();

            // Validasi
            if (!name) {
                alert('⚠️ Silakan isi nama lengkap!');
                document.getElementById('customer_name').focus();
                return;
            }

            if (!phone) {
                alert('⚠️ Silakan isi nomor WhatsApp!');
                document.getElementById('customer_phone').focus();
                return;
            }

            // Siapkan data
            const orderData = {
                customer_name: name,
                customer_phone: phone,
                order_type: orderType,
                notes: notes,
                items: cart
            };

            // Tampilkan loading
            const btn = document.querySelector('.btn-checkout');
            if (btn) {
                btn.textContent = '⏳ Memproses...';
                btn.disabled = true;
            }

            // Kirim ke process_order.php
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'process_order.php';
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'order_data';
            input.value = JSON.stringify(orderData);
            form.appendChild(input);
            
            document.body.appendChild(form);
            form.submit();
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
            renderCart();
            updateCartCount();
        });
    </script>

</body>
</html>