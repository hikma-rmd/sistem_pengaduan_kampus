<?php
session_start();
include "../config.php";

if (!isset($_SESSION['user_id'])) { exit("Unauthorized"); }

$user_id = $_SESSION['user_id'];
$id = intval($_GET['id']);

// cek kepemilikan
$q = mysqli_query($connect, "
   SELECT foto FROM pengaduan WHERE id=$id AND user_id=$user_id
");
$data = mysqli_fetch_assoc($q);

if (!$data) { exit("Anda tidak punya akses!"); }

// hapus foto
$fotoPath = "../assets/uploads/pengaduan/" . $data['foto'];
if (!empty($data['foto']) && file_exists($fotoPath)) {
    unlink($fotoPath);
}

// hapus laporan
mysqli_query($connect, "DELETE FROM pengaduan WHERE id=$id AND user_id=$user_id");

echo "<script>alert('Pengaduan berhasil dihapus!'); 
window.location='../views/riwayat-pengaduan.php';</script>";
