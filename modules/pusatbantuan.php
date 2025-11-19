<?php
require_once __DIR__ . '/../modules/pusatbantuan.php';
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>KitaBantu - Pusat Bantuan</title>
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

    /* Header */
    .header {
      background: #f78da7;
      padding: 14px 16px;
      text-align: left;
      color: white;
      font-weight: 600;
      font-size: 15px;
      display: flex;
      align-items: center;
      cursor: pointer;
    }
    .header i {
      font-size: 18px;
      margin-right: 8px;
    }

    /* FAQ */
    .faq-section {
      flex: 1;
      padding: 20px 20px 100px;
      overflow-y: auto;
    }

    .faq-section h6 {
      font-weight: 600;
      margin-bottom: 15px;
      font-size: 15px;
      color: #333;
    }

    .faq-item {
      border-bottom: 1px solid #e9ecef;
      padding: 12px 0;
    }
    .faq-item:last-child {
      border-bottom: none;
    }
    .faq-question {
      text-decoration: none;
      color: #212529;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 14px;
      cursor: pointer;
    }
    .faq-question:hover {
      color: #f78c8c;
    }
    .faq-answer {
      font-size: 13px;
      color: #666;
      margin-top: 6px;
      display: none;
      animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }

    /* Footer button */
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
      transition: background-color 0.2s;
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
      <i class="bi bi-arrow-left"></i><span>Pusat Bantuan</span>
    </div>

    <!-- FAQ -->
    <div class="faq-section">
      <h6>Hi! ada yang bisa kami bantu?</h6>

      <div class="faq-item">
        <div class="faq-question">
          <span>Apa yang harus dilakukan ketika lupa kata sandi</span>
          <i class="bi bi-chevron-down"></i>
        </div>
        <div class="faq-answer">Silakan gunakan fitur "Lupa Kata Sandi" di halaman login untuk reset password.</div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span>Apakah donasi saya bisa di refund</span>
          <i class="bi bi-chevron-down"></i>
        </div>
        <div class="faq-answer">Mohon maaf, donasi yang sudah masuk tidak bisa di-refund sesuai kebijakan kami.</div>
      </div>

      <div class="faq-item">
        <div class="faq-question">
          <span>Apakah saya wajib konfirmasi setelah transfer donasi</span>
          <i class="bi bi-chevron-down"></i>
        </div>
        <div class="faq-answer">Ya, silakan konfirmasi agar donasi segera diproses dan diverifikasi.</div>
      </div>

      <div class="faq-item">
        <div class="faq-question fw-bold">
          <span>Apakah donasi saya tersalurkan 100% ?</span>
          <i class="bi bi-chevron-down"></i>
        </div>
        <div class="faq-answer">Ya, donasi anda akan disalurkan 100% tanpa potongan apapun.</div>
      </div>
    </div>

    <!-- Tombol -->
    <div class="footer-btn">
      <button class="btn-confirm" data-bs-toggle="modal" data-bs-target="#confirmModal">Konfirmasi</button>
    </div>
  </div>

  <!-- Modal Konfirmasi -->
  <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 15px;">
        <div class="modal-header bg-light">
          <h5 class="modal-title"><i class="bi bi-check-circle-fill text-success"></i> Konfirmasi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          Terima kasih! Donasi Anda akan segera kami proses.  
          Apakah Anda ingin melanjutkan ke halaman konfirmasi detail?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
          <button type="button" class="btn btn-primary btn-sm" onclick="goToPage()">Ya, Lanjutkan</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Script Bootstrap + Custom -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Back button
    function goBack() {
      window.history.back();
    }

    // Accordion FAQ
    document.querySelectorAll(".faq-question").forEach(item => {
      item.addEventListener("click", () => {
        let answer = item.nextElementSibling;
        let icon = item.querySelector("i");

        if (answer.style.display === "block") {
          answer.style.display = "none";
          icon.classList.remove("bi-chevron-up");
          icon.classList.add("bi-chevron-down");
        } else {
          // Tutup semua dulu
          document.querySelectorAll(".faq-answer").forEach(ans => ans.style.display = "none");
          document.querySelectorAll(".faq-question i").forEach(ic => {
            ic.classList.remove("bi-chevron-up");
            ic.classList.add("bi-chevron-down");
          });
          // Buka yg diklik
          answer.style.display = "block";
          icon.classList.remove("bi-chevron-down");
          icon.classList.add("bi-chevron-up");
        }
      });
    });

    // Aksi tombol modal
    function goToPage() {
      window.location.href = "jikabelumlogin.html"; // ubah ke halaman tujuan
    }
  </script>

</body>
</html>
