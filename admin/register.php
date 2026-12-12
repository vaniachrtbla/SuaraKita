<?php
session_start();
include "../koneksi.php"; // koneksi mysqli $conn

$pesan_error = "";
$pesan_sukses = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($username == "" || $password == "" || $confirm == "") {
        $pesan_error = "Semua field wajib diisi.";
    } else if ($password !== $confirm) {
        $pesan_error = "Password tidak sama.";
    } else {

        // cek username exist
        $sql = "SELECT * FROM admin WHERE username='$username'";
        $result = mysqli_query($conn, $sql);

        if ($result) {

            if (mysqli_num_rows($result) > 0) {
                $pesan_error = "Username sudah digunakan.";
            } else {

                // insert user baru
                $sql_insert = "INSERT INTO admin (username, password, nama_adm)
                               VALUES ('$username', '$password', '$username')";

                if (mysqli_query($conn, $sql_insert)) {
                    $pesan_sukses = "Registrasi berhasil! Silakan login.";
                } else {
                    $pesan_error = "Gagal menyimpan data.";
                }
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
<title>Register Admin - SuaraKita</title>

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
        background: linear-gradient(135deg, #014bba 0%, #f8f3f0 100%);
        min-height: 450px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .login-hero-img {
        max-width: none;
        width: 150%;
        height: auto;
        object-fit: contain;
        transform: translateY(20px) translateX(120px);
    }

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
            padding: 32px; }
    }
</style>
</head>
<body>

<div class="card login-card">
  <div class="row g-0">

    <!-- KIRI : GAMBAR WELCOME ADMIN -->
    <div class="col-md-6 login-left">
        <img src="../assets/login.png" alt="Register Admin" class="login-hero-img">
    </div>

    <!-- KANAN : FORM REGISTER -->
    <div class="col-md-6 login-right d-flex align-items-center">
        <div class="w-100">

            <h3 class="mb-1">Buat Akun Admin</h3>
            <p class="text-muted mb-4">Isi data berikut untuk membuat akun baru.</p>

            <?php if ($pesan_error !== ""): ?>
            <div class="alert alert-danger py-2 small">
                <?= htmlspecialchars($pesan_error); ?>
            </div>
            <?php endif; ?>

            <?php if ($pesan_sukses !== ""): ?>
            <div class="alert alert-success py-2 small">
                <?= htmlspecialchars($pesan_sukses); ?>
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

                <div class="mb-3">
                    <label class="form-label small">Konfirmasi Password</label>
                    <input type="password" name="confirm" class="form-control"
                           placeholder="Masukkan konfirmasi password" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-3">
                    Register
                </button>

                <p class="small text-center text-muted">
                    Sudah punya akun?
                    <a href="login.php"> Login di sini</a>
                </p>

            </form>

        </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
