<?php
require_once '../includes/config.php';

if (!isAdmin()) {
    header('Location: login.php');
    exit;
}

$message = '';
$action = $_GET['action'] ?? '';

// Save menu
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_menu'])) {
    $id = $_POST['id'] ?? 0;
    $category_id = $_POST['category_id'] ?? 0;
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    try {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE menu_items SET category_id=?, name=?, description=?, price=?, is_available=?, is_featured=? WHERE id=?");
            $stmt->execute([$category_id, $name, $description, $price, $is_available, $is_featured, $id]);
            $message = '✅ Menu berhasil diupdate!';
        } else {
            $stmt = $pdo->prepare("INSERT INTO menu_items (category_id, name, description, price, is_available, is_featured) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$category_id, $name, $description, $price, $is_available, $is_featured]);
            $message = '✅ Menu berhasil ditambahkan!';
        }
    } catch(Exception $e) {
        $message = '❌ Gagal menyimpan: ' . $e->getMessage();
    }
}

// Delete
if ($action === 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
    if ($stmt->execute([$_GET['id']])) {
        $message = '✅ Menu berhasil dihapus!';
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$menu_items = $pdo->query("SELECT m.*, c.name as category_name FROM menu_items m LEFT JOIN categories c ON m.category_id = c.id ORDER BY c.name, m.name")->fetchAll();

$edit_item = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $edit_item = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - Admin SIKOLA</title>
    <!-- CSS External -->
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        /* Form specific styles (since not in admin.css) */
        .form-container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-container h2 { margin-bottom: 20px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .form-group textarea { min-height: 60px; }
        .form-check { display: flex; gap: 20px; align-items: center; }
        .form-check label { margin: 0; display: flex; align-items: center; gap: 5px; font-weight: normal; }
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
            <h1>📋 Kelola Menu</h1>
            
            <?php if($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <h2><?php echo $edit_item ? '✏️ Edit Menu' : '➕ Tambah Menu Baru'; ?></h2>
                <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $edit_item['id'] ?? 0; ?>">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nama Menu *</label>
                            <input type="text" name="name" value="<?php echo $edit_item['name'] ?? ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Kategori *</label>
                            <select name="category_id" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo (isset($edit_item) && $edit_item['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                    <?php echo $cat['name']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description"><?php echo $edit_item['description'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Harga (Rp) *</label>
                            <input type="number" name="price" step="1000" value="<?php echo $edit_item['price'] ?? 0; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <div class="form-check">
                                <label><input type="checkbox" name="is_available" <?php echo (!isset($edit_item) || $edit_item['is_available']) ? 'checked' : ''; ?>> Tersedia</label>
                                <label><input type="checkbox" name="is_featured" <?php echo (isset($edit_item) && $edit_item['is_featured']) ? 'checked' : ''; ?>> Menu Unggulan</label>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" name="save_menu" class="btn btn-primary"><?php echo $edit_item ? 'Update Menu' : 'Tambah Menu'; ?></button>
                    <?php if($edit_item): ?>
                        <a href="manage_menu.php" class="btn btn-secondary">Batal</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <div class="table-container">
                <h3>📋 Daftar Menu</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($menu_items as $item): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong><?php echo $item['name']; ?></strong></td>
                            <td><?php echo $item['category_name']; ?></td>
                            <td><?php echo formatRupiah($item['price']); ?></td>
                            <td>
                                <?php if($item['is_available']): ?>
                                    <span class="badge badge-success">✅ Tersedia</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">❌ Habis</span>
                                <?php endif; ?>
                                <?php if($item['is_featured']): ?>
                                    <span class="badge badge-featured">⭐ Unggulan</span>
                                <?php endif; ?>
                            </td>
                            <td class="actions">
                                <a href="manage_menu.php?action=edit&id=<?php echo $item['id']; ?>" class="btn btn-warning">Edit</a>
                                <a href="manage_menu.php?action=delete&id=<?php echo $item['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus menu ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>