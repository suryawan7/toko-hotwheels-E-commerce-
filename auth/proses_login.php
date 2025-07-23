<?php
session_start();
require_once '../config/database.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT id, username, email, password, role FROM users WHERE email = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// This is the crucial line
if ($user && password_verify($password, $user['password'])) {
    // If successful...
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    if ($user['role'] === 'admin') {
        header('Location: ../admin/dashboard.php');
    } else {
        header('Location: ../user/dashboard.php');
    }
    exit();
} else {
    // If it fails, this error is shown
    header('Location: login.php?error=Email atau password salah.');
    exit();
}
?>