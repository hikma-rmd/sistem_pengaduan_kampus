<?php
session_start();
include "../config.php";

// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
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

// Ambil user pending dari DB
$users = mysqli_query($connect, "SELECT * FROM users WHERE status_akun='pending'");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Approval - Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/layout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-[#f6f5ee] min-h-screen w-full flex">

    <!-- WRAPPER -->
    <div class="bg-[#1f8a5a] w-full min-h-screen p-6 flex gap-6">

        <!-- SIDEBAR -->
        <aside class="w-72 text-white p-6 flex flex-col">

            <div class="sidebar-profile mb-8">
                <img src="../assets/img/profile.jpg" alt="profile">
                <h3><?= $nama ?></h3>
                <p><?= $email ?></p>
            </div>

            <h1 class="sidebar-title">Admin Panel</h1>

            <nav class="sidebar-menu">
                <a href="dashboard_admin.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                <a href="user-management.php" class="active"><i class="fa-solid fa-user-check"></i> User Approval</a>
                <a href="daftar-pengaduan.php"><i class="fa-solid fa-list-ul"></i> Daftar Pengaduan</a>
                <a href="#"><i class="fa-solid fa-gear"></i> Pengaturan</a>
                <a href="#"><i class="fa-solid fa-headset"></i> Bantuan</a>
            </nav>

            <a href="logout.php" class="logout-btn mt-auto">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </aside>

        <!-- CONTENT -->
        <main class="bg-white flex-1 rounded-2xl p-10 overflow-auto">

            <h2 class="text-3xl font-bold mb-2">User Approval</h2>
            <p class="text-gray-600 mb-8">Daftar pengguna baru yang menunggu verifikasi admin.</p>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Role</th>
                            <th>Email</th>
                            <th>ID</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($users)) { ?>
                        <tr>
                            <td><?= $row['nama'] ?></td>
                            <td><?= $row['role'] ?></td>
                            <td><?= $row['email'] ?></td>
                            <td><?= $row['nimnip'] ?></td>

                            <td class="text-center">
                                <!-- APPROVE BUTTON -->
                                <a href="../controllers/approve_user.php?id=<?= $row['id'] ?>"
                                class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition">
                                    <i class="fa-solid fa-check mr-1"></i> Approve
                                </a>

                                <!-- REJECT BUTTON -->
                                <a href="../controllers/reject_user.php?id=<?= $row['id'] ?>"
                                class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition ml-2">
                                    <i class="fa-solid fa-xmark mr-1"></i> Reject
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
