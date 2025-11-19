<?php
session_start();
include __DIR__ . '/../config/database.php';

$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: konfirmasi_donasi.php");
    exit;
}

$nama_donatur = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$email        = isset($_POST['email']) ? trim($_POST['email']) : '';
$no_wa        = isset($_POST['no_wa']) ? trim($_POST['no_wa']) : '';
$doa          = isset($_POST['doa']) ? trim($_POST['doa']) : '';
$jumlah       = isset($_POST['jumlah']) ? (float) $_POST['jumlah'] : 0.0;

if ($jumlah <= 0 || empty($nama_donatur) || empty($email) || empty($no_wa)) {
    $_SESSION['error'] = "Data tidak lengkap atau tidak valid.";
    header("Location: konfirmasi_donasi.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Email tidak valid.";
    header("Location: konfirmasi_donasi.php");
    exit;
}

if (!preg_match('/^\+?[0-9]{6,15}$/', $no_wa)) {
    $_SESSION['error'] = "Nomor WhatsApp tidak valid.";
    header("Location: konfirmasi_donasi.php");
    exit;
}

$metode = 'Transfer Bank';
$id_order = 'ORD' . time() . rand(100, 999);
$status = 'pending';

// Jika user tidak login, buat null supaya bisa masuk ke database
$created_by = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

$sql = "INSERT INTO donasi 
    (nama_donatur, jumlah, tanggal_donasi, doa, no_wa, email, metode_pembayaran, status, id_order, created_at, updated_at, created_by)
    VALUES (?, ?, NOW(), ?, ?, ?, ?, ?, ?, NOW(), NOW(), ?)";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Prepare failed: " . $conn->error);
}

// Binding parameter, gunakan null jika created_by null
if ($created_by === null) {
    $created_by_param = null; // mysqli akan menganggapnya NULL
} else {
    $created_by_param = $created_by;
}

// bind_param tetap menggunakan i untuk created_by
$stmt->bind_param(
    "sdssssssi",
    $nama_donatur,
    $jumlah,
    $doa,
    $no_wa,
    $email,
    $metode,
    $status,
    $id_order,
    $created_by_param
);

if ($stmt->execute()) {
    $_SESSION['donasiAmount'] = $jumlah;
    $_SESSION['donasiId'] = $stmt->insert_id;

    $stmt->close();
    $conn->close();

    header("Location: pembayaran.php");
    exit;
} else {
    $error = htmlspecialchars($stmt->error);
    $stmt->close();
    $conn->close();
    die("<h1>Gagal menyimpan data donasi</h1><p>Error: $error</p>");
}
?>
