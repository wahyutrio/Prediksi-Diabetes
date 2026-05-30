<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cek Diagnosa Diabetes</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'components/navbar.php'; ?>

<div class="container my-5">
  <div class="card shadow-sm p-4">
    <h3 class="mb-3">Form Diagnosa Diabetes</h3>
    <p class="text-muted">
      Silakan lengkapi data berikut untuk mengetahui hasil analisis risiko diabetes.
    </p>

    <iframe 
      src="https://466df348b299f5f53c.gradio.live"
      class="w-100 rounded"
      style="height:80vh; border:none;"
      loading="lazy"
      allowfullscreen>
    </iframe>
  </div>
</div>

<?php include 'components/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
