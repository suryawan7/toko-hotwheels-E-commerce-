<?php
session_start();
require_once '../core/security.php';
require_once '../config/database.php';

// Keamanan: Pastikan yang mengakses adalah seller
check_is_logged_in();
if ($_SESSION['role'] !== 'seller') {
    header("Location: ../dashboard.php");
    exit();
}

// 1. Validasi ID produk dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID Produk tidak valid.");
}
$produk_id = $_GET['id'];
$seller_id = $_SESSION['user_id'];

// 2. Ambil data produk dari DB
// Pastikan produk ada dan dimiliki oleh seller yang sedang login
$stmt = mysqli_prepare($koneksi, "SELECT * FROM hotwheels WHERE id = ? AND seller_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $produk_id, $seller_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$produk = mysqli_fetch_assoc($result);

// Jika produk tidak ditemukan, hentikan skrip
if (!$produk) {
    die("Produk tidak ditemukan atau Anda tidak memiliki izin untuk mengeditnya.");
}

require_once '../layouts/header.php';
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Edit Produk</h1>
        <a href="kelola_produk.php" class="text-red-600 dark:text-red-500 font-semibold">‹ Kembali ke Kelola Produk</a>
    </div>

    <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md max-w-2xl mx-auto">
        <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
            
            <input type="hidden" name="id" value="<?= $produk['id']; ?>">
            <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($produk['gambar']); ?>">

            <div class="mb-4">
                <label for="nama" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Nama Produk:</label>
                <input type="text" id="nama" name="nama" required value="<?= htmlspecialchars($produk['nama']); ?>" class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>

            <div class="mb-4">
                <label for="seri" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Seri:</label>
                <input type="text" id="seri" name="seri" value="<?= htmlspecialchars($produk['seri']); ?>" class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="harga" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Harga (Rp):</label>
                    <input type="number" id="harga" name="harga" required value="<?= $produk['harga']; ?>" class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label for="stok" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Stok:</label>
                    <input type="number" id="stok" name="stok" required value="<?= $produk['stok']; ?>" class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
            </div>

            <div class="mb-4">
                <label for="deskripsi" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Deskripsi:</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500"><?= htmlspecialchars($produk['deskripsi']); ?></textarea>
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Gambar Saat Ini:</label>
                <img src="../assets/images/produk/<?= !empty($produk['gambar']) ? htmlspecialchars($produk['gambar']) : 'default.jpg'; ?>" alt="Gambar produk" class="h-32 w-32 object-cover rounded-lg mb-4">
                
                <label for="gambar" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Ganti Gambar (Opsional):</label>
                <input type="file" id="gambar" name="gambar" accept="image/png, image/jpeg, image/jpg" class="w-full text-gray-700 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-red-100 dark:file:bg-red-800 file:text-red-700 dark:file:text-red-200 hover:file:bg-red-200">
            </div>

            <div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg transition-transform transform hover:scale-105">
                    Update Produk
                </button>
            </div>
        </form>
    </div>
</main>

<?php
require_once '../layouts/footer.php';
?>