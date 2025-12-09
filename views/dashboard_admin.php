<?php
session_start();
include "../config.php";

// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

// CEK ROLE ADMIN
if ($_SESSION['role'] !== 'admin') {
    header("Location: user-dashboard.php");
    exit;
}

// Ambil data user
$nama  = $_SESSION['nama'];
$email = $_SESSION['email'];

/* =======================
   QUERY STATISTIK
======================= */

// Total pengaduan
$totalPengaduan = mysqli_fetch_assoc(mysqli_query($connect,
    "SELECT COUNT(*) AS total FROM pengaduan"
))['total'];

// Diproses
$diproses = mysqli_fetch_assoc(mysqli_query($connect,
    "SELECT COUNT(*) AS total FROM pengaduan WHERE status='process'"
))['total'];

// Selesai
$selesai = mysqli_fetch_assoc(mysqli_query($connect,
    "SELECT COUNT(*) AS total FROM pengaduan WHERE status='done'"
))['total'];

// User pending approval
$userPending = mysqli_fetch_assoc(mysqli_query($connect,
    "SELECT COUNT(*) AS total FROM users WHERE status_akun='pending'"
))['total'];

/* =======================
   GRAFIK BULANAN
======================= */
$bulanData = mysqli_query($connect,
    "SELECT MONTH(tanggal_lapor) AS bulan, COUNT(*) AS total
     FROM pengaduan
     GROUP BY MONTH(tanggal_lapor)"
);

$bulan = [];
$totalPerBulan = [];

while ($row = mysqli_fetch_assoc($bulanData)) {
    $bulan[] = $row['bulan'];
    $totalPerBulan[] = $row['total'];
}

/* =======================
   PIE STATUS
======================= */
$pending = mysqli_fetch_assoc(mysqli_query($connect,
    "SELECT COUNT(*) AS total FROM pengaduan WHERE status='pending'"
))['total'];

$process = mysqli_fetch_assoc(mysqli_query($connect,
    "SELECT COUNT(*) AS total FROM pengaduan WHERE status='process'"
))['total'];

$done = mysqli_fetch_assoc(mysqli_query($connect,
    "SELECT COUNT(*) AS total FROM pengaduan WHERE status='done'"
))['total'];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <!-- BOOTSTRAP (Partial use only) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- TAILWIND -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- CUSTOM CSS -->
    <link rel="stylesheet" href="../assets/css/layout.css">

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CHART JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-[#f6f5ee] h-screen w-screen flex">

<!-- ================================
     WRAPPER UTAMA
================================ -->
<div class="bg-[#1f8a5a] h-full w-full flex gap-6 p-6">

    <!-- ================================
         SIDEBAR ADMIN
    ================================ -->
    <aside class="w-72 text-white px-8 pt-12 pb-6 flex flex-col rounded-xl">
        <div class="sidebar-profile mb-8">
            <img src="../assets/img/profile.jpg" alt="profile">
            <h3><?= $nama ?></h3>
            <p><?= $email ?></p>
        </div>

        <h1 class="sidebar-title">Admin Panel</h1>

        <nav class="sidebar-menu">
            <a href="dashboard_admin.php" class="active">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>

            <a href="user-management.php">
                <i class="fa-solid fa-user-check"></i> User Approval
            </a>

            <a href="daftar-pengaduan.php">
                <i class="fa-solid fa-list-ul"></i> Daftar Pengaduan
            </a>

            <a href="#"><i class="fa-solid fa-gear"></i> Pengaturan</a>
            <a href="#"><i class="fa-solid fa-headset"></i> Bantuan</a>
        </nav>

        <a href="logout.php" class="logout-btn mt-auto">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>

    </aside>

    <!-- ================================
         MAIN CONTENT
    ================================ -->
    <main class="bg-white flex-1 rounded-2xl p-8 overflow-auto h-full">

        <h2 class="text-3xl font-bold mb-2">Dashboard Admin</h2>
        <p class="text-gray-600 mb-8">Ringkasan aktivitas pengaduan kampus.</p>

        <!-- ================================
             STATISTIK CARDS
        ================================ -->
        <div class="grid grid-cols-4 gap-6">

            <div class="card">
                <?= $totalPengaduan ?><br>
                <span>Total Pengaduan</span>
            </div>

            <div class="card bg-blue-600 text-white">
                <?= $diproses ?><br>
                <span>Diproses</span>
            </div>

            <div class="card bg-green-700 text-white">
                <?= $selesai ?><br>
                <span>Selesai</span>
            </div>

            <div class="card bg-yellow-400 text-black">
                <?= $userPending ?><br>
                <span>User Pending</span>
            </div>

        </div>

        <!-- ================================
             CHARTS
        ================================ -->
        <div class="grid grid-cols-2 gap-6 mt-8">

            <div class="chart-box">
                <canvas id="chartBulanan"></canvas>
            </div>

            <div class="chart-box">
                <canvas id="chartStatus"></canvas>
            </div>

        </div>

    </main>
</div>

<!-- ================================
     SCRIPT CHART
================================ -->
<script>
// BAR CHART
new Chart(document.getElementById('chartBulanan'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($bulan) ?>,
        datasets: [{
            label: 'Jumlah Pengaduan',
            data: <?= json_encode($totalPerBulan) ?>,
            backgroundColor: '#1f8a5a'
        }]
    },
    options: { scales: { y: { beginAtZero: true } } }
});

// PIE CHART
new Chart(document.getElementById('chartStatus'), {
    type: 'pie',
    data: {
        labels: ['Pending', 'Diproses', 'Selesai'],
        datasets: [{
            data: [<?= $pending ?>, <?= $process ?>, <?= $done ?>],
            backgroundColor: ['#fbbf24', '#3b82f6', '#22c55e']
        }]
    }
});
</script>

</body>
</html>
