<?php
// Ambil id_hasil kalau halaman ini dibuka dari hasil survei
$id_hasil = isset($_GET['id_hasil']) ? (int) $_GET['id_hasil'] : 0;
// Jika ingin menambah login atau session: include session disini
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Layanan Kesehatan - SuaraKita</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: #f5f7fb;
      font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
    }

    .page-title {
      font-size: 1.4rem;
      font-weight: 600;
      color: #2563eb;
    }

    .service-card {
      border: none;
      border-radius: 18px;
      box-shadow: 0 10px 35px rgba(0, 0, 0, 0.06);
    }

    .service-card .card-body {
      padding: 28px;
    }

    .info-icon {
      color: #4b5563;
      margin-right: 8px;
      font-size: 1rem;
    }

    .btn-daftar {
      background: #2563ff;
      color: white;
      border-radius: 12px;
      padding: 12px;
      font-weight: 600;
      width: 100%;
      border: none;
    }

    .btn-daftar:hover {
      background: #1e4ed8;
      color: #ffffff;
    }
  </style>
</head>

<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg bg-white shadow-sm mb-4">
    <div class="container">
      <a href="index.php" class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2">
        <img src="logo.png" style="height:32px" alt="Logo SuaraKita">
        SuaraKita
      </a>
      <div class="ms-auto">
        <?php if ($id_hasil > 0): ?>
          <!-- Kembali ke hasil survei -->
          <a href="hasil.php?id=<?= $id_hasil ?>" class="nav-link">Hasil Survei</a>
        <?php else: ?>
          <!-- Kalau tidak dari hasil survei, balik ke beranda -->
          <a href="index.php" class="nav-link">Beranda</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <!-- KONTEN -->
  <div class="container mb-5">
    <div class="d-flex align-items-center gap-2 mb-3">
      <i class="bi bi-people fs-4 text-primary"></i>
      <span class="page-title">Komunitas & Event Kesehatan</span>
    </div>

    <div class="row g-4">
      <!-- EVENT 1 -->
      <div class="col-md-6">
        <div class="card service-card h-100">
          <div class="card-body">
            <h5 class="fw-semibold mb-3">Senam Sehat Pagi - RW 03</h5>

            <p class="mb-2">
              <i class="bi bi-geo-alt info-icon"></i>
              Lapangan Kelurahan Menteng
            </p>
            <p class="mb-2">
              <i class="bi bi-calendar-event info-icon"></i>
              Setiap Minggu, 06:00 WIB
            </p>
            <p class="mb-4">
              <i class="bi bi-people info-icon"></i>
              45 peserta
            </p>

            <a
              href="daftar_event.php?id=1<?= $id_hasil > 0 ? '&id_hasil=' . $id_hasil : '' ?>"
              class="btn btn-daftar">
              Daftar Sekarang
            </a>
          </div>
        </div>
      </div>

      <!-- EVENT 2 -->
      <div class="col-md-6">
        <div class="card service-card h-100">
          <div class="card-body">
            <h5 class="fw-semibold mb-3">Seminar Kesehatan Mental Remaja</h5>

            <p class="mb-2">
              <i class="bi bi-geo-alt info-icon"></i>
              Gedung Serbaguna Jakarta Selatan
            </p>
            <p class="mb-2">
              <i class="bi bi-calendar-event info-icon"></i>
              15 November 2025, 14:00 WIB
            </p>
            <p class="mb-4">
              <i class="bi bi-people info-icon"></i>
              Kapasitas 100 orang
            </p>

            <a
              href="daftar_event.php?id=2<?= $id_hasil > 0 ? '&id_hasil=' . $id_hasil : '' ?>"
              class="btn btn-daftar">
              Daftar Sekarang
            </a>
          </div>
        </div>
      </div>

      <!-- EVENT 3 -->
      <div class="col-md-6">
        <div class="card service-card h-100">
          <div class="card-body">
            <h5 class="fw-semibold mb-3">Yoga & Meditasi Komunitas</h5>

            <p class="mb-2">
              <i class="bi bi-geo-alt info-icon"></i>
              Taman Suropati, Jakarta Pusat
            </p>
            <p class="mb-2">
              <i class="bi bi-calendar-event info-icon"></i>
              Setiap Sabtu, 07:00 WIB
            </p>
            <p class="mb-4">
              <i class="bi bi-people info-icon"></i>
              30 peserta
            </p>

            <a
              href="daftar_event.php?id=3<?= $id_hasil > 0 ? '&id_hasil=' . $id_hasil : '' ?>"
              class="btn btn-daftar">
              Daftar Sekarang
            </a>
          </div>
        </div>
      </div>

      <!-- EVENT 4 -->
      <div class="col-md-6">
        <div class="card service-card h-100">
          <div class="card-body">
            <h5 class="fw-semibold mb-3">Webinar Pola Makan Sehat</h5>

            <p class="mb-2">
              <i class="bi bi-geo-alt info-icon"></i>
              Online via Zoom
            </p>
            <p class="mb-2">
              <i class="bi bi-calendar-event info-icon"></i>
              20 November 2025, 19:00 WIB
            </p>
            <p class="mb-4">
              <i class="bi bi-people info-icon"></i>
              Unlimited
            </p>

            <a
              href="daftar_event.php?id=4<?= $id_hasil > 0 ? '&id_hasil=' . $id_hasil : '' ?>"
              class="btn btn-daftar">
              Daftar Sekarang
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>

  <footer class="py-3 bg-white border-top text-center text-muted small">
    &copy; <?= date('Y'); ?> SuaraKita - Layanan Kesehatan
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

