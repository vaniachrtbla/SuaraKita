<?php
session_start();
include "../koneksi.php"; // koneksi mysqli $conn

// Cek apakah admin sudah login
if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

// ------------ AMBIL DATA STATISTIK SEDERHANA ------------
$stat_total_responden = 0;
$stat_rata_skor       = 0;
$stat_terakhir_isi    = "-";

// total responden
$sql_total = "SELECT COUNT(*) AS total_responden FROM responden";
$result_total = mysqli_query($conn, $sql_total);
if ($result_total && mysqli_num_rows($result_total) > 0) {
    $row_total = mysqli_fetch_assoc($result_total);
    $stat_total_responden = $row_total['total_responden'];
}

// rata-rata total skor
$sql_rata = "SELECT AVG(total_skor) AS rata_skor FROM hasil_survei";
$result_rata = mysqli_query($conn, $sql_rata);
if ($result_rata && mysqli_num_rows($result_rata) > 0) {
    $row_rata = mysqli_fetch_assoc($result_rata);
    if ($row_rata['rata_skor'] != null) {
        $stat_rata_skor = number_format($row_rata['rata_skor'], 2);
    } else {
        $stat_rata_skor = 0;
    }
}

// tanggal isi terakhir
$sql_last = "SELECT MAX(tanggal_isi) AS terakhir_isi FROM responden";
$result_last = mysqli_query($conn, $sql_last);
if ($result_last && mysqli_num_rows($result_last) > 0) {
    $row_last = mysqli_fetch_assoc($result_last);
    if ($row_last['terakhir_isi'] != null) {
        $stat_terakhir_isi = date('d M Y H:i', strtotime($row_last['terakhir_isi']));
    }
}

// ------------ AMBIL DATA RESPONDEN + HASIL SURVEI ------------
$sql_list = "
    SELECT
        r.id_responden,
        r.nama,
        r.usia,
        r.wilayah,
        r.tanggal_isi,
        h.total_skor,
        h.kategori
    FROM responden r
    LEFT JOIN hasil_survei h ON r.id_responden = h.id_responden
    ORDER BY r.tanggal_isi DESC
";
$result_list = mysqli_query($conn, $sql_list);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - SuaraKita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f9ff;
        }
        .navbar {
            box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        }
        .card-stat {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .table thead th {
            font-size: 0.85rem;
            text-transform: uppercase;
        }
        
    </style>
</head>
<body>

<!-- NAVBAR ATAS ADMIN -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
  <div class="container-fluid">
    <!-- LOGO + BRAND -->
        <div class="d-flex align-items-center me-4">
            <img src="../assets/logo.png" alt="Logo" style="width: 38px; height: auto; margin-left:25px;">
            <span class="fw-bold fs-5">SuaraKita</span>
        </div>

    <div class="collapse navbar-collapse" id="adminNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="pertanyaan/index.php">
            Daftar Pertanyaan
          </a>
        </li>
      </ul>

      <span class="navbar-text me-3 small text-muted">
        Admin: <strong><?php echo $_SESSION['nama_admin']; ?></strong>
      </span>
      <a href="logout.php" class="btn btn-outline-danger btn-sm me-4">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    </div>
  </div>
</nav>

<div class="container-fluid px-5 pb-5">
    <!-- Judul -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 mb-1"><b>Dashboard Survei</b></h1>
            <p class="text-muted small mb-0">
                Ringkasan data responden dan hasil survei SuaraKita.
            </p>
        </div>
    </div>

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-stat">
                <div class="card-body d-flex">
                    <div class="me-3 d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10" style="width:48px;height:48px;">
                        <i class="bi bi-people-fill text-primary fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase">Total Responden</div>
                        <div class="h4 mb-0"><?php echo $stat_total_responden; ?></div>
                        <div class="small text-muted">Jumlah responden yang sudah mengisi survei</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-stat">
                <div class="card-body d-flex">
                    <div class="me-3 d-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10" style="width:48px;height:48px;">
                        <i class="bi bi-graph-up-arrow text-success fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase">Rata-rata Total Skor</div>
                        <div class="h4 mb-0"><?php echo $stat_rata_skor; ?></div>
                        <div class="small text-muted">Skor gabungan mental, fisik, lingkungan</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-stat">
                <div class="card-body d-flex">
                    <div class="me-3 d-flex align-items-center justify-content-center rounded-circle bg-warning bg-opacity-10" style="width:48px;height:48px;">
                        <i class="bi bi-clock-history text-warning fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small text-uppercase">Respon Terakhir</div>
                        <div class="h4 mb-0"><?php echo $stat_terakhir_isi; ?></div>
                        <div class="small text-muted">Waktu pengisian survei terakhir</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL RESPONDEN -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Data Responden</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Usia</th>
                            <th>Wilayah</th>
                            <th>Total Skor</th>
                            <th>Kategori</th>
                            <th>Tanggal Isi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($result_list && mysqli_num_rows($result_list) > 0) {
                        while ($row = mysqli_fetch_assoc($result_list)) {
                            ?>
                            <tr>
                                <td><?php echo $row['id_responden']; ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td><?php echo (int)$row['usia']; ?></td>
                                <td><?php echo $row['wilayah']; ?></td>
                                <td>
                                    <?php
                                    if ($row['total_skor'] != null) {
                                        echo $row['total_skor'];
                                    } else {
                                        echo '<span class="text-muted">-</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    $kat = $row['kategori'];
                                    if ($kat == 'Baik') {
                                        echo '<span class="badge bg-success">Baik</span>';
                                    } elseif ($kat == 'Cukup') {
                                        echo '<span class="badge bg-warning text-dark">Cukup</span>';
                                    } elseif ($kat == 'Perlu Perhatian') {
                                        echo '<span class="badge bg-danger">Perlu Perhatian</span>';
                                    } else {
                                        echo '<span class="badge bg-secondary">-</span>';
                                    }
                                    ?>
                                </td>
                                <td><?php echo date('d M Y H:i', strtotime($row['tanggal_isi'])); ?></td>
                                <td>
                                    <a href="hapus_responden.php?id=<?php echo $row['id_responden']; ?>" class="btn btn-sm btn-outline-danger" 
                                        onclick="return confirm('Yakin ingin menghapus responden ini beserta seluruh datanya?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Belum ada data responden.
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>