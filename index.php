<?php
include "koneksi.php";

$total_responden = 0;
$qTotal = $conn->query("SELECT COUNT(*) AS jml FROM responden");
if ($qTotal && $row = $qTotal->fetch_assoc()) {
    $total_responden = (int)$row['jml'];
}

$wilayah_map = [
    'Kota Yogyakarta' => 'Kota Yogyakarta',
    'Bantul'          => 'Kabupaten Bantul',
    'Kulon progo'     => 'Kabupaten Kulon Progo',
    'Sleman'          => 'Kabupaten Sleman',
    'Gunungkidul'     => 'Kabupaten Gunungkidul'
];

$wilayah_data = [];

foreach ($wilayah_map as $dbValue => $label) {
    $nama_wilayah_db = $conn->real_escape_string($dbValue);

    $sql = "
        SELECT 
            COUNT(r.id_responden) AS jumlah_responden,
            AVG(h.total_skor) AS rata_skor
        FROM responden r
        LEFT JOIN hasil_survei h ON r.id_responden = h.id_responden
        WHERE r.wilayah = '$nama_wilayah_db'
    ";
    $result = $conn->query($sql);

    $jumlah = 0;
    $rata   = null;

    if ($result && $row = $result->fetch_assoc()) {
        $jumlah = (int)($row['jumlah_responden'] ?? 0);
        $rata   = $row['rata_skor'];
    }

    $wilayah_data[] = [
        'label'  => $label,
        'jumlah' => $jumlah,
        'rata'   => $rata
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SuaraKita - Landing Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* ===================================== 
   WARNA UTAMA
====================================== */
:root {
    --brand-blue: #2E78C7;
    --brand-orange: #FF8A3D;
    --text-muted: #64748b;
}

/* ===================================== 
   GLOBAL
====================================== */
body {
    font-family: 'Inter', sans-serif;
    background-color: #ffffff;
    margin: 0;
    padding: 0;
}

.section-eyebrow {
    font-size: 0.85rem;
    color: var(--brand-blue);
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-bottom: 0.25rem;
}

.section-title {
    font-size: 2rem;
    font-weight: 700;
}

.section-subtitle {
    color: var(--text-muted);
    max-width: 600px;
}

/* ===================================== 
   NAVBAR
====================================== */
.navbar-brand img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
}

.btn-admin {
    border: 1px solid var(--brand-blue);
    color: var(--brand-blue);
    padding: 6px 14px;
    border-radius: 8px;
}

/* ===================================== 
   HERO SECTION
====================================== */
#hero {
    padding-top: 5rem;
}

.hero-wrapper {
    display: flex;
    background-color: #f4faff;
    border-radius: 24px;
    padding: 40px 40px 50px 40px;
    position: relative;
    flex-direction: column;
    overflow: hidden;
}

.hero-text h1 {
    font-size: 2.3rem;
    font-weight: 700;
}

.hero-text p {
    font-size: 1rem;
    color: var(--text-muted);
}

.hero-btn {
    background-color: var(--brand-blue);
    color: white;
    padding: 10px 24px;
    border-radius: 14px;
}

.hero-illustration img {
    width: 100%;
    border-radius: 18px;
    object-fit: cover;
}

.hero-badge {
    position: absolute;
    bottom: 24px;
    left: 40px;
    display: inline-flex;
    gap: 0.5rem;
    padding: 8px 14px;
    border-radius: 999px;
    background-color: #ffffff;
    box-shadow: 0 10px 35px rgba(15,23,42,0.12);
    font-size: 0.85rem;
    color: var(--text-muted);
}

.hero-badge i {
    color: var(--brand-orange);
}

/* ===================================== 
   SECTION TENTANG
====================================== */
.landing-list {
    list-style: none;
    padding-left: 0;
}

.landing-list li {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 0.75rem;
    color: var(--text-muted);
}

.landing-list i {
    color: var(--brand-blue);
}

/* ===================================== 
   STEP CARDS
====================================== */
.bg-light-landing {
    background-color: #f9fafb;
}

.step-card {
    background: #fff;
    padding: 24px;
    border-radius: 18px;
    box-shadow: 0 8px 30px rgba(15,23,42,0.06);
}

.step-number {
    width: 42px;
    height: 42px;
    border-radius: 999px;
    background-color: rgba(46, 120, 199, 0.12);
    color: var(--brand-blue);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}

/* ===================================== 
   CARD STATISTIK
====================================== */
.service-card {
    border-radius: 18px;
    padding: 24px;
    background: white;
    box-shadow: 0 8px 28px rgba(15, 23, 42, 0.06);
}

.service-icon {
    font-size: 2rem;
    color: var(--brand-blue);
}

.service-title {
    font-weight: 600;
    margin-top: 12px;
}

.service-desc {
    color: var(--text-muted);
}

.service-link {
    font-weight: 600;
    color: var(--brand-blue);
}

