<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pengaduan Kampus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-white d-flex min-vh-100">
    <!-- PANEL KIRI -->
    <div class="d-none d-md-block position-relative flex-grow-1">
        <img src="assets/img/latar.jpg" class="left-image">
        <div class="bg-overlay"></div>
    </div>

    <!-- PANEL KANAN -->
    <div class="right-panel d-flex justify-content-center align-items-center bg-white min-vh-100">
        <div class="login-card">

            <p class="subtitle">Sistem Pengaduan Kampus</p>
            <h2 class="login-title">LOGIN</h2>

            <img src="assets/img/logo.jpeg" class="login-logo">
            <div class="divider"></div>

            <!-- FORM LOGIN -->
            <form action="controllers/proses_login.php" method="POST">

                <input type="text" name="email" class="input-dark"
                    placeholder="Email / NIM" required>

                <input type="password" name="password" class="input-dark"
                    placeholder="Password" required>

                <div class="options-row">
                    <label class="remember-box">
                        <input type="checkbox" name="remember">
                        <span>Remember Me</span>
                    </label>
                    <a class="forgot-link cursor-pointer">Forgot Password?</a>
                </div>

                <button type="submit" class="btn-pill text-center w-100">
                    LOGIN
                </button>
            </form>

            <p class="signup-text">
                Belum punya akun?
                <a href="views/register.php" class="signup-link cursor-pointer">DAFTAR</a>
            </p>

            <p class="policy-text">Hanya mahasiswa, dosen, dan pegawai yang bisa memiliki akun.</p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
