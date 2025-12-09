<?php
session_start();

// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$nama  = $_SESSION['nama'];
$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan - Sistem Pengaduan Kampus</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/layout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-[#f6f5ee] min-h-screen w-full flex">

    <!-- WRAPPER HIJAU -->
    <div class="bg-[#1f8a5a] w-full h-screen p-6 flex gap-6">

        <!-- SIDEBAR USER -->
        <aside class="w-72 text-white p-6 flex flex-col">

            <div class="sidebar-profile text-center mb-8">
                <img src="../assets/img/profile.jpg" alt="Profile"
                     class="w-20 h-20 rounded-full mx-auto mb-3 border-2 border-white">
                <h3 class="font-semibold text-lg"><?= $nama ?></h3>
                <p class="text-sm opacity-80"><?= $email ?></p>
            </div>

            <h1 class="sidebar-title">Pengguna</h1>

            <nav class="sidebar-menu">
                <a href="user-dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="input-pengaduan.php" class="active"><i class="fa-solid fa-pen-to-square"></i> Buat Pengaduan</a>
                <a href="riwayat-pengaduan.php"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Pengaduan</a>
            </nav>

            <a href="logout.php" class="logout-btn mt-auto">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>

        </aside>

        <!-- PANEL PUTIH -->
        <main class="bg-white flex-1 rounded-2xl p-10 overflow-auto">

            <h2 class="text-3xl font-bold mb-2">Buat Pengaduan Baru</h2>
            <p class="text-gray-600 mb-8">
                Isi formulir berikut untuk melaporkan pengaduan Anda.
            </p>

            <div class="bg-white border border-gray-200 p-8 rounded-xl shadow max-w-3xl">

                <!-- FORM -->
                <form action="../controllers/proses_pengaduan.php" 
                      method="POST" enctype="multipart/form-data"
                      class="space-y-6">

                    <!-- JENIS -->
                    <div>
                        <label class="form-label">Jenis Pengaduan</label>
                        <select name="jenis_pengaduan" class="form-select" required>
                            <option value="">Pilih Jenis Pengaduan</option>
                            <option value="fasilitas">Pengaduan Fasilitas</option>
                            <option value="kehilangan">Laporan Kehilangan Barang</option>
                        </select>
                    </div>

                    <!-- JUDUL -->
                    <div>
                        <label class="form-label">Judul Pengaduan</label>
                        <input type="text" name="judul" class="form-input"
                               placeholder="Contoh: Saklar lampu rusak di ruang kelas" required>
                    </div>

                    <!-- KATEGORI -->
                    <div>
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <option>Listrik</option>
                            <option>Kebersihan</option>
                            <option>Sarana & Prasarana</option>
                            <option>Keamanan</option>
                            <option>Kehilangan</option>
                            <option>Lainnya</option>
                        </select>
                    </div>

                    <!-- LOKASI -->
                    <div>
                        <label class="form-label">Lokasi Kejadian</label>
                        <input type="text" name="lokasi" class="form-input"
                               placeholder="Contoh: Gedung FTI Lantai 2, Ruang 204" required>
                    </div>

                    <!-- DESKRIPSI -->
                    <div>
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-textarea h-32"
                                  placeholder="Jelaskan masalah secara lengkap…" required></textarea>
                    </div>

                    <!-- FOTO -->
                    <div>
                        <label class="form-label">Foto Bukti (opsional)</label>
                        <input type="file" name="foto" class="text-gray-700">
                    </div>

                    <button class="btn-primary w-full">
                        <i class="fa-solid fa-paper-plane mr-2"></i> Kirim Pengaduan
                    </button>

                </form>

            </div>

        </main>
    </div>

</body>
</html>
