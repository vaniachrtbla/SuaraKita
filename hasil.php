<?php
session_start();
include "koneksi.php"; // kalau koneksi.php ada di root, ganti jadi: include "koneksi.php";

if (!isset($_GET['id'])) {
    echo "ID hasil survei tidak ditemukan.";
    exit;
}

$id_hasil = (int) $_GET['id'];

/* --------------------------------
   AMBIL DATA HASIL + RESPONDEN
----------------------------------*/
$sql = "
    SELECT 
        h.id_hasil,
        h.id_responden,
        h.skor_mental,
        h.skor_fisik,
        h.skor_lingkungan,
        h.total_skor,
        h.kategori,
        h.rekomendasi_mental,
        h.rekomendasi_fisik,
        h.rekomendasi_lingkungan,
        r.nama,
        r.usia,
        r.jenis_kelamin,
        r.pendidikan,
        r.pekerjaan,
        r.status_pernikahan,
        r.wilayah,
        r.jumlah_keluarga,
        r.tanggal_isi
    FROM hasil_survei h
    JOIN responden r ON h.id_responden = r.id_responden
    WHERE h.id_hasil = $id_hasil
    LIMIT 1
";

$q = $conn->query($sql);
if (!$q || $q->num_rows == 0) {
    echo "Data hasil survei tidak ditemukan.";
    exit;
}

$data = $q->fetch_assoc();

// Ambil rekomendasi dari DB, fallback ke session kalau ada
$rekom_mental      = $data['rekomendasi_mental'];
$rekom_fisik       = $data['rekomendasi_fisik'];
$rekom_lingkungan  = $data['rekomendasi_lingkungan'];

if (isset($_SESSION['rekomendasi_mental']) && $_SESSION['rekomendasi_mental'] != '') {
    $rekom_mental = $_SESSION['rekomendasi_mental'];
}
if (isset($_SESSION['rekomendasi_fisik']) && $_SESSION['rekomendasi_fisik'] != '') {
    $rekom_fisik = $_SESSION['rekomendasi_fisik'];
}
if (isset($_SESSION['rekomendasi_lingkungan']) && $_SESSION['rekomendasi_lingkungan'] != '') {
    $rekom_lingkungan = $_SESSION['rekomendasi_lingkungan'];
}

// (Opsional) bersihkan session rekomendasi biar nggak nyangkut
unset($_SESSION['rekomendasi_mental'], $_SESSION['rekomendasi_fisik'], $_SESSION['rekomendasi_lingkungan']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Survei - SuaraKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">SuaraKita</a>
    </div>
</nav>

<div class="container mb-5">
    <div class="mb-3">
        <h1 class="h3 mb-1">Terima kasih, survei Anda sudah terekam</h1>
        <p class="text-muted mb-0">
            Berikut ringkasan hasil survei kesehatan Anda.
        </p>
    </div>

    <div class="row g-3 mb-4">
        <!-- Profil responden -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Profil Singkat</h5>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Nama:</strong> <?= htmlspecialchars($data['nama']); ?></p>
                    <p class="mb-1"><strong>Usia:</strong> <?= (int)$data['usia']; ?> tahun</p>
                    <p class="mb-1"><strong>Jenis Kelamin:</strong> <?= $data['jenis_kelamin']; ?></p>
                    <p class="mb-1"><strong>Pendidikan:</strong> <?= $data['pendidikan']; ?></p>
                    <p class="mb-1"><strong>Pekerjaan:</strong> <?= $data['pekerjaan']; ?></p>
                    <p class="mb-1"><strong>Status Pernikahan:</strong> <?= $data['status_pernikahan']; ?></p>
                    <p class="mb-1"><strong>Wilayah:</strong> <?= $data['wilayah']; ?></p>
                    <p class="mb-1"><strong>Jumlah Keluarga:</strong> <?= (int)$data['jumlah_keluarga']; ?></p>
                    <p class="mb-0"><strong>Tanggal Isi:</strong>
                        <?= date('d M Y H:i', strtotime($data['tanggal_isi'])); ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Skor -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Ringkasan Skor</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-3 text-center">
                        <div class="col-6 col-md-3">
                            <div class="score-box score-mental">
                                Mental<br><?= $data['skor_mental']; ?>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="score-box score-fisik">
                                Fisik<br><?= $data['skor_fisik']; ?>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="score-box score-lingkungan">
                                Lingkungan<br><?= $data['skor_lingkungan']; ?>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="score-box score-total">
                                Total<br><?= $data['total_skor']; ?>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted d-block">Kategori Umum</span>
                            <?php
                            $badge = 'secondary';
                            if ($data['kategori'] == 'Baik')  $badge = 'success';
                            if ($data['kategori'] == 'Cukup') $badge = 'warning';
                            if ($data['kategori'] == 'Perlu Perhatian') $badge = 'danger';
                            ?>
                            <span class="badge bg-<?= $badge; ?> fs-6">
                                <?= $data['kategori']; ?>
                            </span>
                        </div>
                        <small class="text-muted">
                            Kategori dihitung dari total skor mental, fisik, dan lingkungan.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rekomendasi -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Rekomendasi Mental</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">
                        <?= nl2br(htmlspecialchars($rekom_mental)); ?>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Rekomendasi Fisik</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">
                        <?= nl2br(htmlspecialchars($rekom_fisik)); ?>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Rekomendasi Lingkungan</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">
                        <?= nl2br(htmlspecialchars($rekom_lingkungan)); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol ke layanan -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
            <div class="mb-2 mb-md-0">
                <h5 class="mb-1">Butuh dukungan lebih lanjut?</h5>
                <p class="text-muted mb-0">
                    Lihat layanan dan sumber daya yang tersedia terkait kesehatan mental, fisik, dan lingkungan.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="layanan.php?k=Mental" class="btn btn-outline-primary btn-sm">Layanan Mental</a>
                <a href="layanan.php?k=Fisik" class="btn btn-outline-success btn-sm">Layanan Fisik</a>
                <a href="layanan.php?k=Lingkungan" class="btn btn-outline-secondary btn-sm">Layanan Lingkungan</a>
            </div>
        </div>
    </div>

    <div class="text-center">
        <a href="index.php" class="btn btn-link">Kembali ke Beranda</a>
    </div>

</div>

<footer class="py-3 border-top bg-white">
    <div class="container text-center text-muted small">
        &copy; <?= date('Y'); ?> SuaraKita - Survei Kesehatan DIY
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
