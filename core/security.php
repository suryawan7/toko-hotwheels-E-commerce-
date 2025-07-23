<?php
// Pastikan session selalu dimulai di file ini
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Fungsi untuk memeriksa apakah pengguna sudah login.
 * Jika belum, akan diarahkan ke halaman login.
 */
function check_is_logged_in() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /toko-hotwheels/auth/login.php');
        exit();
    }
}

/**
 * Fungsi untuk memeriksa apakah pengguna adalah seorang admin.
 * Akan memanggil check_is_logged_in() terlebih dahulu.
 */
function check_is_admin() {
    // Pertama, pastikan user sudah login
    check_is_logged_in();

    // Kedua, pastikan role user adalah 'admin'
    if ($_SESSION['role'] !== 'admin') {
        // Jika bukan admin, hentikan eksekusi dan tampilkan pesan
        http_response_code(403); // Kode status 'Forbidden'
        die('AKSES DITOLAK. Halaman ini hanya untuk Admin.');
    }
}

?>