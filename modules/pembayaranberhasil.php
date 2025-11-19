<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$conn = GetDbConnection();

// Pastikan session donasi ada
if (!isset($_SESSION['last_order_id'])) {
  header("Location: donasi.php");
  exit;
}

$id_order = $_SESSION['last_order_id'];

// Ambil data donasi terakhir
$stmt = $conn->prepare("SELECT * FROM donasi WHERE id_order = ?");
$stmt->bind_param("s", $id_order);
$stmt->execute();
$result = $stmt->get_result();
$donasi = $result->fetch_assoc();

if (!$donasi) {
  echo "<p style='text-align:center;color:red;'>Data donasi tidak ditemukan!</p>";
  exit;
}

$nama_donatur = htmlspecialchars($donasi['nama_donatur']);
$jumlah = number_format($donasi['jumlah'], 0, ',', '.');
$metode = htmlspecialchars($donasi['metode_pembayaran']);
$tanggal = date('d M Y H:i', strtotime($donasi['tanggal_donasi']));
$status = ucfirst($donasi['status']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KitaBantu - Terima Kasih</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f5f5f5;
    }
    .thankyou-box {
      background-color: #ff8d8d;
      width: 400px;
      height: 100vh;
      margin: auto;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: #fff;
      text-align: center;
      padding: 20px;
    }
    .thankyou-box .logo {
      font-weight: bold;
      margin-bottom: 30px;
      font-size: 20px;
    }
    .thankyou-box .checkmark {
      font-size: 100px;
      margin: 20px 0;
    }
    .thankyou-box .btn-custom {
      background-color: #fff;
      color: #ff8d8d;
      border: none;
      margin-top: 20px;
      padding: 6px 30px;
      border-radius: 6px;
      font-weight: 500;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <div class="d-flex justify-content-center">
    <div class="thankyou-box">
      <div class="logo">❤️ KitaBantu</div>
      <h5>Terimakasih</h5>
      <div class="checkmark">✔</div>
      <p class="fw-bold">Donasi Kamu Sudah<br>Kami terima</p>

      <!-- Data dinamis -->
      <p class="mt-3">
        <small>
          <b><?= $nama_donatur ?></b><br>
          Rp<?= $jumlah ?><br>
          Metode: <?= $metode ?><br>
          <?= $tanggal ?><br>
          Status: <?= $status ?>
        </small>
      </p>

      <button class="btn btn-custom">Selesai</button>
    </div>
  </div>

  <script>
    document.querySelector('.btn-custom').addEventListener('click', function() {
      window.location.href = '../modules/dashboard.php'; // Ganti jika mau ke halaman lain
    });
  </script>
</body>
</html>
