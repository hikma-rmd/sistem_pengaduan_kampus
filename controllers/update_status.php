<?php
session_start();
include "../config.php";

// CEK ADMIN
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// CEK ID
if (!isset($_POST['id']) || !isset($_POST['status'])) {
    die("Akses tidak valid!");
}

$id = intval($_POST['id']);
$status = $_POST['status'];

// ===== STATUS VALID =====
$allowed = ['pending', 'process', 'done'];

if (!in_array($status, $allowed)) {
    die("Status tidak valid!");
}

// UPDATE STATUS
mysqli_query($connect, "
    UPDATE pengaduan 
    SET status='$status' 
    WHERE id='$id'
");

// REDIRECT KE DETAIL PENGADUAN
echo "<script>
        alert('Status berhasil diperbarui!');
        window.location='../views/detail-pengaduan-admin.php?id=$id';
      </script>";
?>
