<?php
require_once __DIR__ . '/../config/database.php';
session_start();

// === PROSES UBAH KATA SANDI ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDBConnection();

    $old = $_POST['old_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    // ID user aktif (sementara default 1 kalau belum ada sistem login)
    $user_id = $_SESSION['user_id'] ?? 1;

    // Ambil password lama dari database
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if (!$result) {
        echo "<script>alert('Akun tidak ditemukan!'); window.history.back();</script>";
        exit;
    }

    // Verifikasi password lama
    if (!password_verify($old, $result['password'])) {
        echo "<script>alert('Kata sandi lama salah!'); window.history.back();</script>";
        exit;
    }

    // Validasi konfirmasi password
    if ($new !== $confirm) {
        echo "<script>alert('Konfirmasi kata sandi tidak cocok!'); window.history.back();</script>";
        exit;
    }

    // Hash password baru
    $hashedPassword = password_hash($new, PASSWORD_DEFAULT);

    // Update ke database
    $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $update->bind_param("si", $hashedPassword, $user_id);

    if ($update->execute()) {
        echo "<script>alert('Kata sandi berhasil diubah!'); window.location.href='../modules/akun.php';</script>";
        exit;
    } else {
        echo "<script>alert('Terjadi kesalahan saat menyimpan!'); window.history.back();</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>KitaBantu - Ubah Kata Sandi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    body {
      background-color: #f8f9fa;
      margin: 0;
      font-family: "Poppins", sans-serif;
    }

    .main-container {
      max-width: 400px;
      margin: auto;
      background: #fff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      position: relative;
    }

    /* Header */
    .header {
      background: #f78da7;
      padding: 12px;
      text-align: left;
      color: white;
      font-weight: 500;
      font-size: 15px;
      display: flex;
      align-items: center;
      cursor: pointer;
    }
    .header i {
      font-size: 18px;
      margin-right: 8px;
    }

    /* Form Section */
    .form-section {
      flex: 1;
      padding: 30px 20px 100px;
      overflow-y: auto;
    }

    .form-section h6 {
      font-weight: 600;
      margin-bottom: 20px;
      font-size: 14px;
      color: #333;
    }

    .form-control {
      border-radius: 8px;
      padding: 10px 40px 10px 12px;
      font-size: 14px;
    }

    .input-group-text {
      background: none;
      border: none;
      cursor: pointer;
    }

    /* Tombol Konfirmasi */
    .footer-btn {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      max-width: 400px;
      margin: auto;
      padding: 15px 20px;
      background: #fff;
      box-shadow: 0 -2px 6px rgba(0,0,0,0.05);
    }

    .btn-confirm {
      display: block;
      width: 100%;
      background-color: #f78da7;
      color: white;
      border: none;
      border-radius: 25px;
      padding: 12px;
      font-size: 15px;
      font-weight: 500;
      box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }
    .btn-confirm:hover {
      background-color: #f45b82;
    }
  </style>
</head>
<body>

  <div class="main-container">
    <!-- Header -->
    <div class="header" onclick="goBack()">
      <i class="bi bi-arrow-left"></i><span>Ubah Kata Sandi</span>
    </div>

    <!-- Form Ubah Password -->
    <div class="form-section">
      <h6>Masukan kata sandi lama dan kata sandi baru akun kamu</h6>
      <form id="passwordForm" method="POST">
        <div class="mb-3 input-group">
          <input type="password" class="form-control" placeholder="Kata Sandi Lama" id="oldPassword" name="old_password" required>
          <span class="input-group-text" onclick="togglePassword('oldPassword', this)">
            <i class="bi bi-eye-slash"></i>
          </span>
        </div>

        <div class="mb-3 input-group">
          <input type="password" class="form-control" placeholder="Kata Sandi Baru" id="newPassword" name="new_password" required>
          <span class="input-group-text" onclick="togglePassword('newPassword', this)">
            <i class="bi bi-eye-slash"></i>
          </span>
        </div>

        <div class="mb-3 input-group">
          <input type="password" class="form-control" placeholder="Konfirmasi Kata Sandi Baru" id="confirmPassword" name="confirm_password" required>
          <span class="input-group-text" onclick="togglePassword('confirmPassword', this)">
            <i class="bi bi-eye-slash"></i>
          </span>
        </div>
      </form>
    </div>

    <!-- Tombol Konfirmasi -->
    <div class="footer-btn">
      <button type="submit" form="passwordForm" class="btn-confirm">Konfirmasi</button>
    </div>
  </div>

  <script>
    function togglePassword(inputId, el) {
      const input = document.getElementById(inputId);
      const icon = el.querySelector("i");

      if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
      } else {
        input.type = "password";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
      }
    }

    function goBack() {
      if (document.referrer !== "") {
        window.history.back();
      } else {
        window.location.href = "../modules/akun.php";
      }
    }
  </script>

</body>
</html>
