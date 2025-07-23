<?php
// ... (PHP code at the top remains the same) ...
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Order Details</h1>
            <p class="font-mono text-sm text-gray-500 dark:text-gray-400"><?= htmlspecialchars($order['order_id_midtrans']); ?></p>
        </div>
        <a href="index.php" class="text-red-600 dark:text-red-500 font-semibold">‹ Back to Order List</a>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'update_sukses'): ?>
        <div class="p-4 mb-4 text-sm text-green-800 bg-green-100 dark:bg-green-200 dark:text-green-800 rounded-lg" role="alert">
            Order status has been successfully updated!
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 border-b dark:border-gray-700 pb-4 mb-4">
                </div>
            <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Items in this Order</h2>
            <div class="space-y-4">
                <?php while ($item = mysqli_fetch_assoc($result_items)): ?>
                <div class="flex items-center justify-between p-2 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700">
                    <div class="flex items-center">
                        <p class="font-semibold text-gray-500 dark:text-gray-400 mr-4"><?= $item['jumlah']; ?>x</p>
                        <div>
                            <p class="font-bold"><?= htmlspecialchars($item['nama_produk']); ?></p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Rp <?= number_format($item['harga'], 0, ',', '.'); ?> / item</p>
                        </div>
                    </div>
                    <p class="font-semibold">Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.'); ?></p>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Process Order</h2>
                <form action="proses_update_status.php" method="POST">
                    <input type="hidden" name="order_id_midtrans" value="<?= htmlspecialchars($order['order_id_midtrans']); ?>">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Change Order Status</label>
                        <select id="status" name="status" class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500">
                            <option value="paid" <?= $order['status_pembayaran'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                            <option value="diproses" <?= $order['status_pembayaran'] == 'diproses' ? 'selected' : ''; ?>>Processing</option>
                            <option value="dikirim" <?= $order['status_pembayaran'] == 'dikirim' ? 'selected' : ''; ?>>Shipped</option>
                            <option value="selesai" <?= $order['status_pembayaran'] == 'selesai' ? 'selected' : ''; ?>>Completed</option>
                            <option value="dibatalkan" <?= $order['status_pembayaran'] == 'dibatalkan' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <button type="submit" class="mt-4 w-full bg-red-700 text-white font-bold py-2 px-4 rounded-md hover:bg-red-800 transition">
                        Update Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php
require_once '../../layouts/footer.php';
?>