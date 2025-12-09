<?php
session_start();
include "../config.php";

// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$id = intval($_GET['id']);

// CEK PENGADUAN MILIK USER
$q = mysqli_query($connect, "
    SELECT * FROM pengaduan 
    WHERE id = $id AND user_id = $user_id
");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    die("Akses ditolak!");
}

// CEK STATUS: hanya boleh edit jika masih pending
$boleh_edit = ($data['status'] == "pending");

// Path foto
$foto = $data['foto']
    ? "../assets/uploads/pengaduan/" . $data['foto']
    : "https://via.placeholder.com/400x250?text=Tidak+Ada+Foto";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengaduan</title>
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

    <!-- PANEL PUTIH -->
    <main class="bg-white flex-1 rounded-2xl p-10 overflow-auto">

        <h2 class="text-3xl font-bold mb-2">Edit Pengaduan</h2>
        <p class="text-gray-600 mb-8">Perbarui informasi pengaduan Anda.</p>

        <?php if (!$boleh_edit): ?>
            <div class="bg-red-100 border border-red-300 text-red-700 p-4 rounded-lg mb-6">
                Pengaduan tidak dapat diedit karena sudah <b><?= ucfirst($data['status']) ?></b>.
            </div>
        <?php endif; ?>

        <div class="bg-white border border-gray-200 p-8 rounded-xl shadow max-w-3xl">

            <form action="../controllers/update_pengaduan_user.php"
                  method="POST" enctype="multipart/form-data"
                  class="space-y-6">

                <input type="hidden" name="id" value="<?= $data['id'] ?>">

                <!-- JUDUL -->
                <div>
                    <label class="form-label">Judul Pengaduan</label>
                    <input type="text" name="judul" class="form-input"
                           value="<?= $data['judul'] ?>" <?= !$boleh_edit ? 'disabled' : '' ?>>
                </div>

                <!-- KATEGORI -->
                <div>
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" <?= !$boleh_edit ? 'disabled' : '' ?>>
                        <option <?= $data['kategori']=="Listrik"?"selected":"" ?>>Listrik</option>
                        <option <?= $data['kategori']=="Kebersihan"?"selected":"" ?>>Kebersihan</option>
                        <option <?= $data['kategori']=="Sarana & Prasarana"?"selected":"" ?>>Sarana & Prasarana</option>
                        <option <?= $data['kategori']=="Keamanan"?"selected":"" ?>>Keamanan</option>
                        <option <?= $data['kategori']=="Kehilangan"?"selected":"" ?>>Kehilangan</option>
                        <option <?= $data['kategori']=="Lainnya"?"selected":"" ?>>Lainnya</option>
                    </select>
                </div>

                <!-- LOKASI -->
                <div>
                    <label class="form-label">Lokasi Kejadian</label>
                    <input type="text" name="lokasi" class="form-input"
                           value="<?= $data['lokasi'] ?>" <?= !$boleh_edit ? 'disabled' : '' ?>>
                </div>

                <!-- DESKRIPSI -->
                <div>
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-textarea h-32"
                        <?= !$boleh_edit ? 'disabled' : '' ?>><?= $data['deskripsi'] ?></textarea>
                </div>

                <!-- FOTO -->
                <div>
                    <label class="form-label">Foto Bukti Lama</label><br>
                    <img src="<?= $foto ?>" class="rounded-lg shadow max-w-[250px] mb-4">

                    <?php if ($boleh_edit): ?>
                        <label class="form-label">Ganti Foto (opsional)</label>
                        <input type="file" name="foto" class="text-gray-700">
                    <?php endif; ?>
                </div>

                <!-- TOMBOL SIMPAN -->
                <?php if ($boleh_edit): ?>
                    <button class="btn-primary w-full">
                        <i class="fa-solid fa-save mr-2"></i> Simpan Perubahan
                    </button>
                <?php else: ?>
                    <button class="btn-primary w-full opacity-50 cursor-not-allowed" disabled>
                        Tidak Bisa Diedit
                    </button>
                <?php endif; ?>
            </form>

        </div>

    </main>
</div>

</body>
</html>
