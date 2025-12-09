<?php
session_start();
include "../config.php";

// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");

    exit;
}

$user_id = $_SESSION['user_id'];
$nama    = $_SESSION['nama'];
$email   = $_SESSION['email'];

// HITUNG TOTAL PENGADUAN
$total      = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS jml FROM pengaduan WHERE user_id = $user_id"))['jml'];
$proses     = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS jml FROM pengaduan WHERE user_id = $user_id AND status='process'"))['jml'];
$selesai    = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS jml FROM pengaduan WHERE user_id = $user_id AND status='done'"))['jml'];

// 5 Pengaduan Terakhir
$riwayat = mysqli_query($connect, "
    SELECT * FROM pengaduan 
    WHERE user_id = $user_id 
    ORDER BY id DESC 
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Sistem Pengaduan Kampus</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/layout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-[#f6f5ee] min-h-screen w-full flex">

    <div class="bg-[#1f8a5a] w-full min-h-screen m-0 p-6 flex gap-6">

        <!-- SIDEBAR -->
        <aside class="w-72 text-white p-6 flex flex-col">

            <div class="sidebar-profile">
                <img src="../assets/img/profile.jpg" alt="User">
                <h3><?= $nama ?></h3>
                <p><?= $email ?></p>
            </div>

            <nav class="sidebar-menu">
                <a href="user_dashboard.php" class="active"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="input-pengaduan.php"><i class="fa-solid fa-plus-circle"></i> Buat Pengaduan</a>
                <a href="riwayat-pengaduan.php"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Pengaduan</a>
            </nav>

            <a href="logout.php" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="bg-white flex-1 rounded-2xl p-8 overflow-auto">

            <h2 class="text-3xl font-bold mb-1 text-gray-800">
                Selamat Datang, <?= $nama ?> 👋
            </h2>
            <p class="text-gray-600 mb-8">
                Berikut ringkasan pengaduan Anda.
            </p>

            <!-- STAT CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="card"><?= $total ?><br><span>Total Pengaduan</span></div>
                <div class="card"><?= $proses ?><br><span>Sedang Diproses</span></div>
                <div class="card"><?= $selesai ?><br><span>Selesai</span></div>
            </div>

            <div class="mt-10 bg-[#1f8a5a] text-white p-6 rounded-xl shadow flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-semibold">Ingin melapor masalah di kampus?</h3>
                    <p class="text-white/80">Klik tombol di samping untuk membuat pengaduan baru.</p>
                </div>

                <a href="input-pengaduan.php">
                    <button class="bg-white text-green-700 font-semibold px-5 py-3 rounded-lg hover:bg-gray-200">
                        Buat Pengaduan
                    </button>
                </a>
            </div>

            <!-- LAST REPORT TABLE -->
            <div class="table-wrapper mt-10">
                <h3 class="text-2xl font-bold mb-6 text-gray-800">Pengaduan Terakhir Anda</h3>

                <table>
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($riwayat)) { ?>
                            <tr>
                                <td><?= $row['judul'] ?></td>
                                <td><?= $row['kategori'] ?></td>
                                <td><?= date("d M Y", strtotime($row['tanggal_lapor'])) ?></td>
                                <td>
                                    <?php if ($row['status'] == "pending") { ?>
                                        <span class="status status-pending">Pending</span>
                                    <?php } elseif ($row['status'] == "process") { ?>
                                        <span class="status status-proses">Diproses</span>
                                    <?php } else { ?>
                                        <span class="status status-selesai">Selesai</span>
                                    <?php } ?>
                                </td>

                                <td class="text-center">
                                    <a href="detail-pengaduan.php?id=<?= $row['id'] ?>" class="btn-detail">
                                        <i class="fa-solid fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

            </div>
        </main>

    </div>

</body>
</html>
