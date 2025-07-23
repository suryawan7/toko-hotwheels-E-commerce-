<?php
// 1. Keamanan & Setup
require_once '../../core/security.php';
check_is_admin();
require_once '../../config/database.php';

// 2. Pastikan data dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 3. Ambil data dari form
    $user_id = (int)$_POST['user_id'];
    $new_role = $_POST['new_role'];

    // 4. Validasi: Pastikan role yang baru adalah 'admin' atau 'user'
    if ($new_role === 'admin' || $new_role === 'user') {
        
        // 5. Update role di database menggunakan prepared statement
        $sql = "UPDATE users SET role = ? WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "si", $new_role, $user_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            // 6. Arahkan kembali ke halaman utama dengan pesan sukses
            header('Location: index.php?status=update_sukses');
            exit();
        } else {
            die("Error: Gagal mempersiapkan statement.");
        }
    } else {
        // Jika role tidak valid, kembali tanpa melakukan apa-apa
        header('Location: index.php');
        exit();
    }
} else {
    // Jika halaman diakses langsung, arahkan ke dashboard
    header('Location: ../dashboard.php');
    exit();
}
?>