<?php
session_start();
include "../config.php";

// ===== CEK LOGIN & ROLE ADMIN =====
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// ===== CEK ID =====
if (!isset($_GET['id'])) {
    die("ID laporan tidak ditemukan!");
}
$id = intval($_GET['id']);

// ===== QUERY =====
$query = mysqli_query($connect, "
    SELECT p.*, u.nama AS nama_pelapor, u.role AS role_pelapor, u.email AS email_pelapor
    FROM pengaduan p
    JOIN users u ON p.user_id = u.id
    WHERE p.id = $id
");

$data = mysqli_fetch_assoc($query);
if (!$data) {
    die("Data pengaduan tidak ditemukan.");
}

// FOTO
$foto = $data['foto']
    ? "../assets/uploads/pengaduan/" . $data['foto']
    : "https://via.placeholder.com/500x300?text=Tidak+Ada+Foto";

$tanggalIndo = !empty($data['tanggal_lapor']) ? date("d F Y", strtotime($data['tanggal_lapor'])) : "-";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengaduan - Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/layout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .btn-status-process,
        .btn-status-done,
        .btn-delete {
            display: block;
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }
        .btn-status-process { background: #fef3c7; color: #b45309; }
        .btn-status-done { background: #d1fae5; color: #065f46; }
        .btn-delete { background: #fee2e2; color: #b91c1c; text-align:center; }
        .btn-disabled { opacity: .5; cursor:not-allowed; pointer-events:none; }

        .status { padding: 6px 12px; border-radius:8px; font-weight:600; }
        .status-pending { background:#fff7ed; color:#92400e; }
        .status-proses { background:#f0f9ff; color:#0369a1; }
        .status-selesai { background:#ecfdf5; color:#065f46; }
    </style>
</head>

<body class="bg-[#f6f5ee] min-h-screen w-full flex">

<div class="bg-[#1f8a5a] w-full min-h-screen p-6 flex gap-6">

    <!-- SIDEBAR -->
    <aside class="w-72 text-white p-6 flex flex-col">

        <div class="sidebar-profile text-center mb-8">
            <img src="../assets/img/profile.jpg" class="w-20 h-20 rounded-full mx-auto mb-3 border-2 border-white">
            <h3 class="font-semibold text-lg"><?= $_SESSION['nama'] ?></h3>
            <p class="text-sm opacity-70"><?= $_SESSION['email'] ?></p>
        </div>

        <h1 class="sidebar-title">Admin Panel</h1>

        <nav class="sidebar-menu">
            <a href="dashboard_admin.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
            <a href="user-management.php"><i class="fa-solid fa-user-check"></i> User Approval</a>
            <a href="daftar-pengaduan.php" class="active"><i class="fa-solid fa-list"></i> Daftar Pengaduan</a>
        </nav>

        <a href="logout.php" class="logout-btn mt-auto">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="bg-white flex-1 rounded-2xl p-10 overflow-auto">

        <h2 class="text-3xl font-bold mb-2">Detail Pengaduan</h2>
        <p class="text-gray-600 mb-8">Informasi lengkap mengenai laporan pengaduan.</p>

        <div class="grid grid-cols-3 gap-10">

            <!-- KIRI -->
            <div class="col-span-2 bg-white p-8 rounded-xl shadow border">
                <h3 class="text-xl font-semibold mb-1">Informasi Pengaduan</h3>
                <p class="text-gray-500 text-sm mb-6">ID Laporan: <b>#<?= $data['id'] ?></b></p>

                <div class="space-y-4">

                    <div>
                        <p class="text-gray-500 text-sm">Nama Pelapor</p>
                        <p class="font-semibold text-lg"><?= $data['nama_pelapor'] ?> (<?= $data['role_pelapor'] ?>)</p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-sm">Kategori</p>
                        <p class="font-semibold"><?= $data['kategori'] ?></p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-sm">Tanggal</p>
                        <p class="font-semibold"><?= $tanggalIndo ?></p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-sm">Lokasi</p>
                        <p class="font-semibold"><?= $data['lokasi'] ?></p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-sm">Deskripsi</p>
                        <p><?= nl2br($data['deskripsi']) ?></p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-sm mb-2">Foto Bukti</p>
                        <img src="<?= $foto ?>" class="max-w-[280px] rounded-lg shadow border">
                    </div>

                </div>
            </div>

            <!-- KANAN -->
            <div class="bg-white p-8 rounded-xl shadow border">

                <h3 class="text-xl font-semibold mb-4">Status Laporan</h3>

                <?php 
                if ($data['status'] == 'pending') {
                    echo '<span class="status status-pending">Belum Diproses</span>';
                }
                elseif ($data['status'] == 'process') {
                    echo '<span class="status status-proses">Sedang Diproses</span>';
                }
                elseif ($data['status'] == 'done') {
                    echo '<span class="status status-selesai">Selesai</span>';
                }
                ?>

                <hr class="my-5">

                <h4 class="font-semibold mb-3">Tindakan Admin</h4>

                <form action="../controllers/update_status.php" method="POST" class="space-y-3">

                    <input type="hidden" name="id" value="<?= $data['id'] ?>">

                    <button type="submit" name="status" value="process"
                        class="btn-status-process <?= $data['status']=="process" ? 'btn-disabled':'' ?>">
                        ⏳ Tandai Sedang Diproses
                    </button>

                    <button type="submit" name="status" value="done"
                        class="btn-status-done <?= $data['status']=="done" ? 'btn-disabled':'' ?>">
                        ✔ Tandai Selesai
                    </button>

                </form>

                <a onclick="return confirm('Hapus laporan ini?')"
                   href="../controllers/hapus_pengaduan.php?id=<?= $data['id'] ?>"
                   class="btn-delete mt-3">🗑 Hapus Laporan</a>

                <hr class="my-6">

                <h4 class="font-semibold mb-3">Riwayat Progres</h4>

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
