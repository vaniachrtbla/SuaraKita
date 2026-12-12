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

$id = $_GET['id'];

$sql = "SELECT * FROM pertanyaan WHERE id_pertanyaan='$id'";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Data pertanyaan tidak ditemukan.";
    exit;
}

$data = mysqli_fetch_assoc($result);
$pesan_error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $kategori = $_POST['kategori'];
    $teks     = $_POST['teks_pertanyaan'];
    $status   = $_POST['status'];

    if ($kategori == "" || $teks == "" || $status == "") {
        $pesan_error = "Semua field wajib diisi.";
    } else {
        $sql_update = "
            UPDATE pertanyaan
            SET kategori='$kategori',
                teks_pertanyaan='$teks',
                status='$status'
            WHERE id_pertanyaan='$id'
        ";
        $result_update = mysqli_query($conn, $sql_update);

        if ($result_update) {
            header("Location: index.php");
            exit;
        } else {
            $pesan_error = "Gagal mengupdate data.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Pertanyaan - SuaraKita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-4" style="max-width:700px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Edit Pertanyaan</h4>
        <a href="index.php" class="btn btn-outline-secondary btn-sm">← Kembali</a>
    </div>

    <?php if ($pesan_error != "") { ?>
        <div class="alert alert-danger small"><?php echo $pesan_error; ?></div>
    <?php } ?>

    <form method="post">

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select" required>
                <option value="Mental"     <?php if($data['kategori']=='Mental') echo 'selected'; ?>>Mental</option>
                <option value="Fisik"      <?php if($data['kategori']=='Fisik') echo 'selected'; ?>>Fisik</option>
                <option value="Lingkungan" <?php if($data['kategori']=='Lingkungan') echo 'selected'; ?>>Lingkungan</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Teks Pertanyaan</label>
            <textarea name="teks_pertanyaan" class="form-control" rows="3" required><?php echo $data['teks_pertanyaan']; ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="Aktif"    <?php if($data['status']=='Aktif') echo 'selected'; ?>>Aktif</option>
                <option value="Nonaktif" <?php if($data['status']=='Nonaktif') echo 'selected'; ?>>Nonaktif</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

</body>
</html>
