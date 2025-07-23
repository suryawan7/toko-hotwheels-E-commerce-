<?php
// 1. Panggil Penjaga Keamanan
require_once '../../core/security.php';
check_is_admin();

// 2. Panggil Koneksi Database dan Header
require_once '../../config/database.php';
require_once '../../layouts/header.php';

// 3. Ambil semua data produk dari database
$query = "SELECT * FROM hotwheels ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="container mx-auto px-6 py-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Kelola Produk Hot Wheels</h2>
        <a href="tambah.php" class="bg-green-500 text-white py-2 px-4 rounded hover:bg-green-600">
            + Tambah Produk Baru
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-x-auto">
        <table class="w-full whitespace-nowrap">
            <thead class="bg-gray-200">
                <tr class="text-left">
                    <th class="px-6 py-3 font-bold">Gambar</th>
                    <th class="px-6 py-3 font-bold">Nama Produk</th>
                    <th class="px-6 py-3 font-bold">Seri</th>
                    <th class="px-6 py-3 font-bold">Harga</th>
                    <th class="px-6 py-3 font-bold">Stok</th>
                    <th class="px-6 py-3 font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($produk = mysqli_fetch_assoc($result)): ?>
                <tr class="border-t">
                    <td class="px-6 py-4">
                        <?php if (!empty($produk['gambar'])): ?>
                            <img src="/toko-hotwheels/assets/images/produk/<?= htmlspecialchars($produk['gambar']); ?>" alt="<?= htmlspecialchars($produk['nama']); ?>" class="h-16 w-16 object-cover rounded">
                        <?php else: ?>
                            <span class="text-gray-400">No Image</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4"><?= htmlspecialchars($produk['nama']); ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($produk['seri']); ?></td>
                    <td class="px-6 py-4">Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($produk['stok']); ?></td>
                    <td class="px-6 py-4">
                        <a href="edit.php?id=<?= $produk['id']; ?>" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</a>
                        <a href="hapus.php?id=<?= $produk['id']; ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// 4. Panggil Footer
require_once '../../layouts/footer.php';
?>