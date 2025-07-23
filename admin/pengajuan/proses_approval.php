<?php
// admin/pengajuan/proses_approval.php
require_once '../../core/security.php';
check_is_admin();
require_once '../../config/database.php';

$user_id = (int)$_POST['user_id'];
$action = $_POST['action'];

if ($action === 'approve') {
    $sql = "UPDATE users SET role = 'seller', pengajuan_seller = 'approved' WHERE id = ?";
} elseif ($action === 'reject') {
    $sql = "UPDATE users SET pengajuan_seller = 'rejected' WHERE id = ?";
} else {
    header('Location: index.php');
    exit();
}

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

header('Location: index.php');
exit();
?>