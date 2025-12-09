<?php
session_start();

if (!isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit;
}

if ($_SESSION['role'] === "admin") {
    header("Location: detail-pengaduan-admin.php?id=" . $_GET['id']);
    exit;
} else {
    header("Location: detail-pengaduan-user.php?id=" . $_GET['id']);
    exit;
}
?>
