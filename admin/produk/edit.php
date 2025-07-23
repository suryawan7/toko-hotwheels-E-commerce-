<?php
// Panggil semua file yang dibutuhkan
require_once '../../core/security.php';
check_is_admin();
require_once '../../config/database.php';
require_once '../../layouts/header.php';

// Ambil ID produk dari URL
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}
$id = (int)$_GET['id'];

// Ambil data produk dari database
$sql = "SELECT * FROM hotwheels WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$produk = mysqli_fetch_assoc($result);

// Jika produk tidak ditemukan, kembali ke halaman utama
if (!$produk) {
    header('Location: index.php');
    exit();
}
?>

<div class="container mx-auto px-6 py-8">
    <h2 class="text-2xl font-bold mb-6">Edit Produk: <?= htmlspecialchars($produk['nama']); ?></h2>

    <form action="proses_edit.php" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-lg shadow-md">
        <input type="hidden" name="id" value="<?= $produk['id']; ?>">
        <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($produk['gambar']); ?>">

        <div class="mb-4">
            <label for="nama" class="block text-gray-700 font-bold mb-2">Nama Produk:</label>
            <input type="text" id="nama" name="nama" required class="w-full px-3 py-2 border rounded" value="<?= htmlspecialchars($produk['nama']); ?>">
        </div>

        <div class="mb-4">
            <label for="seri" class="block text-gray-700 font-bold mb-2">Seri:</label>
            <input type="text" id="seri" name="seri" class="w-full px-3 py-2 border rounded" value="<?= htmlspecialchars($produk['seri']); ?>">
        </div>

        <div class="mb-4">
            <label for="harga" class="block text-gray-700 font-bold mb-2">Harga:</label>
            <input type="number" id="harga" name="harga" required class="w-full px-3 py-2 border rounded" value="<?= $produk['harga']; ?>">
        </div>

        <div class="mb-4">
            <label for="stok" class="block text-gray-700 font-bold mb-2">Stok:</label>
            <input type="number" id="stok" name="stok" required class="w-full px-3 py-2 border rounded" value="<?= $produk['stok']; ?>">
        </div>

        <div class="mb-4">
            <label for="deskripsi" class="block text-gray-700 font-bold mb-2">Deskripsi:</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="w-full px-3 py-2 border rounded"><?= htmlspecialchars($produk['deskripsi']); ?></textarea>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Gambar Saat Ini:</label>
            <?php if (!empty($produk['gambar'])): ?>
                <img src="/toko-hotwheels/assets/images/produk/<?= htmlspecialchars($produk['gambar']); ?>" alt="Gambar Produk" class="h-32 w-32 object-cover rounded mb-4">
            <?php else: ?>
                <p class="text-gray-500">Tidak ada gambar.</p>
            <?php endif; ?>
            <label for="gambar" class="block text-gray-700 font-bold mb-2">Ganti Gambar (Opsional):</label>
            <input type="file" id="gambar" name="gambar" accept="image/*" class="w-full">
        </div>
        
        <div class="flex items-center">
            <button type="submit" name="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Update Produk
            </button>
            <a href="index.php" class="ml-4 text-gray-600 hover:text-gray-800">Batal</a>
        </div>
    </form>
</div>

<?php
require_once '../../layouts/footer.php';
?>