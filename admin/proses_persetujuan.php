<?php
session_start();
require_once '../core/security.php';
require_once '../config/database.php';

// Keamanan: Pastikan yang mengakses adalah admin
check_is_logged_in();
if ($_SESSION['role'] !== 'admin') {
    die("Akses ditolak.");
}

// Validasi input
if (!isset($_GET['user_id']) || !is_numeric($_GET['user_id'])) {
    die("User ID tidak valid.");
}
$user_id_to_approve = $_GET['user_id'];

// Gunakan transaction untuk memastikan kedua query berhasil atau tidak sama sekali
mysqli_begin_transaction($koneksi);

try {
    // Query 1: Ubah peran di tabel 'users'
    $stmt1 = mysqli_prepare($koneksi, "UPDATE users SET role = 'seller' WHERE id = ?");
    mysqli_stmt_bind_param($stmt1, "i", $user_id_to_approve);
    mysqli_stmt_execute($stmt1);

    // Query 2: Ubah status di tabel 'data_pengajuan'
    $stmt2 = mysqli_prepare($koneksi, "UPDATE data_pengajuan SET status = 'aktif', tanggal_bergabung = NOW() WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt2, "i", $user_id_to_approve);
    mysqli_stmt_execute($stmt2);
    
    // Jika semua berhasil, commit perubahan
    mysqli_commit($koneksi);

    // Set pesan sukses dan arahkan kembali
    $_SESSION['success_message'] = "Pengguna berhasil disetujui menjadi penjual.";
    header("Location: kelola_pengajuan.php");
    exit();

} catch (mysqli_sql_exception $exception) {
    // Jika ada error, batalkan semua perubahan
    mysqli_rollback($koneksi);
    
    die("Terjadi kesalahan saat memproses data: " . $exception->getMessage());
}
?>