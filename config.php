<?php
$connect = mysqli_connect("localhost", "root", "", "pengaduan_kampus");

if (!$connect) {
    die("Database error: " . mysqli_connect_error());
}
?>
