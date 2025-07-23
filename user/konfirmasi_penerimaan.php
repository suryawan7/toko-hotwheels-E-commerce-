<?php
session_start();
require_once '../core/security.php';
require_once '../config/database.php';

check_is_logged_in();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['order_item_id'])) {
    header("Location: riwayat_pembelian.php");
    exit();
}

$order_item_id = (int)$_POST['order_item_id'];
$user_id = $_SESSION['user_id'];

// Mulai transaksi database
mysqli_begin_transaction($koneksi);

try {
    // 1. Ambil detail item: harga, jumlah, dan ID penjual
    $sql_get_item = "SELECT oi.harga, oi.jumlah, hw.seller_id 
                     FROM order_items oi
                     JOIN orders o ON oi.order_id = o.id
                     JOIN hotwheels hw ON oi.product_id = hw.id
                     WHERE oi.id = ? AND o.user_id = ?";
    $stmt_get_item = mysqli_prepare($koneksi, $sql_get_item);
    mysqli_stmt_bind_param($stmt_get_item, "ii", $order_item_id, $user_id);
    mysqli_stmt_execute($stmt_get_item);
    $item = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_get_item));

    if (!$item) {
        throw new Exception("Item pesanan tidak valid atau bukan milik Anda.");
    }

    $total_pembayaran_item = $item['harga'] * $item['jumlah'];
    $seller_id = $item['seller_id'];

    // 2. Update status item menjadi 'selesai'
    $sql_update_status = "UPDATE order_items SET status_penjual = 'selesai' WHERE id = ?";
    $stmt_update_status = mysqli_prepare($koneksi, $sql_update_status);
    mysqli_stmt_bind_param($stmt_update_status, "i", $order_item_id);
    mysqli_stmt_execute($stmt_update_status);

    // 3. Tambahkan saldo ke penjual
    $sql_update_saldo = "UPDATE users SET saldo = saldo + ? WHERE id = ?";
    $stmt_update_saldo = mysqli_prepare($koneksi, $sql_update_saldo);
    mysqli_stmt_bind_param($stmt_update_saldo, "ii", $total_pembayaran_item, $seller_id);
    mysqli_stmt_execute($stmt_update_saldo);

    // Jika semua berhasil, commit
    mysqli_commit($koneksi);
    $_SESSION['success_message'] = "Konfirmasi penerimaan pesanan berhasil!";

} catch (Exception $e) {
    // Jika ada error, batalkan semua
    mysqli_rollback($koneksi);
    $_SESSION['error_message'] = "Gagal mengkonfirmasi pesanan: " . $e->getMessage();
}

header("Location: riwayat_pembelian.php");
exit();
?>