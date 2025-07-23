<?php
session_start();
require_once '../core/security.php';
require_once '../config/database.php';

check_is_logged_in();
$user_id = $_SESSION['user_id'];

// Ambil data pesanan user dengan JOIN ke tabel hotwheels untuk mengambil gambar
$sql = "SELECT
            oi.id as order_item_id,
            oi.nama_produk,
            oi.jumlah,
            oi.harga,
            oi.status_penjual,
            h.gambar,
            o.id as order_id,
            o.created_at
        FROM order_items oi
        JOIN orders o ON oi.order_id = o.id
        JOIN hotwheels h ON oi.product_id = h.id
        WHERE o.user_id = ?
        ORDER BY o.created_at DESC, o.id DESC";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order_items = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Kelompokkan per order
$grouped_orders = [];
foreach ($order_items as $item) {
    $grouped_orders[$item['order_id']]['items'][] = $item;
    $grouped_orders[$item['order_id']]['order_date'] = $item['created_at'];
}

require_once '../layouts/header.php';
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-6">Riwayat Pembelian</h1>

    <a href="/toko-hotwheels/user/dashboard.php" class="inline-flex items-center gap-2 text-gray-600 dark:text-gray-300 hover:text-red-600 font-semibold mb-6">
        ← Kembali ke Dashboard
    </a>

    <?php if (empty($grouped_orders)): ?>
        <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md text-center">
            <h2 class="text-2xl font-semibold mb-2">Belum Ada Pesanan</h2>
            <p class="text-gray-500 dark:text-gray-400 mb-6">Semua pesanan Anda akan muncul di sini.</p>
            <a href="/toko-hotwheels/etalase.php" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg">Jelajahi Produk</a>
        </div>
    <?php else: ?>
        <div class="space-y-10">
            <?php foreach ($grouped_orders as $order_id => $order_data): ?>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                <div class="mb-4 border-b pb-3 border-gray-300 dark:border-gray-700">
                    <h2 class="text-lg font-bold text-gray-800 dark:text-white">Pesanan #<?= $order_id ?></h2>
                    <p class="text-sm text-gray-500">Tanggal: <?= date('d F Y, H:i', strtotime($order_data['order_date'])) ?></p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full table-auto text-sm">
                        <thead>
                            <tr class="text-left text-gray-600 dark:text-gray-300 border-b">
                                <th class="py-2">Produk</th>
                                <th class="py-2">Jumlah</th>
                                <th class="py-2">Harga</th>
                                <th class="py-2">Status</th>
                                <th class="py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order_data['items'] as $item): ?>
                            <tr class="border-b dark:border-gray-700">
                                <td class="py-3">
                                    <div class="flex items-center gap-4">
                                        <img src="/toko-hotwheels/assets/images/produk/<?= htmlspecialchars($item['gambar'] ?? 'default.jpg') ?>"
                                             alt="<?= htmlspecialchars($item['nama_produk']) ?>"
                                             class="h-16 w-16 object-cover rounded-md">
                                        <div>
                                            <span class="font-bold text-gray-900 dark:text-white"><?= htmlspecialchars($item['nama_produk']) ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3"><?= $item['jumlah'] ?></td>
                                <td class="py-3">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                <td class="py-3">
                                    <?php
                                        $status = $item['status_penjual'];
                                        $badge = '';
                                        $deskripsi = '';
                                        if ($status == 'baru') {
                                            $badge = '<span class="bg-yellow-200 text-yellow-800 px-3 py-1 text-xs font-semibold rounded-full">Baru</span>';
                                            $deskripsi = 'Pesanan baru dibuat dan menunggu diproses.';
                                        } elseif ($status == 'diproses') {
                                            $badge = '<span class="bg-blue-200 text-blue-800 px-3 py-1 text-xs font-semibold rounded-full">Diproses</span>';
                                            $deskripsi = 'Penjual sedang mempersiapkan produk Anda.';
                                        } elseif ($status == 'dikirim') {
                                            $badge = '<span class="bg-green-200 text-green-800 px-3 py-1 text-xs font-semibold rounded-full">Dikirim</span>';
                                            $deskripsi = 'Produk telah dikirim, harap tunggu sampai tiba.';
                                        } elseif ($status == 'selesai') {
                                            $badge = '<span class="bg-purple-200 text-purple-800 px-3 py-1 text-xs font-semibold rounded-full">Selesai</span>';
                                            $deskripsi = 'Pesanan telah diterima dan selesai.';
                                        } else {
                                            $badge = '<span class="bg-gray-200 text-gray-800 px-3 py-1 text-xs font-semibold rounded-full">'.ucfirst($status).'</span>';
                                            $deskripsi = 'Status pesanan tidak diketahui.';
                                        }

                                        echo $badge;
                                        echo '<div class="text-xs mt-1 text-gray-500 dark:text-gray-400">'.$deskripsi.'</div>';
                                    ?>
                                </td>
                                <td class="py-3">
                                    <?php if ($status == 'dikirim'): ?>
                                        <form action="konfirmasi_penerimaan.php" method="POST">
                                            <input type="hidden" name="order_item_id" value="<?= $item['order_item_id'] ?>">
                                            <button type="submit" class="text-xs bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded">
                                                Pesanan Diterima
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-400">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php require_once '../layouts/footer.php'; ?>
