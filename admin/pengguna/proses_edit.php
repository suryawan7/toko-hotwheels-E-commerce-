<?php
// 1. Keamanan & Setup
require_once '../../core/security.php';
check_is_admin();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 2. Ambil data dari form
    $id = (int)$_POST['id'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $status = $_POST['status'];
    $password = $_POST['password'];

    // 3. Bangun query update dasar
    $sql = "UPDATE users SET username = ?, email = ?, role = ?, status = ?";
    $params = [$username, $email, $role, $status];
    $types = "ssss";

    // 4. Jika ada password baru, tambahkan ke query
    if (!empty($password)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $sql .= ", password = ?";
        $params[] = $password_hash;
        $types .= "s";
    }

    $sql .= " WHERE id = ?";
    $params[] = $id;
    $types .= "i";

    // 5. Eksekusi query
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    
    if (mysqli_stmt_execute($stmt)) {
        header('Location: index.php?status=update_sukses');
    } else {
        header('Location: edit.php?id=' . $id . '&error=update_gagal');
    }
    exit();
}
?>