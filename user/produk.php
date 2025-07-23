<?php
// 1. Panggil file yang dibutuhkan
require_once 'config/database.php';
require_once 'layouts/header.php';

// 2. Ambil ID produk dari URL dan pastikan valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='container mx-auto my-8 text-center'><p>Produk tidak valid.</p></div>";
    require_once 'layouts/footer.php';
    exit();
}
$id = (int)$_GET['id'];

// 3. Ambil data produk dari database menggunakan prepared statement
$sql = "SELECT * FROM hotwheels WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$produk = mysqli_fetch_assoc($result);

// Jika produk tidak ditemukan
if (!$produk) {
    echo "<div class='container mx-auto my-8 text-center'><p>Produk tidak ditemukan.</p></div>";
    require_once 'layouts/footer.php';
    exit();
}
?>

<main class="container mx-auto px-6 py-12">
    <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg flex flex-col md:flex-row">
        <div class="md:w-1/2 mb-8 md:mb-0">
            <img src="assets/images/produk/<?= !empty($produk['gambar']) ? htmlspecialchars($produk['gambar']) : 'default.jpg'; ?>" 
                 alt="<?= htmlspecialchars($produk['nama']); ?>" 
                 class="w-full h-auto rounded-lg object-cover">
        </div>

        <div class="md:w-1/2 md:pl-10">
            <h1 class="text-4xl font-black text-gray-800 dark:text-white mb-2 font-serif"><?= htmlspecialchars($produk['nama']); ?></h1>
            <p class="text-gray-500 dark:text-gray-400 mb-6 text-lg">Seri: <?= htmlspecialchars($produk['seri']); ?></p>
            
            <p class="text-4xl font-black text-red-700 dark:text-red-500 mb-6">
                Rp <?= number_format($produk['harga'], 0, ',', '.'); ?>
            </p>

            <div class="mb-6">
                <h3 class="text-lg font-bold mb-2 text-gray-800 dark:text-white">Deskripsi</h3>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed"><?= nl2br(htmlspecialchars($produk['deskripsi'])); ?></p>
            </div>
            
            <p class="text-md text-gray-600 dark:text-gray-300 mb-6">Stok: <span class="font-bold"><?= $produk['stok']; ?></span></p>

            <form action="proses_keranjang.php" method="POST">
                <input type="hidden" name="id_produk" value="<?= $produk['id']; ?>">
                <input type="hidden" name="nama_produk" value="<?= htmlspecialchars($produk['nama']); ?>">
                <input type="hidden" name="harga_produk" value="<?= $produk['harga']; ?>">
                <input type="hidden" name="gambar_produk" value="<?= htmlspecialchars($produk['gambar']); ?>">
                
                <div class="flex items-center mb-4">
                    <label for="jumlah" class="mr-4 font-semibold">Jumlah:</label>
                    <input type="number" id="jumlah" name="jumlah" value="1" min="1" max="<?= $produk['stok']; ?>" class="w-20 px-3 py-2 border rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">
                </div>
                
                <button type="submit" name="tambah_keranjang" class="w-full bg-red-700 text-white font-bold py-3 px-6 rounded-lg text-lg shadow-md hover:bg-red-800 transition">
                    + Tambah ke Keranjang
                </button>
            </form>
        </div>
    </div>
</main>

<?php
require_once 'layouts/footer.php';
?>