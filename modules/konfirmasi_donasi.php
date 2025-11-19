<?php
session_start();
include __DIR__ . '/../config/database.php';

$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['jumlah'])) {
    $jumlah = $_POST['jumlah'];
    $jumlahBersih = preg_replace('/[^0-9]/', '', $jumlah);
    $_SESSION['donasiAmount'] = (int)$jumlahBersih;
}

$amount = isset($_SESSION['donasiAmount']) ? $_SESSION['donasiAmount'] : 50000;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Konfirmasi Donasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: #f5f5f5; font-family: "Poppins", sans-serif; }
        .wrapper { background: #fff; max-width: 420px; margin: 20px auto; padding: 20px; border-radius: 12px; }
        .donasi-box { background: #f78c8c; color: white; border-radius: 12px; padding: 15px; text-align: center; font-size: 18px; font-weight: bold; margin-bottom: 20px; }
        .form-control { border-radius: 12px; margin-bottom: 15px; }
        .btn-konfirmasi { background: #f78c8c; color: white; border-radius: 30px; padding: 12px; font-weight: 600; width: 100%; border: none; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="donasi-box">
            Donasi Sebesar <br />
            <span id="donasiValue"><?= 'Rp' . number_format($amount, 0, ',', '.') ?></span>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <form method="POST" action="proses_donasi.php">
            <input type="hidden" name="jumlah" value="<?= $amount ?>" />
            <label class="form-label">Nama</label>
            <input type="text" class="form-control" name="nama" id="nama" required />

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="anonim" name="anonim" />
                <label class="form-check-label" for="anonim">Sembunyikan Anonim</label>
            </div>

            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" id="email" required />

            <label class="form-label">No Whatsapp</label>
            <input type="text" class="form-control" name="no_wa" id="no_wa" required />

            <label class="form-label">Doa</label>
            <textarea class="form-control" name="doa" id="doa" rows="3"></textarea>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="terms" required />
                <label class="form-check-label" for="terms">Menyetujui Syarat & Ketentuan</label>
            </div>

            <button type="submit" class="btn-konfirmasi">Konfirmasi</button>
        </form>
    </div>

    <script>
        document.getElementById("anonim").addEventListener("change", function () {
            const namaInput = document.getElementById("nama");
            if (this.checked) {
                namaInput.value = "Hamba Allah";
                namaInput.readOnly = true;
            } else {
                namaInput.value = "";
                namaInput.readOnly = false;
            }
        });
    </script>
</body>
</html>
