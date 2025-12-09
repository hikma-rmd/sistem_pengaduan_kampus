<?php
session_start();
include "../config.php";

// --- CEK JIKA FORM KOSONG ---
if (!isset($_POST['nama']) || !isset($_POST['email']) || !isset($_POST['nimnip']) || !isset($_POST['password'])) {
    die("Akses tidak valid!");
}

// --- AMBIL DATA ---
$nama     = mysqli_real_escape_string($connect, $_POST['nama']);
$email    = mysqli_real_escape_string($connect, $_POST['email']);
$nimnip   = mysqli_real_escape_string($connect, $_POST['nimnip']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// --- CEK EMAIL SUDAH DIPAKAI? ---
$cekEmail = mysqli_query($connect, "SELECT * FROM users WHERE email='$email'");
if (mysqli_num_rows($cekEmail) > 0) {
    echo "<script>alert('Email sudah terdaftar!'); window.location='../views/register.php';</script>";
    exit;
}

// --- CEK NIM/NIP SUDAH DIPAKAI? ---
$cekNimnip = mysqli_query($connect, "SELECT * FROM users WHERE nimnip='$nimnip'");
if (mysqli_num_rows($cekNimnip) > 0) {
    echo "<script>alert('NIM/NIP sudah digunakan!'); window.location='../views/register.php';</script>";
    exit;
}

// --- Semua user baru = user pending ---
$role = "user";
$status_akun = "pending";

// --- SIMPAN KE DATABASE ---
$query = mysqli_query($connect,
    "INSERT INTO users (nama, email, password, nimnip, role, status_akun)
     VALUES ('$nama', '$email', '$password', '$nimnip', '$role', '$status_akun')"
);

// --- HASIL ---
if ($query) {
    echo "<script>alert('Registrasi berhasil! Menunggu persetujuan admin.');
    window.location='../index.php';</script>";
} else {
    echo "<script>alert('Registrasi gagal!'); 
    window.location='../views/register.php';</script>";
}
?>
