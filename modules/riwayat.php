<?php
require_once __DIR__ . '/../config/database.php';

$conn = getDBConnection();

// Ambil data riwayat donasi dengan join ke tabel users
$sql = "
    SELECT 
        d.id,
        d.nama_donatur,
        d.jumlah,
        d.metode_pembayaran,
        d.status,
        d.tanggal_donasi,
        u.nama_lengkap,
        u.email,
        u.file_foto
    FROM donasi d
    LEFT JOIN users u ON d.created_by = u.id
    ORDER BY d.tanggal_donasi DESC
";

$result = $conn->query($sql);
if (!$result) {
    die("Query error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Riwayat Donasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f8f8;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }
    .riwayat-container {
      max-width: 500px;
      margin: 0 auto;
      background: #fff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .header {
      background-color: #ff9ca3;
      color: #fff;
      padding: 12px 15px;
      font-weight: 500;
      display: flex;
      align-items: center;
    }
    .header i {
      margin-right: 8px;
      font-size: 18px;
    }
    .riwayat-content {
      padding: 15px;
      flex: 1;
    }
    .riwayat-item {
      display: flex;
      align-items: flex-start;
      padding: 12px 0;
      border-bottom: 1px solid #eee;
    }
    .riwayat-item:last-child { border-bottom: none; }
    .riwayat-icon {
      font-size: 24px;
      color: #ff9ca3;
      margin-right: 12px;
    }
    .riwayat-text { flex: 1; }
    .riwayat-text .judul { font-size: 14px; font-weight: 600; margin-bottom: 3px; }
    .riwayat-text .tanggal { font-size: 12px; color: #999; }
    .riwayat-text .jumlah { font-size: 13px; color: #000; font-weight: 500; }
    .riwayat-text .status {
      font-size: 12px;
      color: #555;
      background: #eee;
      border-radius: 8px;
      padding: 2px 6px;
      display: inline-block;
      margin-top: 4px;
    }
  </style>
</head>
<body>

  <div class="riwayat-container">
    <div class="header">
      <a href="javascript:history.back()" class="text-white text-decoration-none me-2"><i class="bi bi-arrow-left"></i></a>
      <span>Riwayat Donasi</span>
    </div>

    <div class="riwayat-content">
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="riwayat-item">
            <i class="bi bi-bell-fill riwayat-icon"></i>
            <div class="riwayat-text">
              <div class="judul"><?= htmlspecialchars($row['nama_donatur']) ?> (<?= htmlspecialchars($row['email']) ?>)</div>
              <div class="jumlah">Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></div>
              <div class="tanggal"><?= date('d M Y', strtotime($row['tanggal_donasi'])) ?></div>
              <div class="status"><?= htmlspecialchars($row['status']) ?> - <?= htmlspecialchars($row['metode_pembayaran']) ?></div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-center text-muted mt-4">Belum ada aktivitas donasi.</p>
      <?php endif; ?>
    </div>
  </div>

</body>
</html>
