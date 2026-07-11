<?php
session_start();
require_once '../includes/config.php';

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: orders.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = '⚠️ Silakan isi username dan password!';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && $password == $user['password']) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            header('Location: orders.php');
            exit;
        } else {
            $error = '❌ Username atau password salah!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SIKOLA</title>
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
        .login-container {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 24px;
            padding: 50px 40px;
            max-width: 420px;
            width: 100%;
        }
        .logo { text-align: center; margin-bottom: 30px; }
        .logo h1 { font-size: 36px; font-weight: 900; background: linear-gradient(135deg, #ff6b6b, #f5c842); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .logo span { display: block; font-size: 14px; color: #888; }
        .login-title { text-align: center; font-size: 22px; font-weight: 700; margin-bottom: 8px; }
        .login-subtitle { text-align: center; color: #888; font-size: 14px; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px; color: #aaa; }
        .form-group input {
            width: 100%;
            padding: 14px 18px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }
        .form-group input:focus { border-color: #ff6b6b; outline: none; }
        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
        }
        .btn-primary { background: linear-gradient(135deg, #ff6b6b, #f5c842); color: #0a0a0a; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(255,107,107,0.3); }
        .error-message {
            background: rgba(231,76,60,0.15);
            border: 1px solid rgba(231,76,60,0.2);
            color: #e74c3c;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
            text-align: center;
        }
        .back-link { text-align: center; margin-top: 20px; }
        .back-link a { color: #888; text-decoration: none; font-size: 14px; }
        .back-link a:hover { color: #ff6b6b; }
        .footer-text { text-align: center; margin-top: 25px; font-size: 12px; color: #444; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 20px; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <h1>SIKOLA</h1>
            <span>Admin Panel</span>
        </div>
        <h2 class="login-title">Selamat Datang</h2>
        <p class="login-subtitle">Masuk ke dashboard admin</p>
        <?php if ($error): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
        <div class="back-link">
            <a href="../index.php">← Kembali ke Website</a>
        </div>
        <div class="footer-text">
            &copy; <?php echo date('Y'); ?> SIKOLA Coffee & Eatery
        </div>
    </div>
</body>
</html>