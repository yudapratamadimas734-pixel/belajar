<?php
require_once __DIR__ . '/../models/Kategori.php';
$kategoriList = getAllKategori(); // ambil data kategori dari DB
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>KitaBantu - Kategori</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    body {
      background-color: #f1f1f1;
      margin: 0;
      font-family: "Poppins", sans-serif;
    }

    .main-container {
      max-width: 420px;
      margin: auto;
      background: #fff;
      min-height: 100vh;
    }

    /* Header */
    .header {
      background: #f78da7;
      color: #fff;
      padding: 12px 16px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .header i {
      font-size: 18px;
      cursor: pointer;
    }
    .header h6 {
      margin: 0;
      font-size: 14px;
      font-weight: 600;
    }

    /* Grid kategori */
    .categories {
      padding: 15px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    .category-card {
      background: #f9f9f9;
      border-radius: 15px;
      padding: 22px 10px;
      text-align: center;
      font-size: 13px;
      font-weight: 500;
      color: #333;
      transition: all 0.3s ease;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      text-decoration: none;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    .category-card:hover {
      background: #ffe6eb;
      transform: translateY(-3px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      cursor: pointer;
      color: #333;
    }

    .category-card i {
      font-size: 30px;
      color: #f78da7;
      margin-bottom: 8px;
      display: block;
    }
  </style>
</head>
<body>

<div class="main-container">

  <!-- Header -->
  <div class="header">
    <i class="bi bi-arrow-left" onclick="goBack()"></i>
    <h6>Kategori</h6>
  </div>

  <!-- Categories Grid -->
  <div class="categories">
    <?php if (!empty($kategoriList)): ?>
      <?php foreach ($kategoriList as $k): ?>
        <a href="../postbykategori?kategori=<?= urlencode($k['slug']) ?>" class="category-card">
          <i class="bi <?= htmlspecialchars($k['icon']) ?>"></i>
          <?= htmlspecialchars($k['nama']) ?>
        </a>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-center text-muted w-100">Belum ada kategori.</p>
    <?php endif; ?>
  </div>

</div>

<script>
  function goBack() {
    window.history.back();
  }
</script>

</body>
</html>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
