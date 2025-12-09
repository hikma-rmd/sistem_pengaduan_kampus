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

// AMBIL RIWAYAT PENGADUAN USER
$query = mysqli_query($connect, "
    SELECT * FROM pengaduan 
    WHERE user_id = '$user_id'
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pengaduan - Pengguna</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/layout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-[#f6f5ee] min-h-screen w-full flex">

    <div class="bg-[#1f8a5a] w-full min-h-screen p-6 flex gap-6">

        <!-- SIDEBAR -->
        <aside class="w-72 text-white p-6 flex flex-col">

            <div class="sidebar-profile mb-8">
                <img src="../assets/img/profile.jpg" alt="profile">
                <h3><?= $nama ?></h3>
                <p><?= $email ?></p>
            </div>

            <h1 class="sidebar-title">Pengguna</h1>

            <nav class="sidebar-menu">
                <a href="user-dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="input-pengaduan.php"><i class="fa-solid fa-plus-circle"></i> Buat Pengaduan</a>
                <a href="riwayat-pengaduan.php" class="active">
                    <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Pengaduan
                </a>
            </nav>

            <a href="logout.php" class="logout-btn mt-auto">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>

        </aside>

        <!-- MAIN PANEL -->
        <main class="bg-white flex-1 rounded-2xl p-10 overflow-auto">

            <h2 class="text-3xl font-bold mb-2">Riwayat Pengaduan Anda</h2>
            <p class="text-gray-600 mb-6">Semua laporan yang pernah Anda buat tampil di sini.</p>

            <!-- FILTER -->
            <div class="flex items-center gap-4 mb-6">
                <label class="font-medium text-gray-700">Filter Status:</label>
                <select id="filterStatus" class="p-2 border rounded-lg bg-white">
                    <option value="all">Semua</option>
                    <option value="pending">Belum Diproses</option>
                    <option value="process">Sedang Diproses</option>
                    <option value="done">Selesai</option>
                </select>
            </div>

            <!-- TABEL RIWAYAT -->
            <div class="table-wrapper">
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
                        <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                        <tr class="status-row" data-status="<?= $row['status'] ?>">

                            <td><?= $row['judul'] ?></td>
                            <td><?= $row['kategori'] ?></td>
                            <td><?= date("d M Y", strtotime($row['tanggal_lapor'])) ?></td>

                            <td>
                                <?php if ($row['status'] == "pending") { ?>
                                    <span class="status status-pending">Belum Diproses</span>
                                <?php } elseif ($row['status'] == "process") { ?>
                                    <span class="status status-proses">Sedang Diproses</span>
                                <?php } else { ?>
                                    <span class="status status-selesai">Selesai</span>
                                <?php } ?>
                            </td>

                            <td class="text-center">
                                <div class="flex items-center justify-center gap-4">

                                    <!-- DETAIL -->
                                    <a href="detail-pengaduan-user.php?id=<?= $row['id'] ?>" 
                                       class="text-blue-600 text-xl hover:text-blue-800">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    <!-- EDIT jika pending -->
                                    <?php if ($row['status'] == "pending"): ?>
                                    <a href="edit-pengaduan.php?id=<?= $row['id'] ?>"
                                       class="text-yellow-500 text-xl hover:text-yellow-700">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <?php endif; ?>

                                    <!-- HAPUS modal jika pending -->
                                    <?php if ($row['status'] == "pending"): ?>
                                    <button onclick="openDeleteModal('<?= $row['id'] ?>')" 
                                            class="text-red-600 text-xl hover:text-red-800">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                    <?php endif; ?>

                                </div>
                            </td>

                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>

    <!-- MODAL DELETE -->
    <div id="deleteModal"
         class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">

        <div class="bg-white p-6 rounded-xl shadow-lg w-96 text-center">

            <h2 class="text-xl font-bold mb-4 text-red-600">Konfirmasi Hapus</h2>

            <p class="mb-6 text-gray-700">Apakah Anda yakin ingin menghapus pengaduan ini?</p>

            <div class="flex justify-center gap-4">
                <button onclick="closeDeleteModal()"
                        class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">
                    Batal
                </button>

                <a id="btnConfirmDelete"
                   href="#"
                   class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Hapus
                </a>
            </div>

        </div>

    </div>

    <!-- SCRIPT MODAL -->
    <script>
        function openDeleteModal(id) {
            document.getElementById("btnConfirmDelete").href =
                "../controllers/hapus_pengaduan_user.php?id=" + id;

            document.getElementById("deleteModal").classList.remove("hidden");
        }

        function closeDeleteModal() {
            document.getElementById("deleteModal").classList.add("hidden");
        }
    </script>

    <!-- FILTER SCRIPT -->
    <script>
        const filter = document.getElementById("filterStatus");
        const rows = document.querySelectorAll(".status-row");

        filter.addEventListener("change", () => {
            rows.forEach(row => {
                row.style.display =
                    filter.value === "all" || row.dataset.status === filter.value
                        ? ""
                        : "none";
            });
        });
    </script>

</body>
</html>
