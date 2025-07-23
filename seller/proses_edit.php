<?php
session_start();
require_once '../core/security.php';
require_once '../config/database.php';

// Keamanan: Pastikan yang mengakses adalah seller
check_is_logged_in();
if ($_SESSION['role'] !== 'seller') {
    header("Location: ../dashboard.php");
    exit();
}

// Pastikan request adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Ambil semua data dari form
    $produk_id = (int)$_POST['id'];
    $seller_id = $_SESSION['user_id'];
    $nama = trim($_POST['nama']);
    $seri = trim($_POST['seri']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    $deskripsi = trim($_POST['deskripsi']);
    $gambar_lama = $_POST['gambar_lama'];
    $gambar_baru = $gambar_lama; // Secara default, gunakan gambar lama

    // Validasi dasar
    if (empty($nama) || $harga <= 0 || $stok < 0 || $produk_id <= 0) {
        die("Data produk tidak valid.");
    }

    // 2. Logika jika ada gambar BARU yang di-upload
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0 && !empty($_FILES['gambar']['name'])) {
        $target_dir = "../assets/images/produk/";
        $gambar_baru = uniqid() . '_' . basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $gambar_baru;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validasi file gambar
        $check = getimagesize($_FILES["gambar"]["tmp_name"]);
        if ($check === false) die("File bukan gambar.");
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") die("Hanya file JPG, JPEG, & PNG yang diizinkan.");

        // Jika upload berhasil, hapus gambar lama (jika ada)
        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            if (!empty($gambar_lama) && file_exists($target_dir . $gambar_lama)) {
                unlink($target_dir . $gambar_lama);
            }
        } else {
            die("Error saat mengupload gambar baru.");
        }
    }

    // 3. Update data di database
    $sql = "UPDATE hotwheels SET nama = ?, seri = ?, harga = ?, stok = ?, deskripsi = ?, gambar = ? WHERE id = ? AND seller_id = ?";
    $stmt = mysqli_prepare($koneksi, $sql);
    
    // PERBAIKAN: Tipe data diubah dari "ssiisiii" menjadi "ssisssii"
    mysqli_stmt_bind_param($stmt, "ssisssii", $nama, $seri, $harga, $stok, $deskripsi, $gambar_baru, $produk_id, $seller_id);

    // Eksekusi statement
    if (mysqli_stmt_execute($stmt)) {
        // Jika berhasil, redirect kembali
        $_SESSION['success_message'] = "Produk berhasil diupdate!";
        header("Location: kelola_produk.php");
        exit();
    } else {
        die("Gagal mengupdate produk: " . mysqli_error($koneksi));
    }

} else {
    header("Location: ../dashboard.php");
    exit();
}
?>