<?php
require_once '../core/security.php';
check_is_logged_in();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $nama_toko = $_POST['nama_toko'];
    $nomor_hp = $_POST['nomor_hp'];
    $alasan = $_POST['alasan'];
    $pernah_ecommerce = $_POST['pernah_ecommerce'];
    $ecommerce_lain = $_POST['ecommerce_lain'] ?? '';
    $nama_toko_lain = $_POST['nama_toko_lain'] ?? '';

    // Validasi dan upload foto KTP
    if (!isset($_FILES['poto_ktp']) || $_FILES['poto_ktp']['error'] !== UPLOAD_ERR_OK) {
        die("Upload foto KTP gagal.");
    }

    $uploadDir = '../admin/kelola-seller/ktp/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $namaFile = uniqid() . "_" . basename($_FILES['poto_ktp']['name']);
    $uploadPath = $uploadDir . $namaFile;

    if (!move_uploaded_file($_FILES['poto_ktp']['tmp_name'], $uploadPath)) {
        die("Gagal mengupload file KTP.");
    }

    // Simpan ke database
    $stmt = mysqli_prepare($koneksi, "
        INSERT INTO data_pengajuan 
        (user_id, nama_toko, nomor_hp, alasan, pernah_ecommerce, ecommerce_lain, nama_toko_lain, foto_ktp, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'menunggu_verifikasi')
    ");

    // Bind variabelnya 8, jadi stringnya 1 int + 7 string = 'isssssss'
    mysqli_stmt_bind_param($stmt, "isssssss", $user_id, $nama_toko, $nomor_hp, $alasan, $pernah_ecommerce, $ecommerce_lain, $nama_toko_lain, $namaFile);

    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal menyimpan pengajuan: " . mysqli_error($koneksi));
    }

    mysqli_query($koneksi, "UPDATE users SET pengajuan_seller = 'pending' WHERE id = $user_id");

    header("Location: menjadi_seller.php?status=sukses");
    exit();
}
?>
