<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SPK Diagnosa Diabetes</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'components/navbar.php'; ?>

<!-- HERO SECTION -->
<section class="hero d-flex align-items-center">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-md-6">
        <h1 class="fw-bold mb-4">
          Sistem Pendukung Keputusan<br>
          Diagnosa Diabetes Mellitus
        </h1>
        <p class="text-muted fs-5 mb-4">
          Sistem ini dirancang untuk membantu proses identifikasi awal risiko
          <strong>Diabetes Mellitus</strong> berdasarkan data klinis pasien.
          Dengan memanfaatkan pendekatan komputasi dan analisis data,
          sistem ini mampu memberikan rekomendasi hasil diagnosa secara
          cepat, objektif, dan konsisten.
        </p>
        <p class="text-muted mb-4">
          Hasil dari sistem ini diharapkan dapat digunakan sebagai
          <em>alat bantu pengambilan keputusan</em> bagi pengguna,
          khususnya dalam upaya deteksi dini dan peningkatan kesadaran
          terhadap penyakit diabetes.
        </p>

        <a href="diagnosa.php" class="btn btn-primary btn-lg me-2">
          Cek Diagnosa
        </a>
        <a href="dashboard.php" class="btn btn-outline-primary btn-lg">
          Informasi Diabetes
        </a>
      </div>

      <div class="col-md-6 text-center">
        <img src="assets/img/diabetes.jpg" class="img-fluid hero-img" alt="Ilustrasi Diabetes">
      </div>
    </div>
  </div>
</section>

<!-- FITUR SECTION -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold">Fitur Utama Sistem</h2>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card stat-card h-100">
          <h5>Diagnosa Berbasis Data</h5>
          <p>
            Sistem menganalisis parameter kesehatan seperti kadar glukosa,
            tekanan darah, dan indikator klinis lainnya untuk memberikan
            hasil prediksi risiko diabetes.
          </p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card stat-card h-100">
          <h5>Proses Cepat & Efisien</h5>
          <p>
            Proses analisis dilakukan secara otomatis sehingga pengguna
            dapat memperoleh hasil diagnosa dalam waktu singkat tanpa
            prosedur yang rumit.
          </p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card stat-card h-100">
          <h5>Dashboard Edukasi</h5>
          <p>
            Menyediakan informasi edukatif mengenai diabetes, faktor risiko,
            ambang batas gula darah, serta langkah pencegahan yang dapat
            diterapkan dalam kehidupan sehari-hari.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TUJUAN SISTEM -->
<section class="py-5">
  <div class="container">
    <div class="card p-4 shadow-sm">
      <h3 class="mb-3">Tujuan Pengembangan Sistem</h3>
      <p>
        Pengembangan Sistem Pendukung Keputusan Diagnosa Diabetes ini bertujuan
        untuk membantu masyarakat dalam melakukan deteksi dini terhadap
        risiko diabetes mellitus. Dengan adanya sistem ini, pengguna diharapkan
        dapat meningkatkan kesadaran akan pentingnya pemeriksaan kesehatan
        secara berkala serta menerapkan pola hidup sehat sejak dini.
      </p>
      <p>
        Sistem ini tidak dimaksudkan untuk menggantikan peran tenaga medis,
        melainkan sebagai alat bantu awal yang dapat mendukung proses
        konsultasi dan pengambilan keputusan klinis.
      </p>
    </div>
  </div>
</section>

<?php include 'components/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
