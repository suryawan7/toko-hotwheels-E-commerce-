<?php
session_start();
require_once 'config/database.php';

// Validasi ID produk dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Halaman tidak ditemukan.");
}
$produk_id = (int)$_GET['id'];

// Ambil data produk dan juga nama penjualnya menggunakan JOIN
$sql = "SELECT hw.*, u.username as nama_penjual 
        FROM hotwheels hw 
        JOIN users u ON hw.seller_id = u.id 
        WHERE hw.id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $produk_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$produk = mysqli_fetch_assoc($result);

// Jika produk tidak ditemukan
if (!$produk) {
    die("Produk tidak ditemukan.");
}

require_once 'layouts/header.php';
?>

<main class="container mx-auto px-4 md:px-6 py-8">

    <div class="mb-6">
        <a href="etalase.php" class="inline-flex items-center gap-2 text-gray-600 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-500 font-semibold transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
            </svg>
            Kembali ke Etalase
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12">

            <div class="flex items-center justify-center bg-gray-100 dark:bg-gray-700/50 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                <img src="/toko-hotwheels/assets/images/produk/<?= !empty($produk['gambar']) ? htmlspecialchars($produk['gambar']) : 'default.jpg'; ?>" 
                     alt="<?= htmlspecialchars($produk['nama']); ?>" 
                     class="max-w-full max-h-[450px] object-contain rounded-md">
            </div>

            <div>
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-800 dark:text-white"><?= htmlspecialchars($produk['nama']); ?></h1>
                <p class="text-md text-gray-500 dark:text-gray-400 mt-2">Seri: <?= htmlspecialchars($produk['seri']); ?></p>

                <div class="mt-4">
                    <span class="text-sm text-gray-500">Dijual oleh: </span>
                    <span class="font-semibold text-red-600"><?= htmlspecialchars($produk['nama_penjual']); ?></span>
                </div>

                <p class="text-4xl font-black text-red-600 dark:text-red-500 my-6">
                    Rp <?= number_format($produk['harga'], 0, ',', '.'); ?>
                </p>

                <div class="border-t border-b border-gray-200 dark:border-gray-700 py-4">
                    <h3 class="font-bold mb-2">Deskripsi Produk</h3>
                    <p class="text-gray-600 dark:text-gray-300 whitespace-pre-wrap"><?= htmlspecialchars($produk['deskripsi']); ?></p>
                </div>

                <div class="mt-6">
                    <p class="text-sm text-gray-500">Stok tersisa: <span class="font-bold"><?= $produk['stok']; ?></span></p>
                </div>

                <div class="mt-6 space-y-3">
                    <!-- Tambah ke Keranjang -->
                    <form action="/toko-hotwheels/keranjang/aksi.php" method="POST">
                        <input type="hidden" name="product_id" value="<?= $produk['id']; ?>">
                        <input type="hidden" name="action" value="add">
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg text-lg transition-transform transform hover:scale-105">
                            + Tambah ke Keranjang
                        </button>
                    </form>

                    <!-- Beli Sekarang -->
<form action="/toko-hotwheels/keranjang/aksi.php" method="POST">
    <input type="hidden" name="product_id" value="<?= $produk['id']; ?>">
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="redirect" value="/toko-hotwheels/keranjang/index.php">
    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg text-lg transition-transform transform hover:scale-105">
        🛒 Beli Sekarang
    </button>
</form>

                </div>

            </div>
        </div>
    </div>
</main>

<?php require_once 'layouts/footer.php'; ?>
