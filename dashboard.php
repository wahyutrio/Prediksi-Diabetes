<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Informasi Diabetes</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'components/navbar.php'; ?>

<div class="container my-5">

  <h2 class="mb-4 fw-bold">Dashboard Informasi Diabetes</h2>
  <p class="text-muted mb-5">
    Dashboard ini menyajikan informasi umum mengenai Diabetes Mellitus,
    meliputi ambang batas kadar gula darah, faktor risiko, serta upaya
    pencegahan yang dapat dilakukan sebagai langkah awal pengendalian penyakit.
  </p>

  <!-- KARTU INFORMASI UTAMA -->
  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card stat-card h-100">
        <h5>Ambang Normal Gula Darah</h5>
        <p class="fw-bold fs-4 mb-2">70–140 mg/dL</p>
        <p class="text-muted">
          Nilai ini digunakan sebagai acuan umum kadar glukosa darah normal.
          Kadar gula darah yang melebihi ambang batas tersebut secara
          berkelanjutan dapat mengindikasikan adanya gangguan metabolisme glukosa.
        </p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card stat-card h-100">
        <h5>Faktor Risiko Diabetes</h5>
        <p class="text-muted">
          Beberapa faktor yang dapat meningkatkan risiko seseorang
          menderita diabetes antara lain:
        </p>
        <ul>
          <li>Obesitas atau kelebihan berat badan</li>
          <li>Riwayat genetik atau keluarga</li>
          <li>Kurangnya aktivitas fisik</li>
          <li>Pola makan tidak seimbang</li>
        </ul>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card stat-card h-100">
        <h5>Pencegahan Diabetes</h5>
        <p class="text-muted">
          Pencegahan diabetes dapat dilakukan dengan menerapkan
          gaya hidup sehat secara konsisten, di antaranya:
        </p>
        <ul>
          <li>Mengatur pola makan sehat dan bergizi</li>
          <li>Melakukan olahraga secara teratur</li>
          <li>Menjaga berat badan ideal</li>
          <li>Melakukan pemeriksaan kesehatan rutin</li>
        </ul>
      </div>
    </div>
  </div>

  <!-- EDUKASI UTAMA -->
  <div class="card p-4 shadow-sm mb-5">
    <h4 class="mb-3">Edukasi Diabetes Mellitus</h4>
    <p>
      Diabetes Mellitus merupakan penyakit metabolik kronis yang ditandai
      oleh meningkatnya kadar glukosa dalam darah akibat gangguan produksi
      atau kerja hormon insulin. Penyakit ini bersifat jangka panjang dan
      memerlukan pengelolaan yang berkelanjutan.
    </p>
    <p>
      Apabila tidak ditangani dengan baik, diabetes dapat menimbulkan
      berbagai komplikasi serius seperti penyakit jantung, gangguan ginjal,
      kerusakan saraf, serta gangguan penglihatan. Oleh karena itu,
      deteksi dini dan pengelolaan yang tepat sangat penting untuk
      meningkatkan kualitas hidup penderita.
    </p>
  </div>

  <!-- TUJUAN DASHBOARD -->
  <div class="card p-4 shadow-sm">
    <h4 class="mb-3">Tujuan Dashboard Informasi</h4>
    <p>
      Dashboard ini bertujuan untuk memberikan gambaran umum dan edukasi
      mengenai penyakit diabetes kepada pengguna. Informasi yang disajikan
      diharapkan dapat meningkatkan kesadaran masyarakat terhadap pentingnya
      menjaga kesehatan serta melakukan deteksi dini terhadap risiko diabetes.
    </p>
    <p>
      Informasi pada dashboard ini bersifat informatif dan edukatif, serta
      tidak menggantikan diagnosis medis dari tenaga kesehatan profesional.
    </p>
  </div>

</div>

<?php include 'components/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
