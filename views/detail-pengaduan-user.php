<?php
session_start();
include "../config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$id = intval($_GET['id']);

// Query khusus user
$query = mysqli_query($connect, "
    SELECT p.*, u.nama AS nama_pelapor, u.role AS role_pelapor, u.email AS email_pelapor
    FROM pengaduan p
    JOIN users u ON p.user_id = u.id
    WHERE p.id = $id AND p.user_id = $user_id
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Anda tidak punya akses ke laporan ini.");
}

$foto = $data['foto']
    ? "../assets/uploads/pengaduan/" . $data['foto']
    : "https://via.placeholder.com/500x300?text=Tidak+Ada+Foto";

$tanggalIndo = date("d F Y", strtotime($data['tanggal_lapor']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/layout.css">
</head>

<body class="bg-[#f6f5ee] min-h-screen w-full flex">

<div class="bg-[#1f8a5a] w-full min-h-screen p-6 flex gap-6">

    <!-- SIDEBAR USER -->
    <aside class="w-72 text-white p-6 flex flex-col">
        <div class="sidebar-profile text-center mb-8">
            <img src="../assets/img/profile.jpg" class="w-20 h-20 rounded-full mx-auto mb-3">
            <h3><?= $_SESSION['nama'] ?></h3>
            <p><?= $_SESSION['email'] ?></p>
        </div>

        <nav class="sidebar-menu">
            <a href="user-dashboard.php">Dashboard</a>
            <a href="input-pengaduan.php">Buat Pengaduan</a>
            <a href="riwayat-pengaduan.php" class="active">Riwayat</a>
        </nav>

        <a href="logout.php" class="logout-btn mt-auto">Logout</a>
    </aside>

    <!-- MAIN USER -->
    <main class="bg-white flex-1 rounded-2xl p-10 overflow-auto">
        <h2 class="text-3xl font-bold mb-5">Detail Pengaduan</h2>

        <div class="grid grid-cols-3 gap-10">
            <div class="col-span-2 bg-white p-8 rounded-xl shadow border">
                <h3 class="text-xl font-semibold mb-1">Informasi Pengaduan</h3>
                <p class="text-gray-500 mb-6 text-sm">ID: #<?= $data['id'] ?></p>

                <div class="space-y-5">
                    <div>
                        <p class="text-gray-500 text-sm">Nama Pelapor</p>
                        <p class="text-lg font-semibold"><?= $data['nama_pelapor'] ?></p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-sm">Kategori</p>
                        <p class="text-lg font-semibold"><?= $data['kategori'] ?></p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-sm">Tanggal Lapor</p>
                        <p class="text-lg font-semibold"><?= $tanggalIndo ?></p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-sm">Deskripsi</p>
                        <p><?= nl2br($data['deskripsi']) ?></p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-sm mb-2">Foto Bukti</p>
                        <img src="<?= $foto ?>" 
                            class="rounded-lg shadow border max-w-[280px] h-auto object-cover">
                    </div>
                </div>
            </div>

            <!-- Status User -->
            <div class="bg-white p-8 rounded-xl shadow border">
                <h4 class="text-gray-700 font-semibold mb-3">Status Laporan</h4>

                <?php if ($data['status'] == "pending"): ?>
                    <span class="status status-pending">Pending</span>
                <?php elseif ($data['status'] == "process"): ?>
                    <span class="status status-proses">Diproses</span>
                <?php else: ?>
                    <span class="status status-selesai">Selesai</span>
                <?php endif; ?>

                <hr class="my-6">
                <h4 class="text-gray-700 font-semibold mb-2">Riwayat Progres</h4>

                <ul class="text-gray-600 text-sm space-y-2">
                    <li>📅 <?= $tanggalIndo ?> – Laporan dibuat</li>
                    <li>📌 Status: <b><?= ucfirst($data['status']) ?></b></li>
                </ul>
            </div>
        </div>

    </main>

</div>

</body>
</html>
