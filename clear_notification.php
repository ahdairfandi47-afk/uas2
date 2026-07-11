<?php
session_start();
if (isset($_SESSION['admin_notification'])) {
    unset($_SESSION['admin_notification']);
}
echo json_encode(['success' => true]);
?>