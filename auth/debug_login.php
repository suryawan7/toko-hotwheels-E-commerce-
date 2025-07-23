<?php
// Tampilkan semua error untuk debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>Proses Debugging Login</h1>";

// --- LANGKAH 1: KONEKSI DATABASE ---
echo "<h2>Langkah 1: Menghubungkan ke Database</h2>";
require_once '../config/database.php'; // Corrected path
if ($koneksi) {
    echo "<p style='color:green;'>SUKSES: Berhasil terhubung ke database `db_toko_hotwheels`.</p>";
} else {
    echo "<p style='color:red;'>GAGAL: Tidak bisa terhubung ke database. Periksa file `config/database.php`.</p>";
    exit;
}

// --- LANGKAH 2: PENGECEKAN STRUKTUR TABEL ---
echo "<h2>Langkah 2: Pengecekan Kolom Password</h2>";
$result = mysqli_query($koneksi, "SHOW COLUMNS FROM `users` LIKE 'password'");
$column_data = mysqli_fetch_assoc($result);
if ($column_data && strpos(strtolower($column_data['Type']), 'varchar(255)') !== false) {
    echo "<p style='color:green;'>SUKSES: Kolom `password` memiliki tipe data `VARCHAR(255)`.</p>";
} else {
    echo "<p style='color:red;'>GAGAL: Tipe data kolom `password` salah. Seharusnya VARCHAR(255). Tipe saat ini: " . ($column_data['Type'] ?? 'Tidak Ditemukan') . "</p>";
    exit;
}

// --- LANGKAH 3: MEMBUAT USER BARU ---
echo "<h2>Langkah 3: Membuat User Baru untuk Tes</h2>";
$email_test = 'test@example.com';
$password_test = 'password123';
$password_hash = password_hash($password_test, PASSWORD_DEFAULT);

echo "<p>Email: " . htmlspecialchars($email_test) . "</p>";
echo "<p>Password Plain: " . htmlspecialchars($password_test) . "</p>";
echo "<p>Password Hash: " . htmlspecialchars($password_hash) . "</p>";

// Hapus user lama jika ada untuk memastikan tes selalu baru
mysqli_query($koneksi, "DELETE FROM users WHERE email = '$email_test'");

// Masukkan user baru dengan role 'admin'
$sql_insert = "INSERT INTO users (username, email, password, role) VALUES ('tester', ?, ?, 'admin')";
$stmt_insert = mysqli_prepare($koneksi, $sql_insert);
mysqli_stmt_bind_param($stmt_insert, "ss", $email_test, $password_hash);
if (mysqli_stmt_execute($stmt_insert)) {
    echo "<p style='color:green;'>SUKSES: User baru `test@example.com` berhasil dibuat dengan role ADMIN.</p>";
} else {
    echo "<p style='color:red;'>GAGAL: Tidak bisa memasukkan user baru ke database.</p>";
    exit;
}

// --- LANGKAH 4: MENGAMBIL KEMBALI DATA USER ---
echo "<h2>Langkah 4: Mengambil Kembali Data User</h2>";
$sql_select = "SELECT * FROM users WHERE email = ?";
$stmt_select = mysqli_prepare($koneksi, $sql_select);
mysqli_stmt_bind_param($stmt_select, "s", $email_test);
mysqli_stmt_execute($stmt_select);
$result_select = mysqli_stmt_get_result($stmt_select);
$user = mysqli_fetch_assoc($result_select);

if ($user) {
    echo "<p style='color:green;'>SUKSES: Berhasil mengambil data user `test@example.com` dari database.</p>";
    echo "<p>Hash dari DB: " . htmlspecialchars($user['password']) . "</p>";
} else {
    echo "<p style='color:red;'>GAGAL: Tidak bisa menemukan user yang baru saja dibuat.</p>";
    exit;
}

// --- LANGKAH 5: VERIFIKASI PASSWORD ---
echo "<h2>Langkah 5: Verifikasi Password</h2>";
if (password_verify($password_test, $user['password'])) {
    echo "<p style='font-size: 24px; color:green; font-weight: bold;'>VERIFIKASI BERHASIL!</p>";
    echo "<p>Fungsi `password_verify()` bekerja dengan benar.</p>";
} else {
    echo "<p style='font-size: 24px; color:red; font-weight: bold;'>VERIFIKASI GAGAL!</p>";
    echo "<p>Ada masalah antara hash yang dibuat dan yang diverifikasi. Ini adalah inti masalahnya.</p>";
}

echo "<hr><h2>Kesimpulan</h2>";
echo "<p>Jika verifikasi di atas berhasil, coba login sekarang menggunakan:</p>";
echo "<ul><li>Email: <strong>test@example.com</strong></li><li>Password: <strong>password123</strong></li></ul>";
echo "<p>Anda seharusnya akan langsung diarahkan ke Dashboard Admin.</p>";
?>