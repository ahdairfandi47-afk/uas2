<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $category = $stmt->fetch();
} catch (Exception $e) {
    $category = false;
}

if (!$category) {
    header('Location: categories.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $type = $_POST['type'] ?? 'minuman';
    
    if (empty($name)) {
        $error = '⚠️ Nama kategori harus diisi!';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE categories SET name = ?, type = ? WHERE id = ?");
            if ($stmt->execute([$name, $type, $id])) {
                header('Location: categories.php?msg=Kategori berhasil diupdate');
                exit;
            } else {
                $error = '❌ Gagal mengupdate kategori.';
            }
        } catch (Exception $e) {
            $error = '❌ Error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - SIKOLA Admin</title>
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
        .form-wrapper {
            max-width: 500px;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 16px;
            padding: 30px;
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
        .form-group select {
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
        .form-group select:focus {
            border-color: #ff6b6b;
            outline: none;
            background: rgba(255,255,255,0.08);
        }
        .form-group select option {
            background: #1a1a1a;
            color: #fff;
        }
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            font-weight: 700;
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
        .btn-secondary {
            background: rgba(255,255,255,0.05);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .btn-secondary:hover {
            background: rgba(255,255,255,0.1);
        }
        .alert {
            padding: 12px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .alert-error {
            background: rgba(231,76,60,0.15);
            color: #e74c3c;
            border: 1px solid rgba(231,76,60,0.2);
        }
        .actions {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 20px 15px;
                padding-top: 70px;
            }
            .form-wrapper {
                padding: 20px;
            }
            .actions {
                flex-direction: column;
            }
            .actions .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="header">
        <h1>✏️ Edit Kategori</h1>
        <a href="categories.php" class="btn btn-secondary">← Kembali</a>
    </div>

    <div class="form-wrapper">
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nama Kategori <span class="required">*</span></label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Tipe <span class="required">*</span></label>
                <select name="type" required>
                    <option value="minuman" <?php echo $category['type'] == 'minuman' ? 'selected' : ''; ?>>☕ Minuman</option>
                    <option value="makanan" <?php echo $category['type'] == 'makanan' ? 'selected' : ''; ?>>🍽️ Makanan</option>
                </select>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">💾 Update</button>
                <a href="categories.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>