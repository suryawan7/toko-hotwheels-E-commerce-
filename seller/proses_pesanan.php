<?php
session_start();
require_once '../core/security.php';
require_once '../config/database.php';

check_is_logged_in();
if ($_SESSION['role'] !== 'seller') {
    header("Location: ../dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['order_item_id']) || !isset($_POST['action'])) {
    header("Location: pesanan_masuk.php");
    exit();
}

$order_item_id = (int)$_POST['order_item_id'];
$action = $_POST['action'];
$seller_id = $_SESSION['user_id'];
$new_status = '';

// Tentukan status baru berdasarkan aksi
switch ($action) {
    case 'proses':
        $new_status = 'diproses';
        break;
    case 'kirim':
        $new_status = 'dikirim';
        break;
    // Anda bisa menambahkan case 'selesai' di sini nanti
    default:
        die("Aksi tidak valid.");
}

// Query UPDATE yang aman dan dinamis
$sql = "UPDATE order_items oi 
        JOIN hotwheels hw ON oi.product_id = hw.id
        SET oi.status_penjual = ? 
        WHERE oi.id = ? AND hw.seller_id = ?";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "sii", $new_status, $order_item_id, $seller_id);

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['success_message'] = "Status pesanan berhasil diupdate menjadi '$new_status'.";
    } else {
        $_SESSION['error_message'] = "Pesanan tidak ditemukan atau Anda tidak memiliki izin.";
    }
} else {
    $_SESSION['error_message'] = "Gagal mengupdate status pesanan.";
}

header("Location: pesanan_masuk.php");
exit();
?>