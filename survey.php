<?php
include "koneksi.php";

/* ------------------------------------------
   AMBIL SEMUA PERTANYAAN + OPSI
------------------------------------------- */
$q = $conn->query("
    SELECT p.*, o.id_opsi, o.label_opsi, o.skor 
    FROM pertanyaan p
    LEFT JOIN opsi_jawaban o ON p.id_pertanyaan = o.id_pertanyaan
    WHERE p.status='Aktif'
    ORDER BY p.kategori, p.id_pertanyaan, o.id_opsi
");

$kategori = [];
while ($row = $q->fetch_assoc()) {
    $idp = $row['id_pertanyaan'];

    $kategori[$row['kategori']][$idp]['teks'] = $row['teks_pertanyaan'];

    if ($row['id_opsi']) {
        $kategori[$row['kategori']][$idp]['opsi'][] = [
            'id'    => $row['id_opsi'],
            'label' => $row['label_opsi'],
            'skor'  => $row['skor']
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Form Survei - SuaraKita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet">
</head>

<body class="survey-body">

<div class="container d-flex justify-content-center">
  <div class="survey-wrapper p-3 shadow-sm" style="width: 750px; height: auto; border-radius: 12px;">

    <div class="progress mb-3">
          <div class="progress-bar bg-primary" id="progressBar" style="width:25%"></div>
    </div>
    
    <form id="surveyForm" method="POST" action="prosesSurvey.php">

      <!-- ========================= -->
      <!-- BAGIAN A -->
      <!-- ========================= -->
      <div class="survey-section active" id="section1">
        <h5 class="fw-bold text-primary">Bagian A – Data Diri</h5>
        <hr>
        <div class="row mt-3">
          <div class="mb-3">
            <label><b>Nama</b></label>
            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
          </div>

          <div class="col-md-3 mb-3">
            <label><b>Usia</b></label>
            <input type="number" name="usia" class="form-control" min="10" max="100" placeholder="Masukkan usia" required>
          </div>

          <div class="col-md-3 mb-3">
            <label><b>Jenis Kelamin</b></label>
            <select name="jenis_kelamin" class="form-select" required>
              <option value="" disabled selected>Pilih Jenis Kelamin</option>
              <option>Laki-laki</option>
              <option>Perempuan</option>
            </select>
          </div>

          <div class="col-md-6 mb-3">
            <label><b>Pendidikan</b></label>
            <select name="pendidikan" class="form-select" required>
              <option value="" disabled selected>Pilih Pendidikan</option>
              <option>SD</option><option>SMP</option><option>SMA/SMK</option>
              <option>D3</option><option>S1</option><option>S2</option><option>S3</option>
            </select>
          </div>

          <div class="col-md-6 mb-3">
            <label><b>Pekerjaan</b></label>
            <select name="pekerjaan" class="form-select" required>
              <option value="" disabled selected>Pilih Pekerjaan</option>
              <option>Pelajar/Mahasiswa</option>
              <option>Karyawan Swasta</option>
              <option>PNS</option>
              <option>Wirausaha</option>
              <option>Ibu Rumah Tangga</option>
              <option>Lainnya</option>
            </select>
          </div>

          <div class="col-md-6 mb-3">
            <label><b>Status Pernikahan</b></label>
            <select name="status_pernikahan" class="form-select" required>
              <option value="" disabled selected>Pilih Status</option>
              <option>Belum menikah</option>
              <option>Menikah</option>
              <option>Cerai</option>
            </select>
          </div>

          <div class="col-md-6 mb-3">
            <label><b>Wilayah Tempat Tinggal</b></label>
            <select name="wilayah" class="form-select" required>
              <option value="" disabled selected>Pilih Wilayah</option>
              <option>Kota Yogyakarta</option>
              <option>Sleman</option>
              <option>Bantul</option>
              <option>Kulon Progo</option>
              <option>Gunungkidul</option>
            </select>
          </div>

          <div class="col-md-6 mb-3">
            <label><b>Jumlah Anggota Keluarga</b></label>
            <input type="number" name="jumlah_keluarga" class="form-control" placeholder="Masukkan jumlah anggota keluarga" required>
          </div>
        </div>

        <button type="button" class="btn btn-primary" onclick="nextSection()">Selanjutnya</button>
      </div>

      <!-- ========================= -->
      <!-- BAGIAN B - D -->
      <!-- ========================= -->
      <?php
      $steps = ["Mental", "Fisik", "Lingkungan"];
      $stepNo = 2;

      foreach ($steps as $kategoriNama):
      ?>
      <div class="survey-section" id="section<?= $stepNo ?>">

        <h5 class="fw-bold text-primary">
          Bagian <?= chr(64+$stepNo) ?> – <?= $kategoriNama ?>
        </h5>
        <hr>
        <!-- Slider untuk ID 1 (pertanyaan pertama kategori Mental) -->
        <?php if ($kategoriNama == "Mental" && isset($kategori["Mental"][1])): ?>
          <div class="my-3">
            <label class="fw-semibold"><?= $kategori["Mental"][1]['teks'] ?></label>
            <input type="range" min="1" max="10" value="5" class="form-range"
                   name="pertanyaan_1"
                   oninput="document.getElementById('sl1').innerText=this.value">

            <p class="text-muted small">Nilai: <span id="sl1">5</span>/10</p>
          </div>
        <?php endif; ?>

        <!-- Loop lain (radio) -->
        <?php if (isset($kategori[$kategoriNama])): ?>
          <?php foreach ($kategori[$kategoriNama] as $idp => $item): ?>
            <?php if ($idp == 1) continue; ?>

            <div class="mb-3">
              <label class="fw-semibold"><?= $item['teks'] ?></label>

              <?php if (!empty($item['opsi'])): ?>
                <?php foreach ($item['opsi'] as $opsi): ?>
                  <?php $value = $opsi['id'] . '|' . $opsi['skor']; ?>
                  <div class="form-check">
                    <input type="radio"
                           name="q[<?= $idp ?>]"
                           value="<?= $value ?>"
                           class="form-check-input" required>
                    <label class="form-check-label"><?= $opsi['label'] ?></label>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <!-- fallback jika suatu pertanyaan tidak punya opsi (jarang terjadi) -->
                <input type="number"
                       name="q[<?= $idp ?>]"
                       class="form-control"
                       min="1" max="10" required>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>

        <div class="d-flex justify-content-between mt-3">
          <button type="button" class="btn btn-secondary" onclick="prevSection()">Sebelumnya</button>

          <?php if ($stepNo == 4): ?>
            <button type="submit" class="btn btn-success">Kirim Survei</button>
          <?php else: ?>
            <button type="button" class="btn btn-primary" onclick="nextSection()">Selanjutnya</button>
          <?php endif; ?>
        </div>

      </div>
      <?php $stepNo++; endforeach; ?>

    </form>
  </div>
</div>

<script>
let step=1, total=4;

function validateStep() {
  const sec = document.querySelector(`#section${step}`);
  if (!sec) return true;

  const inputs = sec.querySelectorAll("input, select");
  for (let i of inputs) {
    if (!i.checkValidity()) {
      i.reportValidity();
      return false;
    }
  }
  return true;
}

function show() {
  document.querySelectorAll(".survey-section").forEach((s,i)=>{
    s.classList.toggle("active", i === step-1);
  });
  document.getElementById("progressBar").style.width = (step/total*100)+"%";
}

function nextSection(){
  if (!validateStep()) return;
  if (step < total) step++;
  show();
}

function prevSection(){
  if (step > 1) step--;
  show();
}

show();
</script>

</body>
</html>
