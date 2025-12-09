<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

if ($_SESSION['role'] !== 'user') {
    header("Location: dashboard_admin.php");
    exit;
}
?>
