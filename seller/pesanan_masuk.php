<?php
session_start();
require_once '../core/security.php';
require_once '../config/database.php';

check_is_logged_in();
if ($_SESSION['role'] !== 'seller') {
    header("Location: ../dashboard.php");
    exit();
}
$seller_id = $_SESSION['user_id'];

// Query untuk mengambil pesanan yang statusnya 'baru'
$sql_baru = "SELECT oi.id as order_item_id, oi.nama_produk, oi.jumlah, hw.gambar, o.created_at as tanggal_pesan, u.username as nama_pembeli
             FROM order_items oi
             JOIN orders o ON oi.order_id = o.id
             JOIN users u ON o.user_id = u.id
             JOIN hotwheels hw ON oi.product_id = hw.id
             WHERE hw.seller_id = ? AND oi.status_penjual = 'baru'
             ORDER BY o.created_at DESC";
$stmt_baru = mysqli_prepare($koneksi, $sql_baru);
mysqli_stmt_bind_param($stmt_baru, "i", $seller_id);
mysqli_stmt_execute($stmt_baru);
$pesanan_baru = mysqli_fetch_all(mysqli_stmt_get_result($stmt_baru), MYSQLI_ASSOC);

// Query untuk mengambil pesanan yang statusnya 'diproses'
$sql_diproses = "SELECT oi.id as order_item_id, oi.nama_produk, oi.jumlah, hw.gambar, o.created_at as tanggal_pesan, u.username as nama_pembeli
                 FROM order_items oi
                 JOIN orders o ON oi.order_id = o.id
                 JOIN users u ON o.user_id = u.id
                 JOIN hotwheels hw ON oi.product_id = hw.id
                 WHERE hw.seller_id = ? AND oi.status_penjual = 'diproses'
                 ORDER BY o.created_at DESC";
$stmt_diproses = mysqli_prepare($koneksi, $sql_diproses);
mysqli_stmt_bind_param($stmt_diproses, "i", $seller_id);
mysqli_stmt_execute($stmt_diproses);
$pesanan_diproses = mysqli_fetch_all(mysqli_stmt_get_result($stmt_diproses), MYSQLI_ASSOC);

require_once '../layouts/header.php';
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Manajemen Pesanan</h1>
        <a href="dashboard.php" class="inline-flex items-center gap-2 text-red-600 dark:text-red-500 font-semibold">
            ← Kembali ke Dashboard
        </a>
    </div>
    
    <div class="mb-10">
        <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200 mb-4">Perlu Diproses</h2>
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead class="bg-gray-50 dark:bg-gray-700/50 text-left text-sm text-gray-600 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Produk</th>
                        <th class="px-6 py-3 text-center">Jumlah</th>
                        <th class="px-6 py-3">Pembeli</th>
                        <th class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php if (!empty($pesanan_baru)): ?>
                        <?php foreach ($pesanan_baru as $pesanan): ?>
                        <tr>
                            <td class="px-6 py-4 text-sm whitespace-nowrap"><?= date('d M Y, H:i', strtotime($pesanan['tanggal_pesan'])); ?></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <img src="/toko-hotwheels/assets/images/produk/<?= !empty($pesanan['gambar']) ? htmlspecialchars($pesanan['gambar']) : 'default.jpg'; ?>" class="h-12 w-12 object-cover rounded-md flex-shrink-0" alt="<?= htmlspecialchars($pesanan['nama_produk']); ?>">
                                    <div class="ml-4 font-semibold text-gray-800 dark:text-white"><?= htmlspecialchars($pesanan['nama_produk']); ?></div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center"><?= $pesanan['jumlah']; ?></td>
                            <td class="px-6 py-4 text-sm"><?= htmlspecialchars($pesanan['nama_pembeli']); ?></td>
                            <td class="px-6 py-4">
                                <form action="proses_pesanan.php" method="POST">
                                    <input type="hidden" name="order_item_id" value="<?= $pesanan['order_item_id']; ?>">
                                    <input type="hidden" name="action" value="proses">
                                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-1 px-3 text-sm rounded">Proses</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-10 text-gray-500 dark:text-gray-400">Tidak ada pesanan baru.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200 mb-4">Siap Dikirim</h2>
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead class="bg-gray-50 dark:bg-gray-700/50 text-left text-sm text-gray-600 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Produk</th>
                        <th class="px-6 py-3 text-center">Jumlah</th>
                        <th class="px-6 py-3">Pembeli</th>
                        <th class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                   <?php if (!empty($pesanan_diproses)): ?>
                        <?php foreach ($pesanan_diproses as $pesanan): ?>
                        <tr>
                            <td class="px-6 py-4 text-sm whitespace-nowrap"><?= date('d M Y, H:i', strtotime($pesanan['tanggal_pesan'])); ?></td>
                            <td class="px-6 py-4">
                               <div class="flex items-center">
                                    <img src="/toko-hotwheels/assets/images/produk/<?= !empty($pesanan['gambar']) ? htmlspecialchars($pesanan['gambar']) : 'default.jpg'; ?>" class="h-12 w-12 object-cover rounded-md flex-shrink-0" alt="<?= htmlspecialchars($pesanan['nama_produk']); ?>">
                                    <div class="ml-4 font-semibold text-gray-800 dark:text-white"><?= htmlspecialchars($pesanan['nama_produk']); ?></div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center"><?= $pesanan['jumlah']; ?></td>
                            <td class="px-6 py-4 text-sm"><?= htmlspecialchars($pesanan['nama_pembeli']); ?></td>
                            <td class="px-6 py-4">
                                <form action="proses_pesanan.php" method="POST">
                                    <input type="hidden" name="order_item_id" value="<?= $pesanan['order_item_id']; ?>">
                                    <input type="hidden" name="action" value="kirim">
                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-1 px-3 text-sm rounded">Tandai Dikirim</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-10 text-gray-500 dark:text-gray-400">Tidak ada pesanan yang sedang diproses.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require_once '../layouts/footer.php'; ?>