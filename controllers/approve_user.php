<?php
include "../config.php";

$id = $_GET['id'];

mysqli_query($connect, "UPDATE users SET status_akun='approved' WHERE id='$id'");

echo "<script>alert('User berhasil disetujui!'); window.location='../views/user-management.php';</script>";
?>
