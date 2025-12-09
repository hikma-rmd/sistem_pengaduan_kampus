<?php
session_start();
include "../config.php";

// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// AMBIL DATA DARI FORM
$jenis      = $_POST['jenis_pengaduan'];    // fasilitas / kehilangan
$judul      = mysqli_real_escape_string($connect, $_POST['judul']);
$kategori   = mysqli_real_escape_string($connect, $_POST['kategori']);
$lokasi     = mysqli_real_escape_string($connect, $_POST['lokasi']);
$deskripsi  = mysqli_real_escape_string($connect, $_POST['deskripsi']);
$tanggal    = date("Y-m-d");                // masuk ke kolom tanggal_lapor

// Kolom tambahan (opsional)
$informasi_tambahan = "";  // jika mau dipakai nanti

// === PROSES UPLOAD FOTO ===
$fotoName = NULL;

if (!empty($_FILES['foto']['name'])) {

    $uploadDir = "../assets/uploads/pengaduan/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $tmp   = $_FILES['foto']['tmp_name'];
    $fname = time() . "_" . $_FILES['foto']['name'];

    if (move_uploaded_file($tmp, $uploadDir . $fname)) {
        $fotoName = $fname;
    }
}

// === SIMPAN KE DATABASE ===
$query = mysqli_query($connect, "
    INSERT INTO pengaduan 
    (user_id, jenis, judul, kategori, lokasi, deskripsi, foto, tanggal_lapor, status, informasi_tambahan)
    VALUES 
    ('$user_id', '$jenis', '$judul', '$kategori', '$lokasi', '$deskripsi', '$fotoName', '$tanggal', 'pending', '$informasi_tambahan')
");

// === CEK BERHASIL ===
if ($query) {
    echo "<script>
            alert('Pengaduan berhasil dikirim!');
            window.location='../views/riwayat-pengaduan.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal mengirim pengaduan!');
            window.location='../views/input-pengaduan.php';
          </script>";
}
?>
