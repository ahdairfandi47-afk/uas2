<?php
// debug_login.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔍 DEBUG LOGIN SYSTEM</h2>";

// 1. Cek config
echo "<h3>1. Cek Config</h3>";
if (file_exists('../includes/config.php')) {
    echo "✅ config.php ditemukan<br>";
    require_once '../includes/config.php';
    echo "✅ config.php berhasil di-load<br>";
} else {
    echo "❌ config.php TIDAK ditemukan di ../includes/config.php<br>";
    die("Stop");
}

// 2. Cek koneksi database
echo "<h3>2. Cek Database</h3>";
try {
    $pdo->query("SELECT 1");
    echo "✅ Koneksi database: BERHASIL<br>";
} catch(Exception $e) {
    echo "❌ Koneksi database: GAGAL - " . $e->getMessage() . "<br>";
    die("Stop");
}

// 3. Cek tabel users
echo "<h3>3. Cek Tabel Users</h3>";
try {
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    if (in_array('users', $tables)) {
        echo "✅ Tabel 'users' ditemukan<br>";
    } else {
        echo "❌ Tabel 'users' TIDAK ditemukan!<br>";
        echo "Tabel yang ada: " . implode(', ', $tables) . "<br>";
        die("Stop");
    }
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// 4. Cek struktur tabel users
echo "<h3>4. Struktur Tabel Users</h3>";
try {
    $columns = $pdo->query("DESCRIBE users")->fetchAll();
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    foreach($columns as $col) {
        echo "<tr>";
        echo "<td>" . $col['Field'] . "</td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . $col['Key'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// 5. Cek data users
echo "<h3>5. Data Users</h3>";
try {
    $users = $pdo->query("SELECT * FROM users")->fetchAll();
    if (count($users) > 0) {
        echo "✅ Total user: " . count($users) . "<br>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Username</th><th>Password Hash</th><th>Name</th><th>Status</th></tr>";
        foreach($users as $user) {
            echo "<tr>";
            echo "<td>" . $user['id'] . "</td>";
            echo "<td>" . $user['username'] . "</td>";
            echo "<td style='font-size:11px;'>" . substr($user['password'], 0, 30) . "...</td>";
            echo "<td>" . ($user['name'] ?? '-') . "</td>";
            echo "<td>" . ($user['status'] ?? 'active') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "❌ TIDAK ADA data users!<br>";
    }
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// 6. Test login dengan password
echo "<h3>6. Test Login</h3>";
if (isset($_POST['test_username']) && isset($_POST['test_password'])) {
    $test_user = $_POST['test_username'];
    $test_pass = $_POST['test_password'];
    
    echo "Testing login dengan: <strong>$test_user</strong> / <strong>$test_pass</strong><br>";
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$test_user]);
        $user = $stmt->fetch();
        
        if ($user) {
            echo "✅ User ditemukan!<br>";
            echo "Password hash di DB: " . $user['password'] . "<br>";
            
            if (password_verify($test_pass, $user['password'])) {
                echo "✅✅✅ PASSWORD BENAR! Login akan sukses!<br>";
            } else {
                echo "❌ PASSWORD SALAH!<br>";
                
                // Coba generate hash baru
                $new_hash = password_hash($test_pass, PASSWORD_DEFAULT);
                echo "Hash baru untuk '$test_pass': " . $new_hash . "<br>";
                echo "💡 Jalankan query update: UPDATE users SET password = '$new_hash' WHERE username = '$test_user'<br>";
            }
        } else {
            echo "❌ User '$test_user' TIDAK ditemukan!<br>";
        }
    } catch(Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "<br>";
    }
} else {
    ?>
    <form method="POST">
        <h4>Test Login Manual:</h4>
        <input type="text" name="test_username" placeholder="Username" value="admin">
        <input type="text" name="test_password" placeholder="Password" value="admin123">
        <button type="submit">Test Login</button>
    </form>
    <?php
}

// 7. Cek session
echo "<h3>7. Session Status</h3>";
session_start();
echo "Session ID: " . session_id() . "<br>";
echo "Session data: <pre>";
print_r($_SESSION);
echo "</pre>";

// 8. Rekomendasi
echo "<h3>8. Rekomendasi</h3>";
echo "<ul>";
echo "<li>Jika user admin tidak ada, jalankan SQL di bawah</li>";
echo "<li>Jika password salah, reset password</li>";
echo "<li>Jika tabel tidak ada, buat tabel users</li>";
echo "</ul>";

// 9. SQL untuk reset
echo "<h3>9. SQL Reset Password</h3>";
$new_hash = password_hash('admin123', PASSWORD_DEFAULT);
echo "<pre style='background:#f4f4f4;padding:10px;border-radius:5px;'>";
echo "-- Reset password admin menjadi 'admin123'\n";
echo "UPDATE users SET password = '$new_hash' WHERE username = 'admin';\n\n";
echo "-- Atau insert user baru\n";
echo "INSERT INTO users (username, password, name, role, status) \n";
echo "VALUES ('admin', '$new_hash', 'Administrator', 'admin', 'active');\n";
echo "</pre>";
?>