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

// Ambil data admin
$nama  = $_SESSION['nama'];
$email = $_SESSION['email'];

// Ambil semua pengaduan dari database
$pengaduan = mysqli_query($connect, "
    SELECT p.*, 
           u.nama AS nama_pelapor, 
           u.role AS role_pelapor
    FROM pengaduan p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengaduan - Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/layout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-[#f6f5ee] min-h-screen w-full flex">

    <!-- FRAME HIJAU -->
    <div class="bg-[#1f8a5a] w-full min-h-screen p-6 flex gap-6">

        <!-- SIDEBAR -->
        <aside class="w-72 text-white p-6 flex flex-col">

            <div class="sidebar-profile">
                <img src="../assets/img/profile.jpg" alt="profile">
                <h3><?= $nama ?></h3>
                <p><?= $email ?></p>
            </div>

            <h1 class="sidebar-title">Admin Panel</h1>

            <nav class="sidebar-menu">
                <a href="dashboard_admin.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                <a href="user-management.php"><i class="fa-solid fa-user-check"></i> User Approval</a>
                <a href="daftar-pengaduan.php" class="active">
                    <i class="fa-solid fa-list-ul"></i> Daftar Pengaduan
                </a>
                <a href="#"><i class="fa-solid fa-gear"></i> Pengaturan</a>
                <a href="#"><i class="fa-solid fa-headset"></i> Bantuan</a>
            </nav>

            <a href="logout.php" class="logout-btn mt-auto">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </aside>

        <!-- PANEL PUTIH -->
        <main class="bg-white flex-1 rounded-2xl p-8 overflow-auto">

            <h2 class="text-3xl font-bold mb-2">Daftar Pengaduan</h2>
            <p class="text-gray-600 mb-6">Kelola seluruh laporan fasilitas & kehilangan dari pengguna.</p>

            <!-- FILTER STATUS -->
            <div class="flex items-center gap-4 mb-6">
                <label class="font-medium text-gray-700">Filter Status:</label>

                <select id="filterStatus" class="p-2 border rounded-lg bg-white">
                    <option value="all">Semua</option>
                    <option value="pending">Pending</option>
                    <option value="process">Diproses</option>
                    <option value="done">Selesai</option>
                </select>
            </div>

            <!-- TABLE -->
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Jenis</th>
                            <th>Judul</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($row = mysqli_fetch_assoc($pengaduan)) { ?>

                            <tr class="status-row" data-status="<?= $row['status'] ?>">

                                <td>#<?= $row['id'] ?></td>

                                <td><?= ucfirst($row['jenis']) ?></td>

                                <td><?= htmlspecialchars($row['judul']) ?></td>

                                <td><?= $row['nama_pelapor'] ?> (<?= $row['role_pelapor'] ?>)</td>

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

    <!-- FILTER SCRIPT -->
    <script>
        const filter = document.getElementById("filterStatus");
        const rows = document.querySelectorAll(".status-row");

        filter.addEventListener("change", () => {
            const value = filter.value;

            rows.forEach(row => {
                row.style.display =
                    value === "all" || row.dataset.status === value
                        ? ""
                        : "none";
            });
        });
    </script>

</body>
</html>
