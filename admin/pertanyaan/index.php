<?php
session_start();
include "../../koneksi.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../login.php");
    exit;
}

$sql = "SELECT * FROM pertanyaan ORDER BY id_pertanyaan ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Pertanyaan - SuaraKita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body { background-color: #f5f9ff; }
    .card { border-radius: 16px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
  <div class="container-fluid">
    <!-- LOGO + BRAND -->
        <div class="d-flex align-items-center me-4">
            <img src=".../assets/logo.png" alt="Logo" style="width: 38px; height: auto; margin-left:25px;">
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
        <a href="../dashboard.php" class="btn btn-outline-secondary btn-sm me-2 rounded-3">
            Kembali
        </a>
    </div>
  </div>
</nav>

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="card" style="padding: 12px 20px; border-radius: 12px; box-shadow:0 1px 5px rgba(0,0,0,0.08);">
            <h4 class="mb-1"><b>Daftar Pertanyaan Survei</b></h4>
            <p class="text-muted small mb-0">
                Kelola pertanyaan dan opsi jawaban untuk survei SuaraKita.
            </p>
        </div>
        <div>
            <a href="tambah.php" class="btn btn-primary btn-sm px-3 py-1 rounded-3 shadow-sm">
                + Tambah Pertanyaan
            </a>
        </div>
    </div>

    <div class="card mb-5">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 small align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%;">ID</th>
                            <th style="width:10%;">Kategori</th>
                            <th>Pertanyaan</th>
                            <th style="width:10%;">Status</th>
                            <th style="width:25%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                ?>
                                <tr>
                                    <td><?php echo $row['id_pertanyaan']; ?></td>
                                    <td><?php echo $row['kategori']; ?></td>
                                    <td><?php echo $row['teks_pertanyaan']; ?></td>
                                    <td>
                                        <?php
                                        if ($row['status'] == 'Aktif') {
                                            echo '<span class="badge bg-success">Aktif</span>';
                                        } else {
                                            echo '<span class="badge bg-secondary">Nonaktif</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <a href="edit.php?id=<?php echo $row['id_pertanyaan']; ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>
                                        <a href="hapus.php?id=<?php echo $row['id_pertanyaan']; ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Yakin ingin menghapus pertanyaan ini beserta opsi dan jawaban yang terkait?');">
                                            Hapus
                                        </a>
                                        <a href="../opsi/index.php?id=<?php echo $row['id_pertanyaan']; ?>"
                                           class="btn btn-sm btn-outline-dark">
                                            Kelola Opsi
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada data pertanyaan.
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

</body>
</html>
