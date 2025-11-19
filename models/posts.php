<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Ambil semua data post (dengan join kategori & user)
 */
function getPosts() {
    $conn = getDBConnection();
    $sql = "SELECT 
                p.id,
                p.judul,
                p.nominal,
                p.deskripsi,
                p.foto,
                p.tanggal,
                p.status,
                p.slug,
                u.nama_lengkap AS pembuat,
                k.nama_kategori
            FROM posts p
            LEFT JOIN users u ON p.created_by = u.id
            LEFT JOIN kategori k ON p.kategori_id = k.id
            ORDER BY p.id DESC";
    $result = $conn->query($sql);

    $posts = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $posts[] = $row;
        }
    }
    $conn->close();
    return $posts;
}

/**
 * Ambil 1 data post berdasarkan slug
 */
function getPostBySlug($slug) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("
        SELECT p.*, u.nama_lengkap AS pembuat, k.nama_kategori 
        FROM posts p
        LEFT JOIN users u ON p.created_by = u.id
        LEFT JOIN kategori k ON p.kategori_id = k.id
        WHERE p.slug = ?
    ");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $result = $stmt->get_result();
    $post = $result->fetch_assoc() ?? null;
    $stmt->close();
    $conn->close();
    return $post;
}
?>
