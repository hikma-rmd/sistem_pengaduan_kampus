<?php
session_start();
include "../config.php";

// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// CEK POST ID
if (!isset($_POST['id'])) {
    die("ID tidak ditemukan!");
}

$id = intval($_POST['id']);

// AMBIL DATA PENGADUAN
$q = mysqli_query($connect, "
    SELECT * FROM pengaduan 
    WHERE id = '$id' AND user_id = '$user_id'
");

$data = mysqli_fetch_assoc($q);

if (!$data) {
    die("Akses ditolak!");
}

// CEK STATUS — hanya boleh edit jika pending
if ($data['status'] !== "pending") {
    echo "<script>alert('Pengaduan tidak bisa diedit karena sudah "
         . ucfirst($data['status']) . "'); 
         window.location='../views/riwayat-pengaduan.php';</script>";
    exit;
}

// AMBIL DATA FORM
$judul = $_POST['judul'] ?? $data['judul'];
$kategori = $_POST['kategori'] ?? $data['kategori'];
$lokasi = $_POST['lokasi'] ?? $data['lokasi'];
$deskripsi = $_POST['deskripsi'] ?? $data['deskripsi'];

// HANDLE FOTO
$foto = $data['foto'];

if (!empty($_FILES['foto']['name'])) {
    $uploadDir = "../assets/uploads/pengaduan/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = time() . "_" . $_FILES['foto']['name'];
    $fileTmp = $_FILES['foto']['tmp_name'];

    if (move_uploaded_file($fileTmp, $uploadDir . $fileName)) {
        $foto = $fileName;
    }
}

// UPDATE DATABASE
$update = mysqli_query($connect, "
    UPDATE pengaduan 
    SET judul='$judul',
        kategori='$kategori',
        lokasi='$lokasi',
        deskripsi='$deskripsi',
        foto='$foto'
    WHERE id='$id' AND user_id='$user_id'
");

if ($update) {
    echo "<script>alert('Pengaduan berhasil diperbarui!'); 
          window.location='../views/riwayat-pengaduan.php';</script>";
} else {
    echo "<script>alert('Gagal memperbarui pengaduan!'); 
          window.location='../views/edit-pengaduan.php?id=$id';</script>";
}
?>
