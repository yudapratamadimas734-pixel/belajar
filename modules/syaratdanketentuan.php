<?php
require_once __DIR__ . '/../modules/syaratdanketentuan.php';
?>


<!DOCTYPE html> 
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>KitaBantu - Syarat dan Ketentuan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    body {
      background-color: #f2f2f2;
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

    /* ====== Header ====== */
    .header {
      background: #f78da7;
      padding: 14px 16px;
      text-align: left;
      color: white;
      font-weight: 600;
      font-size: 15px;
      display: flex;
      align-items: center;
    }
    .header i {
      font-size: 18px;
      margin-right: 8px;
      cursor: pointer; /* menunjukkan bisa diklik */
      transition: transform 0.2s;
    }
    .header i:hover {
      transform: scale(1.2);
    }

    /* ====== Content Section ====== */
    .content-section {
      flex: 1;
      padding: 30px 20px; /* sesuaikan padding agar nyaman di mobile */
      overflow-y: auto;
    }
    .content-section h5 {
      font-weight: 600;
      margin-bottom: 20px;
      font-size: 16px;
      color: #333;
    }
    .content-section p {
      font-size: 14px;
      color: #444;
      line-height: 1.7;
      margin-bottom: 18px;
      text-align: justify;
    }
  </style>
</head>
<body>

  <div class="main-container">
    <!-- Header -->
    <div class="header">
      <i class="bi bi-arrow-left" onclick="goBack()"></i>
      <span>Syarat dan Ketentuan</span>
    </div>

    <!-- Content -->
    <div class="content-section">
      <h5>Syarat dan Ketentuan KitaBantu</h5>
      <p>Hi! donatur, selamat datang di platform KitaBantu</p>

      <p>
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed mattis nibh vel erat convallis tincidunt. 
        Etiam vel erat sed turpis porttitor ullamcorper ac eu mauris. Proin venenatis feugiat enim ut ultrices. 
        Cras mattis bibendum ultricies. Morbi eu ex metus. Sed tempor rhoncus nisi vel maximus. 
        Donec magna ipsum, varius id arcu in, vestibulum ultrices felis. Nam sit amet rhoncus lorem. 
        Sed venenatis odio sed lacinia iaculis.
      </p>

      <p>
        Fusce a luctus nunc. Sed aliquam magna sit amet metus feugiat, non maximus purus venenatis. 
        Proin vulputate tincidunt dignissim. Ut laoreet, dui eget pellentesque dignissim, arcu elit lacinia mi, 
        nec blandit elit dolor a augue. Etiam eget dui aliquam, placerat nunc pellentesque, porttitor quam. 
        Quisque id porttitor turpis. Proin imperdiet mauris dui, vehicula sodales dui tincidunt eu.
      </p>
    </div>
  </div>

  <script>
    // Fungsi tombol back
    function goBack() {
      window.history.back(); // kembali ke halaman sebelumnya
    }
  </script>

</body>
</html>
