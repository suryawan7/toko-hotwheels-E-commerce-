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

    // 1. Ambil data dari form dan session
    $seller_id = $_SESSION['user_id'];
    $nama = trim($_POST['nama']);
    $seri = trim($_POST['seri']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    $deskripsi = trim($_POST['deskripsi']);
    $gambar_nama = ''; // Default nama gambar kosong

    // Validasi dasar
    if (empty($nama) || $harga <= 0 || $stok < 0) {
        die("Data produk tidak valid. Nama, harga, dan stok wajib diisi dengan benar.");
    }

    // 2. Logika untuk Upload Gambar
    // Cek apakah ada file yang di-upload dan tidak ada error
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "../assets/images/produk/";
        // Buat nama file yang unik untuk menghindari penimpaan file
        $gambar_nama = uniqid() . '_' . basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $gambar_nama;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Cek apakah file adalah gambar asli
        $check = getimagesize($_FILES["gambar"]["tmp_name"]);
        if ($check === false) {
            die("File yang diupload bukan gambar.");
        }

        // Batasi tipe file
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
            die("Maaf, hanya file JPG, JPEG, & PNG yang diizinkan.");
        }

        // Pindahkan file yang diupload ke direktori tujuan
        if (!move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            die("Maaf, terjadi error saat mengupload file Anda.");
        }
    }

    // 3. Simpan data ke database
    // Perhatikan $gambar_nama di sini. Jika upload berhasil, variabel ini akan berisi nama file unik.
    // Jika tidak ada upload, variabel ini akan berisi string kosong ''.
    $sql = "INSERT INTO hotwheels (seller_id, nama, seri, harga, stok, deskripsi, gambar, is_highlighted) VALUES (?, ?, ?, ?, ?, ?, ?, 0)";
    $stmt = mysqli_prepare($koneksi, $sql);
    
    // Bind parameter, 's' untuk string (gambar_nama)
    mysqli_stmt_bind_param($stmt, "ississs", $seller_id, $nama, $seri, $harga, $stok, $deskripsi, $gambar_nama);

    // Eksekusi statement
    if (mysqli_stmt_execute($stmt)) {
        // Jika berhasil, redirect kembali ke halaman kelola produk
        $_SESSION['success_message'] = "Produk berhasil ditambahkan!";
        header("Location: kelola_produk.php");
        exit();
    } else {
        // Jika gagal, tampilkan error
        die("Gagal menyimpan produk ke database: " . mysqli_error($koneksi));
    }

} else {
    // Jika bukan POST, redirect ke halaman utama
    header("Location: ../dashboard.php");
    exit();
}
?>