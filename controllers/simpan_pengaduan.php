<?php
session_start();
include "../config.php";

// Cek login user
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id  = $_SESSION['user_id'];
$jenis    = $_POST['jenis'];          // fasilitas / kehilangan
$judul    = $_POST['judul'];
$kategori = $_POST['kategori'];
$lokasi   = $_POST['lokasi'];
$deskripsi = $_POST['deskripsi'];
$informasi = $_POST['informasi'] ?? NULL;

// ---- Upload Foto Bukti (opsional) ----
$foto = NULL;

if (!empty($_FILES['foto']['name'])) {
    $uploadDir = "../assets/uploads/pengaduan/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileTmp  = $_FILES['foto']['tmp_name'];
    $fileName = time() . "_" . $_FILES['foto']['name'];

    if (move_uploaded_file($fileTmp, $uploadDir . $fileName)) {
        $foto = $fileName;
    }
}

// ---- Simpan ke DB ----
$query = mysqli_query($connect, "
    INSERT INTO pengaduan (user_id, jenis, judul, kategori, lokasi, deskripsi, informasi_tambahan, foto)
    VALUES ('$user_id', '$jenis', '$judul', '$kategori', '$lokasi', '$deskripsi', '$informasi', '$foto')
");

if ($query) {
    echo "<script>alert('Pengaduan berhasil dikirim!'); 
          window.location='../user/riwayat_pengaduan.php';</script>";
} else {
    echo "<script>alert('Gagal mengirim pengaduan!'); 
          window.location='../user/input_pengaduan.php';</script>";
}
?>
