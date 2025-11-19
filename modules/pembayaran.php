<?php
session_start();
include __DIR__ . '/../config/database.php';
$conn = getDBConnection();

// Ambil jumlah donasi dari session
$amount = $_SESSION['donasiAmount'] ?? 0;
if ($amount == 0) {
  header("Location: ../modules/donasi.php");
  exit;
}

// ==== HANDLE SUBMIT ====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['metode'])) {
    $nama_donatur = $_SESSION['donatur_nama'] ?? 'Anonim';
    $email = $_SESSION['donatur_email'] ?? null;
    $no_wa = $_SESSION['donatur_wa'] ?? null;
    $doa = $_SESSION['donatur_doa'] ?? null;
    $jumlah_donasi = $amount;
    $metode_pembayaran = $_POST['metode'];
    $status = 'pending';
    $tanggal = date('Y-m-d H:i:s');
    $id_order = 'IP-RB' . rand(100000, 999999);

    $stmt = $conn->prepare("INSERT INTO donasi (nama_donatur, email, jumlah, doa, metode_pembayaran, status, tanggal_donasi, id_order, no_wa) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdssssss", 
        $nama_donatur, 
        $email, 
        $jumlah_donasi, 
        $doa, 
        $metode_pembayaran, 
        $status, 
        $tanggal,
        $id_order,
        $no_wa
    );
    $stmt->execute();
    $stmt->close();

    $_SESSION['last_order_id'] = $id_order;
    header("Location: pembayaranberhasil.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Pembayaran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body { background-color: #f8f9fa; }
    .header {
      background-color: #f28b8b; color: #fff; padding: 12px;
      display: flex; align-items: center; max-width: 400px; margin: 0 auto;
    }
    .header span { margin-left: 8px; font-weight: 500; }
    .header button {
      background: none; border: none; color: #fff;
      cursor: pointer; font-size: 1.5rem; padding: 0;
    }
    .payment-box {
      background: #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.08);
      padding: 20px; min-height: calc(100vh - 60px);
      max-width: 400px; margin: 0 auto; position: relative;
    }
    .amount { font-size: 26px; font-weight: bold; color: #f28b8b; }
    .countdown {
      background-color: #f28b8b; color: #fff; padding: 8px;
      text-align: center; border-radius: 6px; font-weight: 500; margin: 15px 0;
    }
    .payment-method {
      border: 1px solid #ddd; border-radius: 10px;
      padding: 10px; margin: 6px 0; display: flex;
      align-items: center; cursor: pointer; transition: 0.3s;
    }
    .payment-method:hover { background-color: #f8f9fa; }
    .payment-method input { margin-right: 10px; }
    .payment-logo img { max-height: 26px; margin-right: 10px; }
    .btn-confirm {
      background-color: #f28b8b; border: none; border-radius: 30px;
      padding: 14px; width: 90%; font-weight: bold; color: #fff;
      display: flex; align-items: center; justify-content: center;
      position: absolute; bottom: 15px; left: 50%; transform: translateX(-50%);
      box-shadow: 0 4px 10px rgba(0,0,0,0.2); transition: 0.3s;
    }
    .btn-confirm:disabled {
      background-color: #ccc !important;
      cursor: not-allowed; box-shadow: none;
    }
  </style>
</head>
<body>

  <div class="header">
    <button onclick="goBack()" aria-label="Kembali"><i class="bi bi-arrow-left"></i></button>
    <span>Pembayaran</span>
  </div>

  <div class="payment-box">
    <div class="text-center">
      <div class="amount">Rp<?= number_format($amount, 0, ',', '.') ?></div>
      <small class="text-muted">Order ID#IP-RB<?= rand(100000, 999999) ?></small>
    </div>

    <div class="countdown" id="countdown">Pilih dalam 23:59:59</div>

    <h6 class="mt-4 mb-3">Pilih Metode Pembayaran</h6>

    <form method="POST">
      <!-- Virtual Account -->
      <div class="payment-method">
        <input type="radio" name="metode" value="BCA VA" id="bca" required>
        <label for="bca" class="payment-logo">
          <img src="https://upload.wikimedia.org/wikipedia/commons/5/59/Bank_Central_Asia.svg" alt="BCA">
          <span>BCA Virtual Account</span>
        </label>
      </div>

      <div class="payment-method">
        <input type="radio" name="metode" value="Mandiri VA" id="mandiri">
        <label for="mandiri" class="payment-logo">
          <img src="https://upload.wikimedia.org/wikipedia/commons/5/55/Bank_Mandiri_logo_2016.svg" alt="Mandiri">
          <span>Mandiri Virtual Account</span>
        </label>
      </div>

      <div class="payment-method">
        <input type="radio" name="metode" value="BNI VA" id="bni">
        <label for="bni" class="payment-logo">
          <img src="https://upload.wikimedia.org/wikipedia/commons/4/44/BNI_logo.svg" alt="BNI">
          <span>BNI Virtual Account</span>
        </label>
      </div>

      <div class="payment-method">
        <input type="radio" name="metode" value="GoPay" id="gopay">
        <label for="gopay" class="payment-logo">
          <img src="https://upload.wikimedia.org/wikipedia/commons/8/8c/Gopay_logo.svg" alt="GoPay">
          <span>GoPay / GoPay Later</span>
        </label>
      </div>

      <div class="payment-method">
        <input type="radio" name="metode" value="QRIS" id="qris">
        <label for="qris" class="payment-logo">
          <img src="https://upload.wikimedia.org/wikipedia/commons/8/8e/QRIS_logo.svg" alt="QRIS">
          <span>QRIS (Dana, OVO, LinkAja)</span>
        </label>
      </div>

      <div class="text-center mt-4 mb-5">
        <small class="text-muted">Powered by</small><br>
        <img src="https://upload.wikimedia.org/wikipedia/commons/1/1e/Midtrans_logo.svg" alt="Midtrans" style="max-height:30px;">
      </div>

      <button type="submit" class="btn btn-confirm">Konfirmasi</button>
    </form>
  </div>

  <script>
    let timeLeft = 24 * 60 * 60;
    const countdownElement = document.getElementById("countdown");

    function updateCountdown() {
      let hours = Math.floor(timeLeft / 3600);
      let minutes = Math.floor((timeLeft % 3600) / 60);
      let seconds = timeLeft % 60;

      countdownElement.textContent =
        "Pilih dalam " +
        String(hours).padStart(2, "0") + ":" +
        String(minutes).padStart(2, "0") + ":" +
        String(seconds).padStart(2, "0");

      if (timeLeft <= 0) {
        countdownElement.textContent = "Waktu pembayaran habis!";
        document.querySelector(".btn-confirm").disabled = true;
        clearInterval(timer);
      }
      timeLeft--;
    }

    let timer = setInterval(updateCountdown, 1000);
    updateCountdown();

    function goBack() {
      window.location.href = "konfirmasi_donasi.php";
    }
  </script>
</body>
</html>
