<?php
// ... (kode koneksi, security check, dll.) ...

if (isset($_POST['submit'])) {
    // ... (ambil data nama, harga, stok) ...

    $nama_gambar_untuk_db = ''; // Siapkan variabel kosong

    // Cek apakah ada file gambar yang di-upload
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        
        // 1. Ambil informasi file
        $file = $_FILES['gambar'];
        $nama_asli = $file['name'];      // Nama asli dari komputer pengguna (misal: "my-car.jpg")
        $lokasi_tmp = $file['tmp_name']; // Lokasi sementara file di server

        // 2. Buat nama file baru yang unik (SANGAT PENTING!)
        // Ini untuk menghindari nama file yang sama dan masalah keamanan
        $ekstensi = pathinfo($nama_asli, PATHINFO_EXTENSION);
        $nama_gambar_untuk_db = uniqid() . '.' . $ekstensi; // Hasilnya: "62d5a3f0b1e7a.jpg"

        // 3. Tentukan folder tujuan
        $folder_tujuan = '../../assets/images/produk/';

        // 4. Pindahkan file dari lokasi sementara ke folder tujuan
        move_uploaded_file($lokasi_tmp, $folder_tujuan . $nama_gambar_untuk_db);
    }

    // 5. Simpan NAMA FILE UNIK ke Database
    // Perhatikan bahwa yang disimpan adalah $nama_gambar_untuk_db, bukan file aslinya
    $sql = "INSERT INTO hotwheels (nama, harga, stok, gambar) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "siis", $nama, $harga, $stok, $nama_gambar_untuk_db);
    mysqli_stmt_execute($stmt);

    header('Location: index.php');
    exit();
}
?>