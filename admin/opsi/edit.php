<?php
session_start();
include "../../koneksi.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "ID opsi tidak ditemukan.";
    exit;
}

$id_opsi = $_GET['id'];

// ambil data opsi
$sql_opsi = "SELECT * FROM opsi_jawaban WHERE id_opsi='$id_opsi'";
$result_opsi = mysqli_query($conn, $sql_opsi);
if (!$result_opsi || mysqli_num_rows($result_opsi) == 0) {
    echo "Data opsi tidak ditemukan.";
    exit;
}
$data_opsi = mysqli_fetch_assoc($result_opsi);
$id_pertanyaan = $data_opsi['id_pertanyaan'];

// ambil pertanyaan
$sql_q = "SELECT * FROM pertanyaan WHERE id_pertanyaan='$id_pertanyaan'";
$result_q = mysqli_query($conn, $sql_q);
$pertanyaan = mysqli_fetch_assoc($result_q);

$pesan_error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $label_opsi = $_POST['label_opsi'];
    $skor       = $_POST['skor'];

    if ($label_opsi == "" || $skor == "") {
        $pesan_error = "Label opsi dan skor wajib diisi.";
    } else {
        $sql_update = "
            UPDATE opsi_jawaban
            SET label_opsi='$label_opsi',
                skor='$skor'
            WHERE id_opsi='$id_opsi'
        ";
        $result_update = mysqli_query($conn, $sql_update);

        if ($result_update) {
            header("Location: index.php?id=".$id_pertanyaan);
            exit;
        } else {
            $pesan_error = "Gagal mengupdate data opsi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Opsi Jawaban - SuaraKita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-4" style="max-width:700px;">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Edit Opsi Jawaban</h4>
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
            <input type="text" name="label_opsi" class="form-control"
                   value="<?php echo $data_opsi['label_opsi']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Skor (1 - 10)</label>
            <input type="number" name="skor" class="form-control" min="1" max="10"
                   value="<?php echo $data_opsi['skor']; ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php?id=<?php echo $id_pertanyaan; ?>" class="btn btn-secondary">Batal</a>

    </form>

</div>

</body>
</html>
