<?php
include "koneksi.php";

// Cek apakah form dikirim dengan benar
if (!isset($_POST['nama'])) {
    header("Location: survey.php");
    exit;
}

/* ================================
   1. AMBIL DATA RESPONDEN
================================= */
$nama            = $conn->real_escape_string($_POST['nama']);
$usia            = (int) $_POST['usia'];
$jenis_kelamin   = $conn->real_escape_string($_POST['jenis_kelamin']);
$pendidikan      = $conn->real_escape_string($_POST['pendidikan']);
$pekerjaan       = $conn->real_escape_string($_POST['pekerjaan']);
$status_nikah    = $conn->real_escape_string($_POST['status_pernikahan']);
$wilayah         = $conn->real_escape_string($_POST['wilayah']);
$jumlah_keluarga = (int) $_POST['jumlah_keluarga'];

/* ================================
   2. CEK DUPLIKAT RESPONDEN
      (nama + usia + wilayah)
================================= */
$id_responden = 0;

$sql_cek = "
    SELECT id_responden 
    FROM responden 
    WHERE nama='$nama' 
      AND usia=$usia 
      AND wilayah='$wilayah'
    LIMIT 1
";
$hasil_cek = $conn->query($sql_cek);

if ($hasil_cek && $hasil_cek->num_rows > 0) {
    // Kalau sudah pernah isi, pakai id lama
    $row_cek     = $hasil_cek->fetch_assoc();
    $id_responden = (int) $row_cek['id_responden'];
} else {
    // Kalau belum, insert responden baru
    $sql_ins = "
        INSERT INTO responden
        (nama, usia, jenis_kelamin, pendidikan, pekerjaan,
         status_pernikahan, wilayah, jumlah_keluarga)
        VALUES
        ('$nama', $usia, '$jenis_kelamin', '$pendidikan', '$pekerjaan',
         '$status_nikah', '$wilayah', $jumlah_keluarga)
    ";

    $ok = $conn->query($sql_ins);
    if (!$ok) {
        die("Gagal menyimpan data responden: " . $conn->error);
    }

    $id_responden = $conn->insert_id;
}

/* ================================
   3. PROSES JAWABAN PERTANYAAN
      - Slider ID 1: name="pertanyaan_1"
      - Lainnya: name="q[ID]" value="id_opsi|skor"
================================= */

// Inisialisasi skor per kategori
$skor_mental     = 0;
$skor_fisik      = 0;
$skor_lingkungan = 0;

// Hapus jawaban lama responden ini (kalau ada), biar rapi
$conn->query("DELETE FROM jawaban_responden WHERE id_responden = $id_responden");

// 3a. Tangani slider ID 1 (kategori Mental)
if (isset($_POST['pertanyaan_1']) && $_POST['pertanyaan_1'] !== '') {
    $nilai_slider = (int) $_POST['pertanyaan_1'];
    if ($nilai_slider < 1) $nilai_slider = 1;
    if ($nilai_slider > 10) $nilai_slider = 10;

    // Simpan ke jawaban_responden dengan id_opsi = NULL
    $sql_slider = "
        INSERT INTO jawaban_responden
        (id_responden, id_pertanyaan, id_opsi, skor)
        VALUES ($id_responden, 1, NULL, $nilai_slider)
    ";
    $conn->query($sql_slider);

    // Tambah ke skor mental
    $skor_mental += $nilai_slider;
}

// 3b. Tangani pertanyaan lain (radio)
if (isset($_POST['q']) && is_array($_POST['q'])) {

    foreach ($_POST['q'] as $id_pertanyaan => $value) {

        $id_pertanyaan = (int) $id_pertanyaan;
        $id_opsi       = 0;
        $skor          = 0;

        // value format: "id_opsi|skor"
        if (strpos($value, "|") !== false) {
            list($id_opsi_val, $skor_val) = explode("|", $value);
            $id_opsi = (int) $id_opsi_val;
            $skor    = (int) $skor_val;
        } else {
            // fallback: kalau suatu saat ada input angka langsung
            $skor = (int) $value;
        }

        // Ambil kategori pertanyaan ini
        $sql_kat = "SELECT kategori FROM pertanyaan WHERE id_pertanyaan = $id_pertanyaan";
        $q_kat   = $conn->query($sql_kat);
        $kategori = "";
        if ($q_kat && $q_kat->num_rows > 0) {
            $row_kat  = $q_kat->fetch_assoc();
            $kategori = $row_kat['kategori'];
        }

        // Tambahkan skor sesuai kategori
        if ($kategori == "Mental") {
            $skor_mental += $skor;
        } elseif ($kategori == "Fisik") {
            $skor_fisik += $skor;
        } elseif ($kategori == "Lingkungan") {
            $skor_lingkungan += $skor;
        }

        // Simpan jawaban ke tabel
        $sql_jawab = "
            INSERT INTO jawaban_responden
            (id_responden, id_pertanyaan, id_opsi, skor)
            VALUES ($id_responden, $id_pertanyaan, " . ($id_opsi ? $id_opsi : "NULL") . ", $skor)
        ";
        $conn->query($sql_jawab);
    }
}

