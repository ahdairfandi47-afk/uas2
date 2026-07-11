<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Hapus kategori
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM menu_items WHERE category_id = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetchColumn();
        
        if ($count > 0) {
            header('Location: categories.php?msg=Kategori masih digunakan di menu, tidak bisa dihapus');
            exit;
        }
        
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: categories.php?msg=Kategori berhasil dihapus');
        exit;
    } catch (Exception $e) {
        header('Location: categories.php?msg=Gagal menghapus kategori');
        exit;
    }
}

// Ambil semua kategori
try {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY id ASC");
    $categories = $stmt->fetchAll();
} catch (Exception $e) {
    $categories = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - SIKOLA Admin</title>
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
            flex-wrap: wrap;
            gap: 15px;
        }
        .header h1 {
            font-size: 28px;
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn {
            padding: 10px 24px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #ff6b6b, #f5c842);
            color: #0a0a0a;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(255,107,107,0.3);
        }
        .btn-danger {
            background: rgba(231,76,60,0.2);
            color: #e74c3c;
            border: 1px solid rgba(231,76,60,0.2);
            padding: 5px 15px;
            font-size: 12px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-danger:hover {
            background: rgba(231,76,60,0.3);
        }
        .btn-edit {
            background: rgba(52,152,219,0.2);
            color: #3498db;
            border: 1px solid rgba(52,152,219,0.2);
            padding: 5px 15px;
            font-size: 12px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-edit:hover {
            background: rgba(52,152,219,0.3);
        }
        .btn-small {
            padding: 5px 12px;
            font-size: 12px;
        }
        .alert {
            padding: 12px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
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

        .table-wrapper {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 16px;
            overflow: hidden;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 400px;
        }
        thead {
            background: rgba(255,255,255,0.03);
        }
        th {
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        td {
            padding: 15px 20px;
            border-top: 1px solid rgba(255,255,255,0.05);
            font-size: 14px;
        }
        td .no-urut {
            color: #ff6b6b;
            font-weight: 700;
            font-size: 16px;
        }
        td .type-badge {
            padding: 3px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        td .type-badge.minuman {
            background: rgba(52,152,219,0.15);
            color: #3498db;
        }
        td .type-badge.makanan {
            background: rgba(241,196,15,0.15);
            color: #f1c40f;
        }
        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .empty {
            text-align: center;
            padding: 40px;
            color: #555;
        }
        .empty a {
            color: #ff6b6b;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 20px 15px;
                padding-top: 70px;
            }
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            th, td {
                padding: 10px 12px;
                font-size: 13px;
            }
            .actions {
                flex-direction: column;
            }
            .actions .btn {
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="header">
        <h1>📂 Kelola Kategori</h1>
        <a href="category_add.php" class="btn btn-primary">➕ Tambah Kategori</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-<?php echo strpos($_GET['msg'], 'berhasil') !== false ? 'success' : 'error'; ?>">
            <?php echo $_GET['msg']; ?>
        </div>
    <?php endif; ?>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Nama</th>
                    <th>Tipe</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($categories) > 0): ?>
                    <?php 
                    $no = 1;
                    foreach ($categories as $cat): 
                    ?>
                        <tr>
                            <td><span class="no-urut"><?php echo $no; ?></span></td>
                            <td><strong><?php echo htmlspecialchars($cat['name']); ?></strong></td>
                            <td>
                                <span class="type-badge <?php echo $cat['type']; ?>">
                                    <?php echo $cat['type'] == 'minuman' ? '☕ Minuman' : '🍽️ Makanan'; ?>
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="category_edit.php?id=<?php echo $cat['id']; ?>" class="btn btn-edit btn-small">✏️ Edit</a>
                                    <a href="categories.php?delete=<?php echo $cat['id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Yakin hapus kategori ini?')">🗑️ Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        $no++;
                    endforeach; 
                    ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="empty">
                            😅 Belum ada kategori. 
                            <a href="category_add.php">Tambah kategori sekarang</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>