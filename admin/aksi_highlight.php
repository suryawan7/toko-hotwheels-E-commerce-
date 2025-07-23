<?php
session_start();
require_once '../core/security.php';
require_once '../config/database.php';

// Keamanan: Hanya untuk Admin
check_is_logged_in();
if ($_SESSION['role'] !== 'admin') {
    die("Akses ditolak.");
}

// Validasi input
if (!isset($_GET['id']) || !is_numeric($_GET['id']) || !isset($_GET['action'])) {
    header("Location: kelola_semua_produk.php");
    exit();
}

$produk_id = (int)$_GET['id'];
$action = $_GET['action'];

// Tentukan nilai baru untuk is_highlighted
// Default adalah 0 (tidak di-highlight)
$new_value = 0; 
if ($action === 'highlight') {
    $new_value = 1;
}

// Update database
$sql = "UPDATE hotwheels SET is_highlighted = ? WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ii", $new_value, $produk_id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success_message'] = "Status produk berhasil diupdate.";
} else {
    $_SESSION['error_message'] = "Gagal mengupdate status produk.";
}

header("Location: kelola_semua_produk.php");
exit();
?>