/* ===================================== 
   CTA & FOOTER
====================================== */
.cta-card {
    padding: 30px;
    border-radius: 24px;
    background: #fff;
    box-shadow: 0 8px 35px rgba(15,23,42,0.06);
}

.total-responden-text {
    font-size: 1rem;
    color: var(--text-muted);
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#hero">
            <img src="assets/logo4.jpg" alt="Logo">
            <span>SuaraKita</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="mainNav">
            <ul class="navbar-nav gap-lg-3">
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="#cara-kerja">Cara Kerja</a></li>
                <li class="nav-item"><a class="nav-link" href="#statistik">Statistik</a></li>
                <li class="nav-item"><a class="btn btn-primary px-3" href="survey.php">Isi Survei</a></li>
                <li class="nav-item"><a class="btn btn-admin" href="admin/login.php">Admin</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section id="hero">
    <div class="container">
        <div class="hero-wrapper">
            <div class="hero-text">
                <p class="section-eyebrow">Survei Kesehatan DIY</p>
                <h1>Suara Anda untuk Kesehatan Bersama</h1>
                <p>Ikuti survei kesehatan dan bantu pemerintah memahami kondisi kesehatan masyarakat.</p>
                <a href="survey.php" class="btn hero-btn mt-2">Mulai Isi Survei</a>
            </div>

            <div class="hero-illustration mt-4">
                <img src="assets/pagefix.jpg" alt="Ilustrasi">
            </div>

            <div class="hero-badge">
                <i class="bi bi-people-fill"></i>
                <span><?= $total_responden; ?> responden</span>
            </div>
        </div>
    </div>
</section>

<!-- TENTANG -->
<section id="tentang" class="py-5">
    <div class="container">
        <p class="section-eyebrow">Tentang Survei</p>
        <h2 class="section-title mb-3">Apa itu Survei SuaraKita?</h2>
        <p class="section-subtitle mb-4">
            SuaraKita adalah platform survei kesehatan yang mengumpulkan data kesehatan masyarakat di DIY.
        </p>

        <ul class="landing-list">
            <li><i class="bi bi-check-circle"></i>Pengisian cepat, kurang dari 10 menit.</li>
            <li><i class="bi bi-check-circle"></i>Data aman dan anonim.</li>
            <li><i class="bi bi-check-circle"></i>Membantu kebijakan kesehatan lebih tepat sasaran.</li>
        </ul>
    </div>
</section>

<!-- CARA KERJA -->
<section id="cara-kerja" class="py-5 bg-light-landing">
    <div class="container text-center">
        <p class="section-eyebrow">Cara Kerja</p>
        <h2 class="section-title mb-2">Bagaimana Survei Ini Berjalan?</h2>

        <div class="row g-4 mt-3">
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h5 class="mt-3">Isi Data Diri</h5>
                    <p class="text-muted">Masukkan informasi dasar seperti usia dan domisili.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h5 class="mt-3">Isi Pertanyaan</h5>
                    <p class="text-muted">Jawab pertanyaan mengenai kondisi kesehatan dan akses layanan.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h5 class="mt-3">Kirim</h5>
                    <p class="text-muted">Data diproses otomatis dan digabungkan dengan responden lain.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATISTIK -->
<section id="statistik" class="py-5">
    <div class="container">
        <p class="section-eyebrow">Statistik Wilayah</p>
        <h2 class="section-title mb-3">Partisipasi Responden per Wilayah</h2>

        <div class="row g-3 mt-3">
            <?php foreach ($wilayah_data as $item): ?>
            <div class="col-sm-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon"><i class="bi bi-geo-alt-fill"></i></div>
                    <h5 class="service-title"><?= htmlspecialchars($item['label']); ?></h5>
                    <p class="service-desc"><?= $item['jumlah']; ?> responden</p>
                    <p>Rata-rata skor: <strong><?= $item['rata'] !== null ? number_format($item['rata'], 1, ',', '.') : '-'; ?></strong></p>
                    <a href="survey.php" class="service-link">Lihat Survei <i class="bi bi-arrow-right-short"></i></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-4">
            <p class="total-responden-text">
                <i class="bi bi-people-fill"></i>
                Sudah ada <strong><?= $total_responden; ?></strong> responden berpartisipasi.
            </p>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5">
    <div class="container">
        <div class="cta-card text-center">
            <h2 class="mb-2">Siap Berkontribusi?</h2>
            <p class="section-subtitle mb-3">Data Anda membantu meningkatkan kualitas layanan kesehatan DIY.</p>
            <a href="survey.php" class="btn hero-btn">Isi Survei Sekarang</a>
        </div>
    </div>
</section>

<footer class="py-3 bg-white border-top">
    <div class="container text-center text-muted small">
        &copy; <?= date('Y'); ?> SuaraKita. Semua hak dilindungi.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
