<?php
// Cek apakah user sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    return;
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
/* ===== SIDEBAR ===== */
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    bottom: 0;
    width: 250px;
    background: rgba(10, 10, 10, 0.98);
    border-right: 1px solid rgba(255,255,255,0.05);
    padding: 30px 0;
    z-index: 999;
    overflow-y: auto;
    transition: all 0.3s ease;
}
.sidebar .brand {
    text-align: center;
    padding: 0 20px 30px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    margin-bottom: 20px;
}
.sidebar .brand h2 {
    font-size: 24px;
    background: linear-gradient(135deg, #ff6b6b, #f5c842);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.sidebar .brand small {
    color: #666;
    font-size: 12px;
    -webkit-text-fill-color: #666;
}
.sidebar .user-info {
    text-align: center;
    padding: 15px 20px;
    margin: 0 15px 20px;
    background: rgba(255,255,255,0.03);
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.05);
}
.sidebar .user-info .avatar {
    font-size: 40px;
    display: block;
    margin-bottom: 5px;
}
.sidebar .user-info .name {
    font-weight: 600;
    color: #fff;
}
.sidebar .user-info .role {
    font-size: 12px;
    color: #888;
}
.sidebar .nav-menu {
    list-style: none;
    padding: 0 15px;
}
.sidebar .nav-menu li {
    margin-bottom: 5px;
}
.sidebar .nav-menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 10px;
    color: #aaa;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
}
.sidebar .nav-menu a:hover {
    background: rgba(255,255,255,0.05);
    color: #fff;
}
.sidebar .nav-menu a.active {
    background: linear-gradient(135deg, rgba(255,107,107,0.15), rgba(245,200,66,0.15));
    color: #ff6b6b;
}
.sidebar .nav-menu a .icon {
    font-size: 18px;
    width: 24px;
    text-align: center;
}
.sidebar .nav-menu .divider {
    height: 1px;
    background: rgba(255,255,255,0.05);
    margin: 15px 0;
}
.sidebar .logout-link {
    color: #e74c3c !important;
}
.sidebar .logout-link:hover {
    background: rgba(231,76,60,0.15) !important;
}

/* ===== BADGE NOTIFIKASI ===== */
.badge-notif {
    margin-left: auto;
    background: #e74c3c;
    color: #fff;
    padding: 2px 10px;
    border-radius: 50px;
    font-size: 11px;
    font-weight: 700;
    min-width: 20px;
    text-align: center;
    animation: pulse 2s infinite;
    display: none;
}
.badge-notif.show {
    display: inline-block;
}
.badge-notif.zero {
    background: rgba(255,255,255,0.05);
    color: #555;
    animation: none;
}
@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

/* ===== MAIN CONTENT ===== */
.main-content {
    margin-left: 250px;
    padding: 30px;
    min-height: 100vh;
}

