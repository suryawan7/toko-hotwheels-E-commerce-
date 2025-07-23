<?php
require_once '../config/database.php';

// Ambil data dari form
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

// 1. Validasi: Cek apakah email sudah terdaftar
$checkSql = "SELECT id FROM users WHERE email = ?";
$checkStmt = mysqli_prepare($koneksi, $checkSql);
mysqli_stmt_bind_param($checkStmt, "s", $email);
mysqli_stmt_execute($checkStmt);
mysqli_stmt_store_result($checkStmt);

if (mysqli_stmt_num_rows($checkStmt) > 0) {
    // Jika email sudah ada, kembali ke halaman register dengan pesan error
    header('Location: register.php?error=Email sudah terdaftar. Silakan gunakan email lain.');
    exit();
}
mysqli_stmt_close($checkStmt);


// 2. Jika email belum ada, lanjutkan proses registrasi
$password_hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $password_hash);
    
    if (mysqli_stmt_execute($stmt)) {
        // Jika berhasil, arahkan ke halaman login dengan pesan sukses
        header('Location: login.php?status=registrasi_sukses');
        exit();
    } else {
        header('Location: register.php?error=Terjadi kesalahan. Silakan coba lagi.');
        exit();
    }
} else {
    die("Error: Gagal mempersiapkan statement.");
}
?>