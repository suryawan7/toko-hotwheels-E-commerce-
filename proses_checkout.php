<?php
session_start();
require_once 'core/security.php';
require_once 'config/database.php';

// 1. KEAMANAN & VALIDASI DASAR
check_is_logged_in();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['keranjang'])) {
    header('Location: etalase.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['keranjang'];
$total_harga_dari_keranjang = (int)$_POST['total_harga'];

// 2. AMBIL DATA & HITUNG ULANG TOTAL DI SERVER (SUDAH DIOPTIMASI)
$product_ids = array_keys($cart);
$placeholders = implode(',', array_fill(0, count($product_ids), '?'));
$types = str_repeat('i', count($product_ids));

// Ambil 'nama' produk di query awal untuk optimasi
$sql_produk = "SELECT id, nama, harga, stok FROM hotwheels WHERE id IN ($placeholders)";
$stmt_produk = mysqli_prepare($koneksi, $sql_produk);
mysqli_stmt_bind_param($stmt_produk, $types, ...$product_ids);
mysqli_stmt_execute($stmt_produk);
$result_produk = mysqli_stmt_get_result($stmt_produk);

$server_total_harga = 0;
$produk_di_server = [];
while ($p = mysqli_fetch_assoc($result_produk)) {
    $kuantitas = $cart[$p['id']];
    if ($p['stok'] < $kuantitas) {
        // Ganti die() dengan redirect dan pesan error
        $_SESSION['error_message'] = "Stok untuk produk '".htmlspecialchars($p['nama'])."' tidak mencukupi. Pesanan dibatalkan.";
        header('Location: keranjang/');
        exit();
    }
    $server_total_harga += $p['harga'] * $kuantitas;
    $produk_di_server[$p['id']] = $p;
}

if ($total_harga_dari_keranjang !== $server_total_harga) {
    // Ganti die() dengan redirect dan pesan error
    $_SESSION['error_message'] = "Terjadi kesalahan. Total harga tidak cocok. Silakan coba lagi.";
    header('Location: keranjang/');
    exit();
}

// 3. PROSES TRANSAKSI DATABASE
mysqli_begin_transaction($koneksi);
try {
    // Cek dan kurangi saldo user
    $stmt_saldo = mysqli_prepare($koneksi, "SELECT saldo FROM users WHERE id = ? FOR UPDATE");
    mysqli_stmt_bind_param($stmt_saldo, "i", $user_id);
    mysqli_stmt_execute($stmt_saldo);
    $saldo_user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_saldo))['saldo'];

    if ($saldo_user < $server_total_harga) {
        throw new Exception("Saldo Anda tidak mencukupi untuk melakukan transaksi ini.");
    }

    $stmt_update_saldo = mysqli_prepare($koneksi, "UPDATE users SET saldo = saldo - ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt_update_saldo, "ii", $server_total_harga, $user_id);
    mysqli_stmt_execute($stmt_update_saldo);

    // Buat record baru di tabel `orders`
    $stmt_order = mysqli_prepare($koneksi, "INSERT INTO orders (user_id, status) VALUES (?, 'sukses')");
    mysqli_stmt_bind_param($stmt_order, "i", $user_id);
    mysqli_stmt_execute($stmt_order);
    $order_id = mysqli_insert_id($koneksi);

    // Masukkan setiap item & kurangi stok
    $stmt_item = mysqli_prepare($koneksi, "INSERT INTO order_items (order_id, product_id, nama_produk, jumlah, harga, status_penjual) VALUES (?, ?, ?, ?, ?, 'baru')");
    $stmt_stok = mysqli_prepare($koneksi, "UPDATE hotwheels SET stok = stok - ? WHERE id = ?");

    foreach ($produk_di_server as $produk_id => $produk) {
        $kuantitas = $cart[$produk_id];
        $nama_produk = $produk['nama']; // Ambil nama dari array, bukan query baru

        mysqli_stmt_bind_param($stmt_item, "iisii", $order_id, $produk_id, $nama_produk, $kuantitas, $produk['harga']);
        mysqli_stmt_execute($stmt_item);

        mysqli_stmt_bind_param($stmt_stok, "ii", $kuantitas, $produk_id);
        mysqli_stmt_execute($stmt_stok);
    }

    mysqli_commit($koneksi);

    // 4. BERSIHKAN SESSION & REDIRECT
    unset($_SESSION['keranjang']);
    $_SESSION['success_message'] = "Pembayaran berhasil! Pesanan Anda sedang diproses.";
    header('Location: user/riwayat_pembelian.php');
    exit();

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    // Ganti die() dengan redirect dan pesan error
    $_SESSION['error_message'] = "Transaksi gagal: " . $e->getMessage();
    header('Location: keranjang/');
    exit();
}
?>

***

### ## Pengingat: Menampilkan Pesan Notifikasi
Agar pesan error atau sukses bisa muncul, pastikan Anda sudah menambahkan kode ini di file layout yang relevan (misalnya `layouts/header_dashboard.php`), tepat di bawah tag `<main>`.

```php
<?php if (isset($_SESSION['success_message'])): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
        <p><?= $_SESSION['success_message']; ?></p>
    </div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error_message'])): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
        <p><?= $_SESSION['error_message']; ?></p>
    </div>
    <?php unset($_SESSION['error_message']); ?>
<?php endif; ?>