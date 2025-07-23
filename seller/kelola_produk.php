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

$seller_id = $_SESSION['user_id'];

// Ambil semua produk yang dimiliki oleh seller ini dari database
$stmt = mysqli_prepare($koneksi, "SELECT * FROM hotwheels WHERE seller_id = ? ORDER BY id DESC");
mysqli_stmt_bind_param($stmt, "i", $seller_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$produk_list = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Memanggil header
require_once '../layouts/header.php';
?>

<main class="container mx-auto px-4 md:px-6 py-8">
        <a href="/toko-hotwheels/user/dashboard.php" class="inline-flex items-center gap-2 text-gray-600 dark:text-gray-300 hover:text-red-600 font-semibold mb-6">
        ← Kembali ke Dashboard
    </a>
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Kelola Produk Saya</h1>
            <p class="mt-1 text-gray-500 dark:text-gray-400">Lihat, tambah, edit, atau hapus produk Anda di sini.</p>
        </div>
        <a href="tambah_produk.php" class="flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition-transform transform hover:scale-105">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Tambah Produk Baru
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-900/50">
                <tr class="text-left text-gray-600 dark:text-gray-300">
                    <th class="px-6 py-4 font-semibold text-sm">Gambar</th>
                    <th class="px-6 py-4 font-semibold text-sm">Nama Produk</th>
                    <th class="px-6 py-4 font-semibold text-sm">Harga</th>
                    <th class="px-6 py-4 font-semibold text-sm">Stok</th>
                    <th class="px-6 py-4 font-semibold text-sm">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <?php if (!empty($produk_list)): ?>
                    <?php foreach ($produk_list as $produk): ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-150">
                        <td class="px-6 py-4">
                            <img src="/toko-hotwheels/assets/images/produk/<?= !empty($produk['gambar']) ? htmlspecialchars($produk['gambar']) : 'default.jpg'; ?>" 
                                 alt="<?= htmlspecialchars($produk['nama']); ?>" class="h-16 w-16 object-cover rounded-md border-2 border-gray-200 dark:border-gray-700">
                        </td>
                        <td class="px-6 py-4 align-middle">
                            <p class="font-bold text-gray-800 dark:text-gray-100"><?= htmlspecialchars($produk['nama']); ?></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400"><?= htmlspecialchars($produk['seri']); ?></p>
                        </td>
                        <td class="px-6 py-4 align-middle font-medium text-gray-700 dark:text-gray-300">
                            Rp <?= number_format($produk['harga'], 0, ',', '.'); ?>
                        </td>
                        <td class="px-6 py-4 align-middle text-gray-700 dark:text-gray-300">
                            <?= $produk['stok']; ?>
                        </td>
                        <td class="px-6 py-4 align-middle">
                            <div class="flex items-center gap-4">
                                <a href="edit_produk.php?id=<?= $produk['id']; ?>" class="flex items-center gap-1 text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 font-semibold text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" /><path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                    </svg>
                                    Edit
                                </a>
                                <a href="hapus_produk.php?id=<?= $produk['id']; ?>" class="flex items-center gap-1 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 font-semibold text-sm" onclick="return confirm('Anda yakin ingin menghapus produk ini secara permanen?')">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                    Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-16">
                            <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <h3 class="mt-2 text-lg font-medium text-gray-800 dark:text-white">Belum Ada Produk</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Mulai jual produk pertama Anda sekarang juga.</p>
                            <div class="mt-6">
                                <a href="tambah_produk.php" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700">
                                    + Tambah Produk
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php
require_once '../layouts/footer.php';
?>