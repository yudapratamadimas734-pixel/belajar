<?php
require_once __DIR__ . '/config/database.php';

// load semua models
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Kategori.php';
require_once __DIR__ . '/models/posts.php';
require_once __DIR__ . '/models/Donasi.php';
require_once __DIR__ . '/models/Bank.php';

$request = $_SERVER['REQUEST_URI'];
$request = parse_url($request, PHP_URL_PATH);

// Routing sederhana
switch ($request) {
    case '/':
    case '/index.php':
        require_once __DIR__ . '/includes/header.php';
        echo "<div class='container mt-4'><h2>Selamat datang di Aplikasi Kita Bantu</h2></div>";
        require_once __DIR__ . '/includes/footer.php';
        break;

    // Modul User
    case '/user':
    case '/user/index':
        require_once __DIR__ . '/modules/user.php';
        break;

    // Modul Kategori
    case '/kategori':
    case '/kategori/index':
        require_once __DIR__ . '/modules/kategori.php';
        break;

    // Modul Post
    case '/post':
    case '/post/index':
        require_once __DIR__ . '/modules/post.php';
        break;

    // Modul Donasi
    case '/donasi':
    case '/donasi/index':
        require_once __DIR__ . '/modules/donasi.php';
        break;

    // Modul Bank
    case '/bank':
    case '/bank/index':
        require_once __DIR__ . '/modules/bank.php';
        break;

    case '/login':
    case '/login/index':
        require_once __DIR__ . '/modules/login.php';
        break;

    case '/proses':
    case '/proses/index':
        require_once __DIR__ . '/modules/proses.php';
        break;

    case '/dashboard':
    case '/dashboard/index':
        require_once __DIR__ . '/modules/dashboard.php';
        break;

    case '/detail_post':
    case '/detail_post/index':
        require_once __DIR__ . '/modules/detail_post.php';
        break;

    case '/konfirmasi_donasi':
    case '/konfirmasi_donasi/index':
        require_once __DIR__ . '/modules/konfirmasi_donasi.php';
        break;

     case '/akun':
    case '/akun/index':
        require_once __DIR__ . '/modules/akun.php';
        break;
    
    case '/pembayaran':
    case '/pembayaran/index':
        require_once __DIR__ . '/modules/pembayaran.php';
        break;

    case '/pembayaranberhasil':
    case '/pembayaranberhasil/index':
        require_once __DIR__ . '/modules/pembayaranberhasil.php';
        break;

    case '/riwayat':
    case '/riwayat/index':
        require_once __DIR__ . '/modules/riwayat.php';
        break; 

    case '/edit':
    case '/edit/index':
        require_once __DIR__ . '/modules/edit.php';
        break;

    case '/ubahkatasandi':
    case '/ubahkatasandi/index':
        require_once __DIR__ . '/modules/ubahkatasandi.php';
        break;

    case '/daftar':
    case '/daftar/index':
        require_once __DIR__ . '/modules/daftar.php';
        break;

    case '/postbykategori':
    case '/postbykategori/index':
        require_once __DIR__ . '/modules/postbykategori.php';
        break;

    case '/pusatbantuan':  
    case '/pusatbantuan/index':
        require_once __DIR__ . '/modules/pusatbantuan.php'; 
        break;

    case '/syaratdanketentuan':  
    case '/syaratdanketentuan/index':
        require_once __DIR__ . '/modules/syaratdanketentuan.php'; 
        break;

    case '/tentangkitabantu':  
    case '/tentangkitabantu/index': 
        require_once __DIR__ . '/modules/tentangkitabantu.php'; 
        break;

    // modul admin dashboard

    case '/admin/dashboard':
    case '/admin/dashboard/index':
        require_once __DIR__ . '/modules/admin/dashboard.php';
        break;

    case '/admin/donasi':
    case '/admin/donasi/index':
        require_once __DIR__ . '/modules/admin/donasi.php';
        break;
    
    case '/admin/kategori':
    case '/admin/kategori/index':
        require_once __DIR__ . '/modules/admin/kategori.php';
        break;


    case '/admin/masterbank':
    case '/admin/masterbank/index':
        require_once __DIR__ . '/modules/admin/masterbank.php';
        break;

    case '/admin/posts':
    case '/admin/posts/index':
        require_once __DIR__ . '/modules/admin/posts.php';
        break;

    case '/admin/users':
    case '/admin/users/index':
        require_once __DIR__ . '/modules/admin/users.php';
        break;

 
    
    default:
        http_response_code(404);
        echo "<div style='padding:20px; font-family:sans-serif;'>
                <h2>404 - Halaman tidak ditemukan</h2>
                <p>Halaman <b>{$request}</b> tidak tersedia.</p>
              </div>";
        break;

}
