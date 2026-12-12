<?php
session_start();
include "../../koneksi.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "ID pertanyaan tidak ditemukan.";
    exit;
}

$id_pertanyaan = $_GET['id'];

// ambil data pertanyaan
$sql_q = "SELECT * FROM pertanyaan WHERE id_pertanyaan = '$id_pertanyaan'";
$result_q = mysqli_query($conn, $sql_q);
if (!$result_q || mysqli_num_rows($result_q) == 0) {
    echo "Pertanyaan tidak ditemukan.";
    exit;
}
$pertanyaan = mysqli_fetch_assoc($result_q);

// ambil opsi untuk pertanyaan ini
$sql_opsi = "SELECT * FROM opsi_jawaban WHERE id_pertanyaan = '$id_pertanyaan' ORDER BY id_opsi ASC";
$result_opsi = mysqli_query($conn, $sql_opsi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Opsi Jawaban - SuaraKita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body { background-color: #f5f9ff; }
    .card { border-radius: 16px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
</style>
</head>
<body>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1">Opsi Jawaban</h4>
            <p class="text-muted small mb-0">
                Pertanyaan (<?php echo $pertanyaan['kategori']; ?>):<br>
                <strong><?php echo $pertanyaan['teks_pertanyaan']; ?></strong>
            </p>
        </div>
        <div>
            <a href="../pertanyaan/index.php" class="btn btn-outline-secondary btn-sm me-2">
                ← Kembali ke Pertanyaan
            </a>
            <a href="tambah.php?id=<?php echo $id_pertanyaan; ?>" class="btn btn-primary btn-sm">
                + Tambah Opsi
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 small align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width:8%;">ID</th>
                            <th>Label Opsi</th>
                            <th style="width:12%;">Skor</th>
                            <th style="width:22%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result_opsi && mysqli_num_rows($result_opsi) > 0) {
                            while ($row = mysqli_fetch_assoc($result_opsi)) {
                                ?>
                                <tr>
                                    <td><?php echo $row['id_opsi']; ?></td>
                                    <td><?php echo $row['label_opsi']; ?></td>
                                    <td><?php echo $row['skor']; ?></td>
                                    <td>
                                        <a href="edit.php?id=<?php echo $row['id_opsi']; ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>
                                        <a href="hapus.php?id=<?php echo $row['id_opsi']; ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Yakin ingin menghapus opsi ini?');">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Belum ada opsi jawaban untuk pertanyaan ini.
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