/* ================================
   4. HITUNG TOTAL SKOR + KATEGORI
================================= */
$total_skor = $skor_mental + $skor_fisik + $skor_lingkungan;

// Kategori keseluruhan (bisa kamu ubah batasnya)
if ($total_skor >= 210) {          // contoh: skor tinggi
    $kategori_total = "Baik";
} elseif ($total_skor >= 150) {    // skor sedang
    $kategori_total = "Cukup";
} else {                           // skor rendah
    $kategori_total = "Perlu Perhatian";
}

/* ================================
   5. BIKIN REKOMENDASI SINGKAT
      (logika bisa disesuaikan)
================================= */
$rekom_mental = "";
if ($skor_mental < 50) {
    $rekom_mental = "Kondisi mental perlu perhatian: coba atur waktu istirahat, kurangi beban, dan cari dukungan emosional.";
} elseif ($skor_mental < 70) {
    $rekom_mental = "Kondisi mental cukup baik, tetap jaga keseimbangan antara kerja, belajar, dan istirahat.";
} else {
    $rekom_mental = "Kondisi mental baik, pertahankan kebiasaan positif yang sudah ada.";
}

$rekom_fisik = "";
if ($skor_fisik < 50) {
    $rekom_fisik = "Perlu meningkatkan aktivitas fisik dan pola makan sehat.";
} elseif ($skor_fisik < 70) {
    $rekom_fisik = "Kondisi fisik cukup, pertahankan dan tingkatkan rutinitas sehat.";
} else {
    $rekom_fisik = "Kondisi fisik baik, pertahankan gaya hidup aktif.";
}

$rekom_lingkungan = "";
if ($skor_lingkungan < 50) {
    $rekom_lingkungan = "Lingkungan kurang mendukung, perhatikan kebersihan dan sanitasi di sekitar tempat tinggal.";
} elseif ($skor_lingkungan < 70) {
    $rekom_lingkungan = "Lingkungan cukup baik, tetap jaga kebersihan rumah dan sekitar.";
} else {
    $rekom_lingkungan = "Lingkungan sangat mendukung kesehatan, pertahankan kondisi tersebut.";
}

/* ================================
   6. SIMPAN HASIL KE TABEL
      hasil_survei
================================= */

// Hapus hasil lama responden ini biar tidak dobel
$conn->query("DELETE FROM hasil_survei WHERE id_responden = $id_responden");

$sql_hasil = "
    INSERT INTO hasil_survei
    (id_responden, skor_mental, skor_fisik, skor_lingkungan,
     total_skor, kategori, rekomendasi_mental,
     rekomendasi_fisik, rekomendasi_lingkungan)
    VALUES
    ($id_responden, $skor_mental, $skor_fisik, $skor_lingkungan,
     $total_skor, '$kategori_total', '$rekom_mental',
     '$rekom_fisik', '$rekom_lingkungan')
";

$ok_hasil = $conn->query($sql_hasil);
if (!$ok_hasil) {
    die("Gagal menyimpan hasil survei: " . $conn->error);
}

$id_hasil = $conn->insert_id;

// Kalau kamu mau, bisa juga simpan rekomendasi ke session
$_SESSION['rekomendasi_mental']      = $rekom_mental;
$_SESSION['rekomendasi_fisik']       = $rekom_fisik;
$_SESSION['rekomendasi_lingkungan']  = $rekom_lingkungan;

// Redirect ke halaman hasil
header("Location: hasil.php?id=$id_hasil");
exit;
?>
