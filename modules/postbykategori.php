<?php
include_once __DIR__ . '/../config/database.php';
$conn = getDBConnection();

// Ambil kategori dari URL, default ke 'Kemanusiaan'
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : 'Kemanusiaan';

// Jika kategori = All, tampilkan semua
if ($kategori === 'All') {
  $stmt = $conn->prepare("
    SELECT p.*, k.nama_kategori AS nama_kategori
    FROM posts AS p
    LEFT JOIN kategori AS k ON p.kategori_id = k.id
    WHERE p.status = 'aktif'
    ORDER BY p.id DESC
  ");
} else {
  $stmt = $conn->prepare("
    SELECT p.*, k.nama_kategori AS nama_kategori
    FROM posts AS p
    JOIN kategori AS k ON p.kategori_id = k.id
    WHERE k.slug = ? AND p.status = 'aktif'
    ORDER BY p.id DESC
  ");
  $stmt->bind_param("s", $kategori);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($kategori) ?> - KitaBantu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background: #f5f5f5;
      display: flex;
      justify-content: center;
    }

    .main-wrapper {
      background: #fff;
      max-width: 420px;
      width: 100%;
      min-height: 100vh;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    /* Header */
    .header {
      background: #f78c8c;
      color: #fff;
      display: flex;
      align-items: center;
      padding: 12px 16px;
      font-weight: 600;
      position: sticky;
      top: 0;
      z-index: 10;
    }
    .header i { font-size: 20px; margin-right: 8px; cursor: pointer; }

    /* Filter Button Row */
    .filter-row {
      display: flex;
      gap: 8px;
      padding: 10px 16px;
      background: #fff;
      position: sticky;
      top: 48px;
      z-index: 9;
      overflow-x: auto;
    }

    .filter-btn {
      border: 1px solid #ddd;
      background: #fff;
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 13px;
      color: #555;
      cursor: pointer;
      transition: all 0.3s;
      white-space: nowrap;
    }

    .filter-btn.active {
      background: #f78c8c;
      color: #fff;
      border-color: #f78c8c;
    }

    /* Card */
    .card {
      background: #fff;
      border-radius: 12px;
      margin: 10px 16px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.05);
      overflow: hidden;
      transition: all 0.2s;
    }

    .card:hover {
      transform: translateY(-3px);
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }

    .card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .card-content {
      padding: 10px 14px 14px;
    }

    .card-content .yayasan {
      font-size: 12px;
      color: #888;
      display: flex;
      align-items: center;
      gap: 4px;
    }

    .card-content h4 {
      font-size: 14px;
      margin: 6px 0;
      font-weight: 600;
    }

    .card-content .time {
      font-size: 12px;
      color: #f78c8c;
      margin-bottom: 8px;
    }

    .progress {
      background: #f1f1f1;
      height: 8px;
      border-radius: 10px;
      overflow: hidden;
      margin: 6px 0;
    }

    .progress-bar {
      background: #f78c8c;
      height: 100%;
      width: 50%;
    }

    .card-footer {
      display: flex;
      justify-content: space-between;
      font-size: 12px;
      color: #444;
      margin-top: 4px;
    }

    .card-footer span:first-child {
      color: #f78c8c;
      font-weight: 600;
    }

    .donasi-btn {
      display: inline-block;
      background: #f78c8c;
      color: #fff;
      border: none;
      padding: 8px 12px;
      font-size: 13px;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 8px;
      transition: all 0.2s;
    }

    .donasi-btn:hover {
      background: #f45b5b;
    }

    .no-data {
      text-align: center;
      padding: 30px;
      color: #999;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class="main-wrapper">
    <!-- Header -->
    <div class="header">
      <i class="bi bi-arrow-left" onclick="window.history.back()"></i> <?= htmlspecialchars($kategori) ?>
    </div>

    <!-- Filter -->
    <div class="filter-row">
      <a href="?kategori=All"><button class="filter-btn <?= $kategori=='All'?'active':'' ?>"><i class="bi bi-filter"></i> All</button></a>
      <a href="?kategori=Kemanusiaan"><button class="filter-btn <?= $kategori=='Kemanusiaan'?'active':'' ?>">Kemanusiaan</button></a>
      <a href="?kategori=Zakat"><button class="filter-btn <?= $kategori=='Zakat'?'active':'' ?>">Zakat</button></a>
      <a href="?kategori=Rumah Ibadah"><button class="filter-btn <?= $kategori=='Rumah Ibadah'?'active':'' ?>">Rumah Ibadah</button></a>
    </div>

    <!-- Cards -->
    <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): 
        $target = $row['target_nominal'] ?? 100000000;
        $progress = min(100, ($row['nominal'] / $target) * 100);
        $slug = htmlspecialchars($row['slug']);
        $foto = htmlspecialchars($row['foto'] ?: 'https://images.unsplash.com/photo-1532635241-17e820acc59f');
      ?>
        <div class="card">
          <!-- Klik gambar atau tombol Donasi akan ke halaman donasi -->
          <a href="../modules/detail_post.php?slug=<?= $slug ?>" style="text-decoration:none; color:inherit;">
            <img src="<?= $foto ?>" alt="Donasi">
          </a>
          <div class="card-content">
            <div class="yayasan">
              Yayasan Kita Bantu <i class="bi bi-patch-check-fill text-primary"></i>
            </div>
            <h4><?= htmlspecialchars($row['judul']) ?></h4>
            <div class="time"><i class="bi bi-clock"></i> <?= date('d M Y', strtotime($row['tanggal'])) ?></div>
            <div class="progress">
              <div class="progress-bar" style="width: <?= round($progress) ?>%;"></div>
            </div>
            <div class="card-footer">
              <span>Rp<?= number_format($row['nominal'],0,',','.') ?></span>
              <span>Rp<?= number_format($target,0,',','.') ?></span>
            </div>
            <a href="../modules/detail_post.php?slug=<?= $slug ?>">
              <button class="donasi-btn"><i class="bi bi-heart-fill"></i> Donasi Sekarang</button>
            </a>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="no-data">Belum ada data donasi untuk kategori ini.</div>
    <?php endif; ?>
  </div>
</body>
</html>
