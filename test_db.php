<?php
require_once 'includes/config.php';

// Query users
$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll();

// Tampilkan hasil
echo "<h1>📊 Data Users</h1>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Created At</th></tr>";

foreach ($users as $user) {
    echo "<tr>";
    echo "<td>" . $user['id'] . "</td>";
    echo "<td>" . $user['username'] . "</td>";
    echo "<td>" . ($user['email'] ?? '-') . "</td>";
    echo "<td>" . $user['created_at'] . "</td>";
    echo "</tr>";
}

echo "</table>";
echo "<p><strong>Total Users:</strong> " . count($users) . "</p>";
?>