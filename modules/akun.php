<?php
session_start();
require_once __DIR__ . '/../config/database.php';
$conn = getDBConnection();

// Cek login
if (!isset($_SESSION['user_id'])) {
  header("Location: ../login.php");
  exit;
}

$id_user = $_SESSION['user_id'];

// Ambil data user (tanpa kolom foto)
$sql = "SELECT id, nama_lengkap, email, tanggal_lahir, bio FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
  die("Query gagal disiapkan: " . $conn->error);
}
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>KitaBantu - Akun</title>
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
      background-color: #fff;
      border-radius: 30px 30px 0 0;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      padding-bottom: 80px;
    }
    .akun-saya {
      background-color: #f78da7;
      padding: 12px;
      text-align: center;
      color: white;
      font-weight: bold;
      font-size: 16px;
    }
    .header {
      background: linear-gradient(135deg, #f78da7, #ff9eb3);
      text-align: center;
      padding: 30px 20px 20px 20px;
      color: white;
      position: relative;
    }
    .avatar {
      font-size: 60px;
      background: white;
      color: #f78da7;
      width: 90px;
      height: 90px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 10px;
    }
    .header h5 { font-weight: bold; margin-bottom: 5px; }
    .btn-edit { 
      background-color: white; 
      color: #f78da7; 
      border: none; 
      border-radius: 20px; 
      padding: 5px 15px; 
      font-size: 13px; 
      font-weight: 500; 
      text-decoration: none;
    }
    .menu-list { 
      margin: 20px 0; 
      background: white; 
      border-radius: 15px; 
      overflow: hidden; 
      box-shadow: 0 2px 6px rgba(0,0,0,0.05); 
    }
    .menu-item { 
      display: flex; 
      align-items: center; 
      justify-content: space-between; 
      padding: 14px 18px; 
      text-decoration: none; 
      color: #333; 
      border-bottom: 1px solid #f1f1f1; 
    }
    .menu-item:last-child { border-bottom: none; }
    .menu-left { display: flex; align-items: center; }
    .menu-left i { color: #f78da7; font-size: 18px; margin-right: 12px; }
    .menu-text { font-size: 15px; font-weight: 500; }
    .menu-right i { color: #bbb; font-size: 16px; }
    .illustration img { width: 100%; height: 180px; object-fit: cover; display: block; margin: 0; }
    .app-info { text-align: center; font-size: 12px; color: #aaa; margin-bottom: 80px; }
    .nav-bottom-wrapper { 
      position: fixed; bottom: 0; left: 0; right: 0; 
      max-width: 400px; margin: 0 auto; 
      background-color: white; 
      border-top: 1px solid #ccc; 
      border-radius: 20px 20px 0 0; 
      box-shadow: 0 -2px 6px rgba(0,0,0,0.05); 
    }
    .nav-bottom { display: flex; justify-content: space-around; padding: 10px 0; }
    .nav-bottom a { text-align: center; color: #888; font-size: 14px; text-decoration: none; }
    .nav-bottom a.active { color: #f78da7; font-weight: bold; }
  </style>
</head>
<body>

  <div class="main-container mt-3">
    <div class="akun-saya">Akun Saya</div>

    <div class="header">
      <div class="avatar"><i class="bi bi-person-fill"></i></div>
      <h5><?= htmlspecialchars($user['nama_lengkap'] ?? 'Pengguna') ?></h5>
      <div style="font-size:13px; color:white;">
        <?= htmlspecialchars($user['email'] ?? '-') ?><br>
        <?= htmlspecialchars($user['tanggal_lahir'] ?? '-') ?><br>
        <?= htmlspecialchars($user['bio'] ?? '-') ?>
      </div>

      <a href="edit.php" class="btn-edit">
        <i class="bi bi-pencil-square"></i> Edit Profil
      </a>
    </div>

    <div class="menu-list mx-3">
      <a href="../modules/ubahkatasandi.php" class="menu-item">
        <div class="menu-left">
          <i class="bi bi-shield-lock-fill"></i>
          <div class="menu-text">Ubah Kata Sandi</div>
        </div>
        <div class="menu-right"><i class="bi bi-chevron-right"></i></div>
      </a>
      <a href="../modules/pusatbantuan.php" class="menu-item">
        <div class="menu-left">
          <i class="bi bi-question-circle-fill"></i>
          <div class="menu-text">Frequently Asked Questions</div>
        </div>
        <div class="menu-right"><i class="bi bi-chevron-right"></i></div>
      </a>
      <a href="../modules/syaratdanketentuan.php" class="menu-item">
        <div class="menu-left">
          <i class="bi bi-file-earmark-text-fill"></i>
          <div class="menu-text">Syarat & Ketentuan</div>
        </div>
        <div class="menu-right"><i class="bi bi-chevron-right"></i></div>
      </a>
      <a href="../modules/tentangkitabantu.php" class="menu-item">
        <div class="menu-left">
          <i class="bi bi-info-circle-fill"></i>
          <div class="menu-text">Tentang Kita Bantu</div>
        </div>
        <div class="menu-right"><i class="bi bi-chevron-right"></i></div>
      </a> 
    </div>

    <div class="illustration">
      <img src="image/1.png" alt="baner">
    </div>

    <div class="app-info">KitaBantu v1.0</div>
  </div>

  <div class="nav-bottom-wrapper">
    <div class="nav-bottom">
      <a href="../modules/dashboard.php"><i class="bi bi-house-door"></i><br>Home</a>
      <a href="../modules/riwayat.php"><i class="bi bi-clock-history"></i><br>Riwayat</a>
      <a href="../modules/akun.php" class="active"><i class="bi bi-person-fill"></i><br>Akun</a>
    </div>
  </div>

</body>
</html>
