<?php
session_start();
include "../koneksi.php"; // koneksi mysqli $conn

$pesan_error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "" || $password == "") {
        $pesan_error = "Username dan kata sandi wajib diisi.";
    } else {

        // Query paling simpel
        $sql = "SELECT * FROM admin WHERE username='$username'";
        $result = mysqli_query($conn, $sql);

        if ($result) {

            // Cek apakah ada datanya
            if (mysqli_num_rows($result) > 0) {

                $data = mysqli_fetch_assoc($result);

                // Validasi password sederhana
                if ($password == $data['password']) {

                    $_SESSION['id_admin']   = $data['id_admin'];
                    $_SESSION['nama_admin'] = $data['nama_adm'];

                    header("Location: dashboard.php");
                    exit;

                } else {
                    $pesan_error = "Username atau kata sandi salah.";
                }

            } else {
                $pesan_error = "Username tidak ditemukan.";
            }

        } else {
            $pesan_error = "Terjadi kesalahan query.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Admin - SuaraKita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: #eef3ff;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }

    .login-card {
        max-width: 1000px;
        width: 100%;
        border-radius: 16px;
        overflow: hidden;
        border: none;
        box-shadow: 0 20px 45px rgba(0,0,0,0.15);
        background-color: #ffffff;
    }
    
    .login-left {
        
    }

    /* gambar welcome admin */
    .login-hero-img {
        max-width: none;      /* biar bisa lebih besar dari kolom */
        width: 150%;          /* perbesar gambar */
        height: auto;
        object-fit: contain;
        transform: translateY(20px) translateX(120px); /* sedikit turun */
    }

    /* KANAN: FORM LOGIN */
    .login-right {
        background: #ffffff;
        padding: 48px 50px;
        border-left: 1px solid #e8e8e8;
    }

    .login-right h3 {
        font-weight: 700;
        font-size: 2rem;
    }

    .form-control {
        border-radius: 50px;
        padding: 12px 20px;
        font-size: 1rem;
    }

    .btn-primary {
        border-radius: 999px;
        padding: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        background: #0d6efd;
        border: none;
    }

    .btn-primary:hover {
        background: #0b5ed7;
    }

    @media (max-width: 768px) {
        .login-left {
            display: none;
        }
        .login-right {
            border-left: none;
            padding: 32px;
        }
    }
</style>
</head>
<body>

<div class="card login-card">
  <div class="row g-0">

    <!-- KIRI : GRADIENT + IMG -->
    <div class="col-md-6 login-left">
        <img src="../assets/login.png" alt="Welcome Admin" class="login-hero-img">
    </div>

    <!-- KANAN : FORM LOGIN -->
    <div class="col-md-6 login-right d-flex align-items-center">
        <div class="w-100">

            <h3 class="mb-1">Masuk ke Akun Admin</h3>
            <p class="text-muted mb-4">Gunakan kredensial administrator Anda.</p>

            <?php if ($pesan_error !== ""): ?>
            <div class="alert alert-danger py-2 small">
                <?= htmlspecialchars($pesan_error); ?>
            </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label small">Username</label>
                    <input type="text" name="username" class="form-control"
                           placeholder="Masukkan username" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small">Password</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-3">
                    Masuk
                </button>

                <p class="small text-center text-muted">
                    Tidak punya akun? 
                    <a href="register.php"> Register di sini</a>
                </p>
            </form>

        </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
