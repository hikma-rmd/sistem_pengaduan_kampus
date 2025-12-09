<?php
session_start();
include "../config.php";

$email = $_POST['email'];
$password = $_POST['password'];

// Cek user berdasarkan email
$query = mysqli_query($connect, "SELECT * FROM users WHERE email='$email'");
$data  = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Email tidak ditemukan!'); window.location='../index.php';</script>";
    exit;
}

// Cek password
if (!password_verify($password, $data['password'])) {
    echo "<script>alert('Password salah!'); window.location='../index.php';</script>";
    exit;
}

// Cek apakah akun sudah disetujui admin
if ($data['status_akun'] !== 'approved') {
    echo "<script>alert('Akun Anda belum disetujui admin!'); window.location='../index.php';</script>";
    exit;
}

// SET SESSION
$_SESSION['user_id'] = $data['id'];
$_SESSION['nama']    = $data['nama'];
$_SESSION['email']   = $data['email'];
$_SESSION['role']    = $data['role'];

// REMEMBER ME (5 MENIT)
if (isset($_POST['remember'])) {
    setcookie("remember_email", $email, time() + (5 * 60), "/");
} else {
    setcookie("remember_email", "", time() - 3600, "/");
}

// Redirect sesuai role
if ($data['role'] === 'admin') {
    header("Location: ../views/dashboard_admin.php");
} else {
    header("Location: ../views/user-dashboard.php");
}
exit;
?>
