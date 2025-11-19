<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../modules/login.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $conn = getDBConnection();

    $stmt = $conn->prepare("SELECT id, nama_lengkap, email, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($userId, $namaLengkap, $userEmail, $hashedPassword);
        $stmt->fetch();

        if (password_verify($password, $hashedPassword)) {
            $_SESSION['user_id'] = $userId;
            $_SESSION['email'] = $userEmail;
            $_SESSION['nama_lengkap'] = $namaLengkap;

            header("Location: ../modules/dashboard.php");
            exit;
        } else {
            $error = "Password salah.";
        }
    } else {
        $error = "Email tidak ditemukan.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <style>
    body { margin: 0; font-family: Arial, sans-serif; background: #f9f9f9; max-width: 420px; margin: 0 auto; }
    header.topbar { background: #ff8a92; padding: 14px; text-align: center; color: #fff; font-size: 18px; font-weight: bold; }
    .form { background: #fff; padding: 24px; }
    .form .helper { margin-bottom: 16px; font-size: 14px; font-weight: 600; color: #333; }
    .input { width: 100%; padding: 12px; margin-bottom: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; }
    .btn { display: block; text-align: center; padding: 12px; border-radius: 8px; font-weight: bold; text-decoration: none; font-size: 14px; }
    .btn.block { width: 100%; }
    .btn.mt12 { margin-top: 12px; }
    .btn.mt8 { margin-top: 8px; }
    .btn.primary { background: #ff8a92; color: #fff; }
    .btn.outline { border: 1px solid #ddd; background: #fff; color: #333; }
    .row { display: flex; justify-content: space-between; margin-top: 12px; font-size: 13px; }
    .row a { color: #ff8a92; text-decoration: none; }
  </style>
</head>
<body>
  <header class="topbar">Login</header>

  <div class="form">
    <?php if (isset($error)): ?>
      <p style="color: red; font-size: 14px;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
      <p class="helper">Silahkan Masukan Email dan Password Kamu disini</p>
      <input class="input" type="email" name="email" placeholder="Email" required>
      <input class="input" type="password" name="password" placeholder="Password" required>
      <button type="submit" class="btn block primary mt12">Masuk Sekarang</button>
    </form>

    <a class="btn block outline mt8" href="#">Sign With Google</a>

    <div class="row">
      <a href="#">Lupa Kata Sandi?</a>
      <a href="../modules/daftar.php">Daftar Disini</a>
    </div>
  </div>
</body>
</html>
