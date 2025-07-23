<?php
session_start();
require_once '../core/security.php';
require_once '../config/database.php';

// Keamanan: Pastikan yang mengakses adalah user yang sudah login dan perannya seller
check_is_logged_in();
if ($_SESSION['role'] !== 'seller') {
    // Jika bukan seller, tendang ke dashboard utama
    header("Location: ../dashboard.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

// --- PENGAMBILAN DATA STATISTIK ---

// 1. Total Pendapatan (dari pesanan yang statusnya 'selesai')
$stmt_pendapatan = mysqli_prepare($koneksi, 
    "SELECT SUM(oi.harga * oi.jumlah) as total_pendapatan 
     FROM order_items oi 
     JOIN hotwheels hw ON oi.product_id = hw.id 
     WHERE hw.seller_id = ? AND oi.status_penjual = 'selesai'");
mysqli_stmt_bind_param($stmt_pendapatan, "i", $seller_id);
mysqli_stmt_execute($stmt_pendapatan);
$result_pendapatan = mysqli_stmt_get_result($stmt_pendapatan);
$pendapatan = mysqli_fetch_assoc($result_pendapatan)['total_pendapatan'] ?? 0;

// 2. Jumlah Pesanan Baru (yang statusnya 'baru')
$stmt_pesanan_baru = mysqli_prepare($koneksi,
    "SELECT COUNT(oi.id) as jumlah_pesanan_baru
     FROM order_items oi
     JOIN hotwheels hw ON oi.product_id = hw.id
     WHERE hw.seller_id = ? AND oi.status_penjual = 'baru'");
mysqli_stmt_bind_param($stmt_pesanan_baru, "i", $seller_id);
mysqli_stmt_execute($stmt_pesanan_baru);
$result_pesanan_baru = mysqli_stmt_get_result($stmt_pesanan_baru);
$pesanan_baru = mysqli_fetch_assoc($result_pesanan_baru)['jumlah_pesanan_baru'] ?? 0;

// 3. Jumlah Produk Aktif
$stmt_produk = mysqli_prepare($koneksi, "SELECT COUNT(id) as jumlah_produk FROM hotwheels WHERE seller_id = ?");
mysqli_stmt_bind_param($stmt_produk, "i", $seller_id);
mysqli_stmt_execute($stmt_produk);
$result_produk = mysqli_stmt_get_result($stmt_produk);
$total_produk = mysqli_fetch_assoc($result_produk)['jumlah_produk'] ?? 0;

// 4. Daftar 5 Pesanan Terbaru (PERBAIKAN: Menambahkan hw.gambar)
$stmt_recent_orders = mysqli_prepare($koneksi,
    "SELECT oi.nama_produk, oi.jumlah, o.created_at, hw.gambar
     FROM order_items oi
     JOIN hotwheels hw ON oi.product_id = hw.id
     JOIN orders o ON oi.order_id = o.id
     WHERE hw.seller_id = ? AND oi.status_penjual = 'baru'
     ORDER BY o.created_at DESC LIMIT 5");
mysqli_stmt_bind_param($stmt_recent_orders, "i", $seller_id);
mysqli_stmt_execute($stmt_recent_orders);
$recent_orders = mysqli_stmt_get_result($stmt_recent_orders);

// Memanggil header
require_once '../layouts/header.php';
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-6">Seller Dashboard</h1>

    <?php if ($pesanan_baru > 0): ?>
    <div class="bg-blue-100 dark:bg-blue-900/50 border-l-4 border-blue-500 text-blue-700 dark:text-blue-200 p-4 rounded-lg shadow-md mb-6" role="alert">
        <div class="flex items-center">
            <div class="py-1">
                <svg class="fill-current h-6 w-6 text-blue-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                    <path d="M10 2a6 6 0 00-6 6v3.586l-1.707 1.707A1 1 0 003 15h14a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                </svg>
            </div>
            <div>
                <p class="font-bold">
                    Anda memiliki <?= $pesanan_baru ?> pesanan baru yang perlu diproses!
                </p>
                <p class="text-sm">
                    Segera proses pesanan yang masuk untuk menjaga kepuasan pelanggan. 
                    <a href="pesanan_masuk.php" class="font-semibold underline hover:text-blue-800 dark:hover:text-white">Klik di sini untuk melihat</a>.
                </p>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <h2 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Pendapatan</h2>
            <p class="text-3xl font-bold text-gray-800 dark:text-white mt-1">Rp <?= number_format($pendapatan, 0, ',', '.'); ?></p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <h2 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pesanan Baru</h2>
            <p class="text-3xl font-bold text-gray-800 dark:text-white mt-1"><?= $pesanan_baru; ?></p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <h2 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Produk Dijual</h2>
            <p class="text-3xl font-bold text-gray-800 dark:text-white mt-1"><?= $total_produk; ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <a href="kelola_produk.php" class="bg-red-600 hover:bg-red-700 text-white p-6 rounded-lg shadow-md flex items-center justify-center text-lg font-bold">
            📦 Kelola Produk
        </a>
        <a href="pesanan_masuk.php" class="bg-blue-600 hover:bg-blue-700 text-white p-6 rounded-lg shadow-md flex items-center justify-center text-lg font-bold">
            📥 Pesanan Masuk
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Pesanan Terbaru (Perlu Diproses)</h2>
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr class="text-left">
                        <th class="px-6 py-3 font-bold text-gray-600 dark:text-gray-300">Produk</th>
                        <th class="px-6 py-3 font-bold text-gray-600 dark:text-gray-300">Jumlah</th>
                        <th class="px-6 py-3 font-bold text-gray-600 dark:text-gray-300">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php if (mysqli_num_rows($recent_orders) > 0): ?>
                        <?php while($order = mysqli_fetch_assoc($recent_orders)): ?>
                        <tr>
                            <td class="px-6 py-4">
                                <div class="flex items-center text-sm">
                                    <div class="relative h-12 w-12 flex-shrink-0">
                                        <img class="h-full w-full rounded-md object-cover" src="/toko-hotwheels/assets/images/produk/<?= !empty($order['gambar']) ? htmlspecialchars($order['gambar']) : 'default.jpg'; ?>" alt="<?= htmlspecialchars($order['nama_produk']); ?>">
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-gray-900 dark:text-white font-semibold">
                                            <?= htmlspecialchars($order['nama_produk']); ?>
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4"><?= $order['jumlah']; ?></td>
                            <td class="px-6 py-4"><?= date('d M Y, H:i', strtotime($order['created_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center py-8 text-gray-500 dark:text-gray-400">Tidak ada pesanan baru.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php
require_once '../layouts/footer.php';
?>