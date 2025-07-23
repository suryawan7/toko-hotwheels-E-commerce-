<?php
session_start();

// Pengguna harus login untuk bisa berinteraksi dengan keranjang
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Tangkap product_id dan action
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : (isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0);
$action = $_POST['action'] ?? $_GET['action'] ?? '';
$redirect = $_POST['redirect'] ?? $_GET['redirect'] ?? '';

// Proses aksi
if ($product_id > 0) {
    switch ($action) {
        case 'add':
            if (isset($_SESSION['keranjang'][$product_id])) {
                $_SESSION['keranjang'][$product_id]++;
            } else {
                $_SESSION['keranjang'][$product_id] = 1;
            }
            break;

        case 'update':
            $kuantitas = (int)($_POST['kuantitas'] ?? 1);
            if ($kuantitas > 0) {
                $_SESSION['keranjang'][$product_id] = $kuantitas;
            } else {
                unset($_SESSION['keranjang'][$product_id]);
            }
            break;

        case 'remove':
            unset($_SESSION['keranjang'][$product_id]);
            break;
    }
}

// Jika AJAX, kembalikan JSON
if (isset($_POST['is_ajax']) && $_POST['is_ajax'] == '1') {
    echo json_encode(['success' => true]);
    exit;
}

// Jika redirect diset, gunakan redirect custom
if (!empty($redirect)) {
    header('Location: ' . $redirect);
    exit();
}

// Redirect default
if ($action === 'add') {
    header('Location: ../etalase.php');
} else {
    header('Location: index.php'); // Kembali ke halaman keranjang
}
exit();
?>
