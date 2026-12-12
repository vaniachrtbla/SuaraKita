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

// cek pertanyaan
$sql_q = "SELECT * FROM pertanyaan WHERE id_pertanyaan='$id_pertanyaan'";
$result_q = mysqli_query($conn, $sql_q);
if (!$result_q || mysqli_num_rows($result_q) == 0) {
    echo "Pertanyaan tidak ditemukan.";
    exit;
}
$pertanyaan = mysqli_fetch_assoc($result_q);

$pesan_error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $label_opsi = $_POST['label_opsi'];
    $skor       = $_POST['skor'];

    if ($label_opsi == "" || $skor == "") {
        $pesan_error = "Label opsi dan skor wajib diisi.";
    } else {
        $sql_insert = "INSERT INTO opsi_jawaban (id_pertanyaan, label_opsi, skor)
                       VALUES ('$id_pertanyaan', '$label_opsi', '$skor')";
        $result_insert = mysqli_query($conn, $sql_insert);

        if ($result_insert) {
            header("Location: index.php?id=".$id_pertanyaan);
            exit;
        } else {
            $pesan_error = "Gagal menyimpan data opsi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Opsi Jawaban - SuaraKita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-4" style="max-width:700px;">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Tambah Opsi Jawaban</h4>
        <a href="index.php?id=<?php echo $id_pertanyaan; ?>" class="btn btn-outline-secondary btn-sm">
            ← Kembali
        </a>
    </div>

    <div class="mb-3">
        <label class="form-label small text-muted">Pertanyaan</label>
        <div class="border rounded p-2 bg-light small">
            (<?php echo $pertanyaan['kategori']; ?>) 
            <?php echo $pertanyaan['teks_pertanyaan']; ?>
        </div>
    </div>

    <?php if ($pesan_error != "") { ?>
        <div class="alert alert-danger small"><?php echo $pesan_error; ?></div>
    <?php } ?>

    <form method="post">

        <div class="mb-3">
            <label class="form-label">Label Opsi</label>
            <input type="text" name="label_opsi" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Skor (1 - 10)</label>
            <input type="number" name="skor" class="form-control" min="1" max="10" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php?id=<?php echo $id_pertanyaan; ?>" class="btn btn-secondary">Batal</a>

    </form>

</div>

</body>
</html>
