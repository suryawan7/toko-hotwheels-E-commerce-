<?php
require_once '../core/security.php';
check_is_logged_in();
require_once '../config/database.php';

$user_id = $_SESSION['user_id'];
$nama_toko = $_POST['nama_toko'];
$nomor_hp = $_POST['nomor_hp'];
$alasan = $_POST['alasan'];
$pernah_ecommerce = $_POST['pernah_ecommerce'];
$ecommerce_lain = $_POST['ecommerce_lain'] ?? null;
$nama_toko_lain = $_POST['nama_toko_lain'] ?? null;

// Upload foto KTP
$target_dir = "../uploads/ktp/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}
$target_file = $target_dir . basename($_FILES["foto_ktp"]["name"]);
move_uploaded_file($_FILES["foto_ktp"]["tmp_name"], $target_file);

// Simpan ke tabel data_pengajuan
$stmt = mysqli_prepare($koneksi, "INSERT INTO data_pengajuan (
    user_id, nama_toko, nomor_hp, alasan, pernah_ecommerce, ecommerce_lain, nama_toko_lain, foto_ktp, status, tanggal_bergabung
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'menunggu_verifikasi', NOW())");

mysqli_stmt_bind_param($stmt, "isssssss", $user_id, $nama_toko, $nomor_hp, $alasan, $pernah_ecommerce, $ecommerce_lain, $nama_toko_lain, $target_file);
mysqli_stmt_execute($stmt);

// Update status user
mysqli_query($koneksi, "UPDATE users SET pengajuan_seller = 'pending' WHERE id = $user_id");

header("Location: menjadi_seller.php");
exit;
