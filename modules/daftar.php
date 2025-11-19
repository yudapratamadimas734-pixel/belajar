<?php
require_once __DIR__ . '/../config/database.php';
$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Validasi sederhana
    if ($nama_lengkap && $email && $password) {
        $stmt = $conn->prepare("INSERT INTO users (nama_lengkap, email, password) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sss", $nama_lengkap, $email, $hashed_password);
            if ($stmt->execute()) {
                header("Location: login.php?success=1");
                exit;
            } else {
                $error = "Gagal mendaftar. Coba lagi.";
            }
        } else {
            $error = "Query gagal disiapkan: " . $conn->error;
        }
    } else {
        $error = "Semua kolom wajib diisi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar - KitaBantu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f7f8fc; font-family: 'Poppins', sans-serif; }
    .container { max-width: 400px; margin-top: 60px; background: #fff; border-radius: 10px; padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    .btn-pink { background-color: #f78da7; color: white; font-weight: 600; border-radius: 10px; }
    .btn-pink:hover { background-color: #ff9eb3; color: white; }
    .form-control { border-radius: 10px; }
    .topbar { background-color: #f78da7; color: white; font-weight: bold; text-align: center; padding: 12px; font-size: 16px; }
    .google-btn { display: flex; align-items: center; justify-content: center; border: 1px solid #ccc; border-radius: 20px; padding: 10px; cursor: pointer; }
    .google-btn i { margin-right: 10px; }
    .text-center a { text-decoration: none; color: #f78da7; }
    .text-center a:hover { text-decoration: underline; }
  </style>
</head>
<body>

<div class="topbar">Daftar</div>

<div class="container">
  <h6 class="fw-bold text-center mb-3">Daftar untuk menjadi salah satu donatur di KitaBantu</h6>

  <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Lengkap" required>
    </div>
    <div class="mb-3">
      <input type="email" name="email" class="form-control" placeholder="Email" required>
    </div>
    <div class="mb-3">
      <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>

    <div class="text-end mb-3">
      <a href="lupakatasandi.php" style="font-size: 13px; color: #f78da7;">Lupa Kata Sandi?</a>
    </div>

    <div class="text-center mb-3">
      <p>Atau Lebih Cepat</p>
      <div class="google-btn">
        <i class="bi bi-google"></i> Sign With Google
      </div>
    </div>

    <button type="submit" class="btn btn-pink w-100">Daftar</button>

    <div class="text-center mt-3">
      <small>Sudah Punya Akun? <a href="login.php">Masuk Disini</a></small>
    </div>
  </form>
</div>

</body>
</html>