/* ===== SIDEBAR TOGGLE ===== */
.sidebar-toggle {
    display: none;
    position: fixed;
    top: 15px;
    left: 15px;
    z-index: 1001;
    background: rgba(10,10,10,0.9);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px;
    color: #fff;
    padding: 10px 14px;
    cursor: pointer;
    font-size: 20px;
    transition: all 0.3s ease;
}
.sidebar-toggle:hover {
    background: rgba(255,107,107,0.2);
}
.sidebar-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 998;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .sidebar-toggle {
        display: block;
    }
    .sidebar {
        transform: translateX(-100%);
        width: 280px;
    }
    .sidebar.open {
        transform: translateX(0);
    }
    .sidebar-overlay.open {
        display: block;
    }
    .main-content {
        margin-left: 0;
        padding: 20px 15px;
        padding-top: 70px;
    }
}
</style>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar" id="sidebar">
    <div class="brand">
        <h2>☕ SIKOLA</h2>
        <small>Admin Panel</small>
    </div>
    
    <div class="user-info">
        <span class="avatar">👤</span>
        <div class="name"><?php echo $_SESSION['admin_username'] ?? 'Admin'; ?></div>
        <div class="role">Administrator</div>
    </div>
    
    <ul class="nav-menu">
        <li>
            <a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <span class="icon">📊</span> Dashboard
            </a>
        </li>
        <li>
            <a href="menu.php" class="<?php echo in_array($current_page, ['menu.php', 'menu_add.php', 'menu_edit.php']) ? 'active' : ''; ?>">
                <span class="icon">📋</span> Kelola Menu
            </a>
        </li>
        <li>
            <a href="categories.php" class="<?php echo in_array($current_page, ['categories.php', 'category_add.php', 'category_edit.php']) ? 'active' : ''; ?>">
                <span class="icon">📂</span> Kategori
            </a>
        </li>
        <li>
            <a href="orders.php" class="<?php echo $current_page == 'orders.php' ? 'active' : ''; ?>">
                <span class="icon">🛍️</span> Pesanan
                <span class="badge-notif" id="orderBadge">0</span>
            </a>
        </li>
        <li>
            <a href="reservations.php" class="<?php echo $current_page == 'reservations.php' ? 'active' : ''; ?>">
                <span class="icon">📅</span> Reservasi
                <span class="badge-notif" id="reservationBadge">0</span>
            </a>
        </li>
        <li class="divider"></li>
        <li>
            <a href="change_password.php" class="<?php echo $current_page == 'change_password.php' ? 'active' : ''; ?>">
                <span class="icon">🔑</span> Ganti Password
            </a>
        </li>
        <li>
            <a href="logout.php" class="logout-link">
                <span class="icon">🚪</span> Logout
            </a>
        </li>
    </ul>
</div>

<!-- ===== SIDEBAR OVERLAY ===== -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- ===== SIDEBAR TOGGLE ===== -->
<button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('open');
}

// Tutup sidebar saat klik di luar
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sidebar');
    const toggle = document.querySelector('.sidebar-toggle');
    if (window.innerWidth <= 768) {
        if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
            sidebar.classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('open');
        }
    }
});

// Tutup sidebar saat resize ke desktop
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('open');
    }
});

// ===== NOTIFIKASI PESANAN BARU =====
function checkNewOrders() {
    fetch('check_new_orders.php')
        .then(response => response.json())
        .then(data => {
            if (data.error) return;
            
            // Update badge pesanan
            const orderBadge = document.getElementById('orderBadge');
            if (orderBadge) {
                if (data.pending_orders > 0) {
                    orderBadge.textContent = data.pending_orders;
                    orderBadge.className = 'badge-notif show';
                } else {
                    orderBadge.textContent = '0';
                    orderBadge.className = 'badge-notif zero';
                }
            }
            
            // Update badge reservasi
            const resBadge = document.getElementById('reservationBadge');
            if (resBadge) {
                if (data.pending_reservations > 0) {
                    resBadge.textContent = data.pending_reservations;
                    resBadge.className = 'badge-notif show';
                } else {
                    resBadge.textContent = '0';
                    resBadge.className = 'badge-notif zero';
                }
            }
        })
        .catch(error => console.log('Error:', error));
}

// ===== HILANGKAN NOTIFIKASI SAAT DI TEKAN =====
document.addEventListener('DOMContentLoaded', function() {
    // Saat klik menu Pesanan
    const orderLink = document.querySelector('a[href="orders.php"]');
    if (orderLink) {
        orderLink.addEventListener('click', function() {
            const badge = document.getElementById('orderBadge');
            if (badge) {
                badge.className = 'badge-notif zero';
                badge.textContent = '0';
            }
        });
    }

    // Saat klik menu Reservasi
    const resLink = document.querySelector('a[href="reservations.php"]');
    if (resLink) {
        resLink.addEventListener('click', function() {
            const badge = document.getElementById('reservationBadge');
            if (badge) {
                badge.className = 'badge-notif zero';
                badge.textContent = '0';
            }
        });
    }
});

// Cek setiap 10 detik
setInterval(checkNewOrders, 10000);

// Cek pertama kali saat halaman dimuat
document.addEventListener('DOMContentLoaded', checkNewOrders);

console.log('🔔 Notifikasi pesanan aktif!');
</script>