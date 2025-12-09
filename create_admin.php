<?php
include "config.php";

// === DATA ADMIN DEFAULT ===
$nama = "Admin Kampus";
$email = "admin@kampus.ac.id";
$nimnip = "ADMIN01";
$password_plain = "admin123";  // password default
$password = password_hash($password_plain, PASSWORD_DEFAULT);

// === CEK APAKAH ADMIN SUDAH ADA ===
$cek = mysqli_query($connect, "SELECT * FROM users WHERE role='admin'");

if (mysqli_num_rows($cek) > 0) {
    echo "<h3>Admin sudah ada! Tidak perlu membuat lagi.</h3>";
    exit;
}

// === INSERT ADMIN BARU ===
$sql = "INSERT INTO users (nama, email, password, nimnip, role, status_akun)
        VALUES ('$nama', '$email', '$password', '$nimnip', 'admin', 'approved')";

if (mysqli_query($connect, $sql)) {
    echo "<h2>Admin berhasil dibuat!</h2>";
    echo "<p>Email: <b>$email</b></p>";
    echo "<p>Password: <b>$password_plain</b></p>";
    echo "<p>Silakan login di halaman login.</p>";
} else {
    echo "Gagal membuat admin: " . mysqli_error($connect);
}
?>
