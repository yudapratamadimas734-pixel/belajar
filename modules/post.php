<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../modules/Post.php';
require_once __DIR__ . '/../config/database.php';

$conn = getDBConnection();

$kategori_id = $_GET['kategori'] ?? null;

// Ambil nama kategori dari tabel kategori berdasarkan ID
if ($kategori_id) {
    $stmtKategori = $conn->prepare("SELECT nama_kategori FROM kategori WHERE id = ?");
    $stmtKategori->bind_param("i", $kategori_id);
    $stmtKategori->execute();
    $resultKategori = $stmtKategori->get_result();
    $kategoriData = $resultKategori->fetch_assoc();
    $namaKategori = $kategoriData['nama_kategori'] ?? null;
    $stmtKategori->close();
}

// Kalau kategori dipilih, ambil berdasarkan nama kategori (bukan id)
if (!empty($namaKategori)) {
    $stmt = $conn->prepare("
        SELECT p.*, k.nama_kategori, u.nama_lengkap AS pembuat
        FROM posts p
        LEFT JOIN kategori k ON p.kategori = k.nama_kategori
        LEFT JOIN users u ON p.created_by = u.id
        WHERE p.kategori = ?
        ORDER BY p.id DESC
    ");
    $stmt->bind_param("s", $namaKategori);
    $stmt->execute();
    $result = $stmt->get_result();
    $posts = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    // Kalau gak ada kategori yang dipilih, tampilkan semua post
    $posts = getPosts();
}

$conn->close();
?>
