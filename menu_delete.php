<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: menu.php?msg=deleted');
        exit;
    } catch (Exception $e) {
        header('Location: menu.php?msg=error');
        exit;
    }
}

header('Location: menu.php');
exit;
?>