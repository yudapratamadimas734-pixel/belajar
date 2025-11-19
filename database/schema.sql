CREATE DATABASE IF NOT EXISTS donasi_app;
USE donasi_app;

-- ========================
-- TABEL USER
-- ========================
CREATE TABLE users (
    id INT(20) AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(200),
    email VARCHAR(150) UNIQUE,
    password VARCHAR(250),
    tanggal_lahir DATE,
    bio TEXT,
    file_foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ========================
-- TABEL KATEGORI
-- ========================
CREATE TABLE kategori (
    id INT(20) AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(200),
    icon VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ========================
-- TABEL POST
-- ========================
CREATE TABLE posts (
    id INT(20) AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(250) NOT NULL,
    slug VARCHAR(250) UNIQUE NOT NULL,
    nominal DECIMAL(15,2) DEFAULT 0,
    deskripsi TEXT,
    foto VARCHAR(255),
    tanggal DATE,
    status ENUM('aktif','nonaktif','pending') DEFAULT 'aktif',
    kategori_id INT NULL,
    created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);


-- ========================
-- TABEL DONASI
-- ========================
CREATE TABLE donasi (
    id INT(20) AUTO_INCREMENT PRIMARY KEY,
    nama_donatur VARCHAR(150) NOT NULL,
    jumlah DECIMAL(15,2) NOT NULL,
    tanggal_donasi DATETIME NOT NULL,
    doa TEXT,
    no_wa VARCHAR(20),
    email VARCHAR(150),
    metode_pembayaran VARCHAR(50),
    status ENUM('pending','success','failed') DEFAULT 'pending',
    id_order VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);
