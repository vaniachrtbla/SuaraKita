<?php
session_start();
include "../../koneksi.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../login.php");
    exit;
}

$pesan_error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $kategori = $_POST['kategori'];
    $teks     = $_POST['teks_pertanyaan'];
    $status   = $_POST['status'];

    if ($kategori == "" || $teks == "" || $status == "") {
        $pesan_error = "Semua field wajib diisi.";
    } else {

        $sql = "INSERT INTO pertanyaan (kategori, teks_pertanyaan, status)
                VALUES ('$kategori', '$teks', '$status')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            header("Location: index.php");
            exit;
        } else {
            $pesan_error = "Gagal menyimpan data pertanyaan.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Pertanyaan - SuaraKita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-4" style="max-width:700px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Tambah Pertanyaan</h4>
        <a href="index.php" class="btn btn-outline-secondary btn-sm">← Kembali</a>
    </div>

    <?php if ($pesan_error != "") { ?>
        <div class="alert alert-danger small"><?php echo $pesan_error; ?></div>
    <?php } ?>

    <form method="post">

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Mental">Mental</option>
                <option value="Fisik">Fisik</option>
                <option value="Lingkungan">Lingkungan</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Teks Pertanyaan</label>
            <textarea name="teks_pertanyaan" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="Aktif">Aktif</option>
                <option value="Nonaktif">Nonaktif</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

</body>
</html>
