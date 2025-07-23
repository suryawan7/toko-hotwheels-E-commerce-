<?php
// Panggil Penjaga Keamanan & Koneksi Database
require_once '../../core/security.php';
check_is_admin();
require_once '../../config/database.php';

// Cek apakah tombol submit sudah ditekan
if (isset($_POST['submit'])) {
    // Ambil data dari form dan amankan
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $seri = mysqli_real_escape_string($koneksi, $_POST['seri']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $nama_gambar = ''; // Default nama gambar kosong

    // Proses upload gambar jika ada file yang diunggah
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $file = $_FILES['gambar'];
        $nama_asli = $file['name'];
        $lokasi_tmp = $file['tmp_name'];

        // Buat nama file yang unik untuk mencegah nama file yang sama
        $ekstensi = pathinfo($nama_asli, PATHINFO_EXTENSION);
        $nama_gambar = uniqid() . '.' . $ekstensi;

        // Tentukan folder tujuan upload
        $folder_tujuan = '../../assets/images/produk/';

        // Pindahkan file dari lokasi sementara ke folder tujuan
        if (move_uploaded_file($lokasi_tmp, $folder_tujuan . $nama_gambar)) {
            // File berhasil di-upload
        } else {
            echo "Error: Gagal mengupload gambar.";
            exit;
        }
    }

    // Buat query untuk menyimpan data ke database menggunakan prepared statements
    $sql = "INSERT INTO hotwheels (nama, seri, harga, stok, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        // Bind parameter ke query
        mysqli_stmt_bind_param($stmt, "ssiiss", $nama, $seri, $harga, $stok, $deskripsi, $nama_gambar);

        // Eksekusi query
        if (mysqli_stmt_execute($stmt)) {
            // Jika berhasil, arahkan kembali ke halaman utama produk
            header('Location: index.php?status=tambah_sukses');
            exit();
        } else {
            echo "Error: " . mysqli_stmt_error($stmt);
        }

        // Tutup statement
        mysqli_stmt_close($stmt);
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    // Jika halaman diakses tanpa menekan tombol submit, arahkan ke halaman utama
    header('Location: index.php');
    exit();
}
?>