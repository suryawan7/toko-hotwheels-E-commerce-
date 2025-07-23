<?php
session_start();
require_once '../core/security.php';
require_once '../config/database.php';

// Keamanan: Hanya untuk Admin
check_is_logged_in();
if ($_SESSION['role'] !== 'admin') {
    die("Akses ditolak.");
}

// Ambil semua produk dan gabungkan dengan nama penjualnya
$sql = "SELECT hw.*, u.username as nama_penjual FROM hotwheels hw 
        JOIN users u ON hw.seller_id = u.id 
        ORDER BY hw.id DESC";
$result = mysqli_query($koneksi, $sql);
$semua_produk = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Gunakan layout dashboard
require_once '../layouts/header_dashboard.php'; 
?>

<main class="flex-grow p-6">
    <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-6">Manajemen Produk Unggulan</h1>

    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md overflow-x-auto">
        <table class="w-full whitespace-nowrap">
            <thead class="bg-gray-200 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 font-bold text-left">Produk</th>
                    <th class="px-4 py-3 font-bold text-left">Penjual</th>
                    <th class="px-4 py-3 font-bold text-center">Status</th>
                    <th class="px-4 py-3 font-bold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <?php foreach ($semua_produk as $produk): ?>
                <tr>
                    <td class="px-4 py-3 font-semibold"><?= htmlspecialchars($produk['nama']); ?></td>
                    <td class="px-4 py-3"><?= htmlspecialchars($produk['nama_penjual']); ?></td>
                    <td class="px-4 py-3 text-center">
                        <?php if ($produk['is_highlighted']): ?>
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-200 text-green-800">Unggulan</span>
                        <?php else: ?>
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-200 text-gray-800">Biasa</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <?php if ($produk['is_highlighted']): ?>
                            <a href="aksi_highlight.php?id=<?= $produk['id'] ?>&action=unhighlight" class="text-yellow-600 hover:text-yellow-800 font-semibold text-sm">
                                Batal Highlight
                            </a>
                        <?php else: ?>
                             <a href="aksi_highlight.php?id=<?= $produk['id'] ?>&action=highlight" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                Jadikan Highlight
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<?php require_once '../layouts/footer_dashboard.php'; ?>