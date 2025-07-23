<?php
session_start();
require_once 'core/security.php';
check_is_logged_in(); // Hanya user yang login bisa tambah ke keranjang

if (isset($_POST['tambah_keranjang'])) {
    $id_produk = $_POST['id_produk'];
    $nama_produk = $_POST['nama_produk'];
    $harga_produk = $_POST['harga_produk'];
    $gambar_produk = $_POST['gambar_produk'];
    $jumlah = (int)$_POST['jumlah'];

    // Buat item produk
    $item_produk = [
        'nama' => $nama_produk,
        'harga' => $harga_produk,
        'gambar' => $gambar_produk,
        'jumlah' => $jumlah
    ];

    // Cek apakah keranjang sudah ada di session
    if (!isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = [];
    }

    // Cek apakah produk sudah ada di keranjang
    if (isset($_SESSION['keranjang'][$id_produk])) {
        // Jika sudah ada, tambahkan jumlahnya
        $_SESSION['keranjang'][$id_produk]['jumlah'] += $jumlah;
    } else {
        // Jika belum ada, tambahkan sebagai item baru
        $_SESSION['keranjang'][$id_produk] = $item_produk;
    }

    // Arahkan ke halaman keranjang
    header('Location: keranjang.php');
    exit();
} else {
    // Jika diakses secara tidak benar, kembalikan ke halaman utama
    header('Location: index.php');
    exit();
}
?>