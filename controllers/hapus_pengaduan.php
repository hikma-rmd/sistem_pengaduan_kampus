<?php
session_start();
include "../config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// CEK ID
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan!");
}

$id = intval($_GET['id']);

// AMBIL DATA FOTO
$q = mysqli_query($connect, "SELECT foto FROM pengaduan WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

// HAPUS FOTO (jika ada)
if ($data && $data['foto'] !== NULL) {

    $path = "../assets/uploads/" . $data['foto'];  // ← FOLDER BENAR

    if (file_exists($path)) {
        unlink($path);
    }
}

// HAPUS DATA
mysqli_query($connect, "DELETE FROM pengaduan WHERE id='$id'");

// REDIRECT
echo "<script>
        alert('Laporan berhasil dihapus!');
        window.location='../views/daftar-pengaduan.php';
      </script>";
?>
