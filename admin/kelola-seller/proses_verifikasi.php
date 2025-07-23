<?php
require_once '../../core/security.php';
check_is_admin();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submission_id = (int)$_POST['submission_id'];
    $user_id = (int)$_POST['user_id'];
    $action = $_POST['action']; // 'setujui' atau 'tolak'

    // Nilai default
    $new_seller_status = '';
    $new_user_role = 'user';
    $new_user_submission_status = '';

    if ($action === 'setujui') {
        $new_seller_status = 'aktif';
        $new_user_role = 'seller';
        $new_user_submission_status = 'approved';
    } elseif ($action === 'tolak') {
        $new_seller_status = 'ditolak';
        $new_user_submission_status = 'rejected';
    } else {
        die("Aksi tidak valid.");
    }

    // Eksekusi query dengan transaksi
    mysqli_begin_transaction($koneksi);
    try {
        // Update data_pengajuan
        $sql1 = "UPDATE data_pengajuan SET status = ? WHERE id = ?";
        $stmt1 = mysqli_prepare($koneksi, $sql1);
        mysqli_stmt_bind_param($stmt1, "si", $new_seller_status, $submission_id);
        mysqli_stmt_execute($stmt1);

        // Update users
        $sql2 = "UPDATE users SET role = ?, pengajuan_seller = ? WHERE id = ?";
        $stmt2 = mysqli_prepare($koneksi, $sql2);
        mysqli_stmt_bind_param($stmt2, "ssi", $new_user_role, $new_user_submission_status, $user_id);
        mysqli_stmt_execute($stmt2);

        mysqli_commit($koneksi);
        header('Location: pengajuan_seller.php?status=sukses');
        exit;
    } catch (mysqli_sql_exception $e) {
        mysqli_rollback($koneksi);
        die("Database error: " . $e->getMessage());
    }
}
?>
