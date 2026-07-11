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
        // Cek apakah kategori digunakan di menu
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

header('Location: categories.php');
exit;
?>