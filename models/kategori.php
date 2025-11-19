<?php
require_once __DIR__ . '/../config/database.php';

function getKategori($slug = null) {
    $conn = getDBConnection();

    if ($slug) {
        // Ambil kategori berdasarkan slug
        $stmt = $conn->prepare("SELECT id, nama_kategori AS nama, slug, icon FROM kategori WHERE slug = ?");
        $stmt->bind_param("s", $slug);
        $stmt->execute();
        $result = $stmt->get_result();
        $kategori = $result->fetch_assoc();
        $stmt->close();
    } else {
        // Ambil semua kategori
        $sql = "SELECT id, nama_kategori AS nama, slug, icon FROM kategori ORDER BY id DESC";
        $result = $conn->query($sql);
        $kategori = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $kategori[] = $row;
            }
        }
    }

    $conn->close();
    return $kategori;
}

/** Alias agar kode lama tetep jalan */
function getAllKategori() {
    return getKategori();
}
?>
