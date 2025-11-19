<?php session_start();
require_once __DIR__ . '/../models/Donasi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Donasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body { background: #f8f8f8; font-family: 'Arial', sans-serif; padding-bottom: 80px; }
    .main-container { max-width: 400px; margin: 0 auto; background: #fff; min-height: 100vh; display: flex; flex-direction: column; }
    .header { background-color: #fe9aa0; color: white; padding: 12px 16px; position: relative; text-align: center; font-weight: 700; font-size: 17px; }
    .header a { color: white; font-weight: 500; text-decoration: none; position: absolute; left: 16px; top: 50%; transform: translateY(-50%); cursor: pointer; }
    .donation-option { border: 1px solid #ddd; border-radius: 10px; padding: 12px 15px; margin-bottom: 10px; display: flex; align-items: center; background: #ffffff; cursor: pointer; user-select: none; }
    .donation-option:hover { background: #ffe4ec; }
    .donation-option.active { border: 2px solid #ff9fb3; background: #ffe4ec; }
    .donation-option i { color: #ff9fb3; margin-right: 10px; font-size: 18px; }
    .donation-input { background: #f7f7f7; border: none; border-radius: 10px; text-align: center; font-size: 20px; font-weight: bold; padding: 12px; margin-top: 5px; }
    .btn-donate { background-color: #ff9fb3; border: none; border-radius: 50px; padding: 12px; font-weight: 600; font-size: 16px; }
  </style>
</head>
<body>
  <div class="header">
    <a id="btnBack"><i class="bi bi-arrow-left"></i></a>
    <span>Donasi</span>
  </div>

  <div class="main-container p-3">
    <h6 class="fw-semibold mb-3">Berapa Donasi Yang Akan Kamu Berikan?</h6>

    <div class="donation-option" data-amount="30000"><i class="bi bi-heart-fill"></i> Rp30.000</div>
    <div class="donation-option" data-amount="50000"><i class="bi bi-heart-fill"></i> Rp50.000</div>
    <div class="donation-option" data-amount="80000"><i class="bi bi-heart-fill"></i> Rp80.000</div>
    <div class="donation-option" data-amount="100000"><i class="bi bi-heart-fill"></i> Rp100.000</div>

    <p class="text-center text-muted mt-3 mb-2" style="font-size: 14px;">Atau Masukan Jumlah Yang Diinginkan</p>

    <form id="donationForm" action="konfirmasi_donasi.php" method="POST" onsubmit="return validateDonation()">
      <input type="text" class="form-control donation-input" id="donationAmount" name="jumlah" placeholder="Rp0" required autocomplete="off" />
      <div class="d-grid mt-4">
        <button type="submit" class="btn btn-donate text-white"><i class="bi bi-send me-1"></i>Kirim Donasi</button>
      </div>
    </form>
  </div>

  <script>
    const donationOptions = document.querySelectorAll('.donation-option');
    const donationInput = document.getElementById('donationAmount');
    const btnBack = document.getElementById('btnBack');

    // Fungsi format angka ke "Rpxx.xxx"
    function formatRupiah(angka) {
      let numberString = angka.toString().replace(/[^,\d]/g, '');
      let split = numberString.split(',');
      let sisa = split[0].length % 3;
      let rupiah = split[0].substr(0, sisa);
      let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

      if (ribuan) {
        let separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
      }

      rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
      return rupiah ? 'Rp' + rupiah : 'Rp0';
    }

    // Fungsi bersihkan format "Rp" dan titik jadi angka murni
    function cleanRupiah(formatted) {
      return formatted.replace(/[^0-9]/g, '');
    }

    // Pas klik pilihan nominal
    donationOptions.forEach(option => {
      option.addEventListener('click', () => {
        donationOptions.forEach(opt => opt.classList.remove('active'));
        option.classList.add('active');
        const amount = option.getAttribute('data-amount');
        donationInput.value = formatRupiah(amount);
      });
    });

    // Format saat input manual
    donationInput.addEventListener('input', (e) => {
      donationOptions.forEach(opt => opt.classList.remove('active'));
      let cursorPosition = donationInput.selectionStart;
      let originalLength = donationInput.value.length;

      let angka = cleanRupiah(donationInput.value);
      if (angka === '') angka = '0';

      donationInput.value = formatRupiah(angka);

      let newLength = donationInput.value.length;
      cursorPosition = cursorPosition + (newLength - originalLength);
      donationInput.setSelectionRange(cursorPosition, cursorPosition);
    });

    // Validasi sebelum submit
    function validateDonation() {
      let angka = cleanRupiah(donationInput.value);
      if (!angka || Number(angka) < 10000) {
        alert('Minimal donasi adalah Rp10.000');
        return false;
      }
      return true;
    }

    // Handle tombol kembali
    btnBack.addEventListener('click', () => {
      if (document.referrer) {
        window.history.back();
      } else {
        window.location.href = '/'; // arahkan ke homepage jika tidak ada halaman sebelumnya
      }
    });
  </script>
</body>
</html>
