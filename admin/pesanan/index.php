<?php
// 1. Setup & Security
require_once '../../core/security.php';
check_is_admin();
require_once '../../config/database.php';
require_once '../../layouts/header.php';

// 2. Logic for filtering
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$sql = "SELECT orders.*, users.username 
        FROM orders 
        JOIN users ON orders.user_id = users.id";

if ($filter == 'produk') {
    $sql .= " WHERE orders.order_id_midtrans NOT LIKE 'TOPUP-%'";
} elseif ($filter == 'topup') {
    $sql .= " WHERE orders.order_id_midtrans LIKE 'TOPUP-%'";
}

$sql .= " ORDER BY orders.created_at DESC";
$result = mysqli_query($koneksi, $sql);
$orders = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-4 md:mb-0">Manage Orders</h1>
        <div class="flex space-x-2">
            <a href="index.php?filter=all" class="px-4 py-2 text-sm font-semibold rounded-md <?= $filter == 'all' ? 'bg-red-700 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200'; ?>">All Orders</a>
            <a href="index.php?filter=produk" class="px-4 py-2 text-sm font-semibold rounded-md <?= $filter == 'produk' ? 'bg-red-700 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200'; ?>">Product Orders</a>
            <a href="index.php?filter=topup" class="px-4 py-2 text-sm font-semibold rounded-md <?= $filter == 'topup' ? 'bg-red-700 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200'; ?>">Top Up History</a>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md overflow-x-auto">
        <table class="w-full whitespace-nowrap">
            <thead class="bg-gray-200 dark:bg-gray-700">
                <tr class="text-left">
                    <th class="px-6 py-3 font-bold">Order ID</th>
                    <th class="px-6 py-3 font-bold">Customer</th>
                    <th class="px-6 py-3 font-bold">Date</th>
                    <th class="px-6 py-3 font-bold">Jenis</th> <th class="px-6 py-3 font-bold">Total</th>
                    <th class="px-6 py-3 font-bold">Status</th>
                    <th class="px-6 py-3 font-bold">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td class="px-6 py-4 font-mono text-sm"><?= htmlspecialchars($order['order_id_midtrans']); ?></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($order['username']); ?></td>
                        <td class="px-6 py-4"><?= date('d M Y, H:i', strtotime($order['created_at'])); ?></td>
                        <td class="px-6 py-4">
                            <?php if (strpos($order['order_id_midtrans'], 'TOPUP-') === 0): ?>
                                <span class="font-semibold text-blue-600 dark:text-blue-400">Top Up</span>
                            <?php else: ?>
                                <span class="text-gray-600 dark:text-gray-300">Produk</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">Rp <?= number_format($order['total_harga'], 0, ',', '.'); ?></td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                <?php 
                                if ($order['status_pembayaran'] == 'paid') echo 'bg-green-200 text-green-800';
                                elseif (strpos($order['status_pembayaran'], 'topup') !== false) echo 'bg-blue-200 text-blue-800';
                                elseif ($order['status_pembayaran'] == 'pending') echo 'bg-yellow-200 text-yellow-800';
                                else echo 'bg-red-200 text-red-800'; 
                                ?>">
                                <?= ucfirst(str_replace('_', ' ', $order['status_pembayaran'])); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="detail.php?id=<?= htmlspecialchars($order['order_id_midtrans']); ?>" class="text-indigo-600 dark:text-indigo-400 hover:underline font-semibold">Details</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-8 text-gray-500 dark:text-gray-400">No orders found for this filter.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php
require_once '../../layouts/footer.php';
?>