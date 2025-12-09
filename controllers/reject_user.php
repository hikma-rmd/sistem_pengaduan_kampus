<?php
include "../config.php";

$id = $_GET['id'];

// Hapus pengguna
mysqli_query($connect, "DELETE FROM users WHERE id='$id'");

echo "<script>alert('User ditolak dan dihapus!'); window.location='../views/user-management.php';</script>";
?>
