<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Pengaduan Kampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-white d-flex min-vh-100">
    <!-- PANEL KIRI -->
    <div class="d-none d-md-block position-relative flex-grow-1">
        <img src="../assets/img/latar.jpg" class="left-image">
        <div class="bg-overlay"></div>
    </div>

    <!-- PANEL KANAN -->
    <div class="right-panel d-flex justify-content-center align-items-center bg-white min-vh-100 overflow-auto">

        <div class="login-card">

            <p class="subtitle">Sistem Pengaduan Kampus</p>
            <h2 class="login-title">REGISTER</h2>

            <img src="../assets/img/logo.jpeg" class="login-logo">
            <div class="divider"></div>

            <!-- FORM REGISTER -->
            <form action="../controllers/proses_register.php" method="POST">

                <!-- Input Nama -->
                <input 
                    type="text" 
                    name="nama" 
                    class="input-dark" 
                    placeholder="Nama Lengkap" 
                    required
                >

                <!-- Pilihan Role -->
                <select name="role" class="input-dark" required>
                    <option value="">Role Anda (Mahasiswa / Dosen / Pegawai)</option>
                    <option value="Mahasiswa">Mahasiswa</option>
                    <option value="Dosen">Dosen</option>
                    <option value="Pegawai">Pegawai</option>
                </select>

                <!-- NIM/NIP/ID -->
                <input 
                    type="text" 
                    name="nimnip" 
                    class="input-dark"
                    placeholder="NIM / NIP / ID Pegawai" 
                    required
                >

                <!-- Email -->
                <input 
                    type="email" 
                    name="email" 
                    class="input-dark" 
                    placeholder="Email Kampus" 
                    required
                >

                <!-- Password -->
                <input 
                    type="password" 
                    name="password" 
                    class="input-dark" 
                    placeholder="Password" 
                    required
                >

                <!-- Tombol Register -->
                <button type="submit" class="btn-pill w-100">
                    AJUKAN AKUN
                </button>

            </form>

            <!-- Link Login -->
            <p class="signup-text">
                Sudah punya akun?
                <a href="../index.php" class="signup-link cursor-pointer">LOGIN</a>
            </p>

            <p class="policy-text">
                Akun Anda akan diperiksa oleh admin sebelum diaktifkan.
            </p>

        </div>

    </div>

</body>
</html>
