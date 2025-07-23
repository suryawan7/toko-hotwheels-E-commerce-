<?php
session_start();
require_once '../../core/security.php';
require_once '../../config/database.php';

// Pastikan yang mengakses adalah admin
check_is_admin();

// Pastikan ID dikirim via GET
if (!isset($_GET['id'])) {
    header('Location: index.php?error=ID tidak ditemukan');
    exit;
}

$id = intval($_GET['id']); // Sanitasi ID

// Cegah admin menghapus dirinya sendiri
if ($_SESSION['user_id'] == $id) {
    header('Location: index.php?error=Tidak dapat menghapus akun Anda sendiri');
    exit;
}

// Cek apakah user dengan ID tersebut ada
$query = mysqli_query($koneksi, "SELECT role FROM users WHERE id = $id");
if (!$query || mysqli_num_rows($query) === 0) {
    header('Location: index.php?error=User tidak ditemukan');
    exit;
}

$user = mysqli_fetch_assoc($query);

// Cegah admin menghapus sesama admin
if ($user['role'] === 'admin') {
    header('Location: index.php?error=Tidak dapat menghapus admin lain');
    exit;
}

// Lakukan penghapusan
$delete = mysqli_query($koneksi, "DELETE FROM users WHERE id = $id");

if ($delete) {
    header('Location: index.php?success=User berhasil dihapus');
} else {
    header('Location: index.php?error=Gagal menghapus user');
}
