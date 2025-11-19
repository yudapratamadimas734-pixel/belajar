<?php
require_once __DIR__ . '/../config/database.php';
session_start();

// === Ambil koneksi ===
$conn = getDBConnection();

// === Ambil ID user dari session ===
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$id_user = $_SESSION['user_id'];

// === Ambil data user ===
$sql = "SELECT * FROM users WHERE id = $id_user";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

// === Jika form disubmit ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $conn->real_escape_string($_POST['nama_lengkap']);
    $email = $conn->real_escape_string($_POST['email']);
    $tgl = $conn->real_escape_string($_POST['tgl']);
    $bio = $conn->real_escape_string($_POST['bio']);

    // === ambil data foto lama
    $foto = $user['file_foto'] ?? null;

    // === upload foto baru jika ada
    if (!empty($_FILES['foto']['name'])) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir);
        $fileName = time() . "_" . basename($_FILES['foto']['name']);
        $targetFile = $targetDir . $fileName;
        move_uploaded_file($_FILES['foto']['tmp_name'], $targetFile);
        $foto = "uploads/" . $fileName;
    }

    // === Update data user ke database
    $update = "UPDATE users 
               SET nama_lengkap='$nama', 
                   email='$email', 
                   tanggal_lahir='$tgl', 
                   bio='$bio', 
                   file_foto='$foto' 
               WHERE id=$id_user";

    if ($conn->query($update)) {
        // === Sinkronkan session agar halaman akun ikut berubah ===
        $_SESSION['username'] = $nama;
        $_SESSION['email'] = $email;
        $_SESSION['foto'] = $foto;
        $_SESSION['bio'] = $bio;

        header("Location: akun.php?success=1");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>KitaBantu - Edit Profil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body { background-color: #f8f9fa; margin: 0; font-family: "Poppins", sans-serif; }
    .main-container { max-width: 400px; margin: auto; background: #fff; overflow: hidden; }
    .header { background: #f78da7; padding: 12px; color: white; font-weight: 500; font-size: 15px; }
    .header i { font-size: 18px; margin-right: 8px; cursor:pointer; }
    .profile-top { background: linear-gradient(135deg, #f78da7, #ff9eb3); padding: 30px 20px 60px; text-align: center; position: relative; }
    .avatar { font-size: 50px; background: white; color: #f78da7; width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: auto; overflow: hidden; }
    .avatar img { width: 100%; height: 100%; object-fit: cover; }
    .upload-btn { position: absolute; bottom: 20px; right: 130px; background: white; color: #f78da7; border-radius: 50%; padding: 5px; cursor: pointer; font-size: 18px; border: none; }
    .profile-box { background: #fff; border-radius: 20px 20px 0 0; margin-top: -40px; padding: 20px; }
    .btn-save { width: 100%; background-color: #f78da7; color: white; border: none; border-radius: 25px; padding: 12px; font-weight: 500; margin-top: 10px; }
    .btn-save:hover { background-color: #f45b82; }
  </style>
</head>
<body>
  <div class="main-container">
    <div class="header">
      <i class="bi bi-arrow-left" onclick="goBack()"></i> Edit Profil
    </div>

    <div class="profile-top">
      <div class="avatar" id="avatarPreview">
        <?php if (!empty($user['file_foto'])): ?>
          <img src="../<?= htmlspecialchars($user['file_foto']) ?>" alt="Foto Profil">
        <?php else: ?>
          <i class="bi bi-person-fill"></i>
        <?php endif; ?>
      </div>
      <button class="upload-btn" onclick="document.getElementById('foto').click();">
        <i class="bi bi-camera-fill"></i>
      </button>
    </div>

    <div class="profile-box">
      <form method="POST" enctype="multipart/form-data">
        <input type="file" id="foto" name="foto" accept="image/*" style="display:none;">
        <div class="mb-3">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" class="form-control" name="nama_lengkap" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Tanggal Lahir</label>
          <input type="date" class="form-control" name="tgl" value="<?= htmlspecialchars($user['tanggal_lahir']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Bio Singkat</label>
          <textarea class="form-control" name="bio"><?= htmlspecialchars($user['bio']) ?></textarea>
        </div>
        <button type="submit" class="btn-save">Konfirmasi</button>
      </form>
    </div>
  </div>

  <script>
    function goBack(){ window.history.back(); }
  </script>
</body>
</html>
