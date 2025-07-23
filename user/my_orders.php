<?php
// 1. Setup & Security
require_once '../core/security.php';
check_is_logged_in();
require_once '../config/database.php';
require_once '../layouts/header.php';

// 2. Get user's orders from the database
$user_id = $_SESSION['user_id'];
// Query is updated to exclude top-ups from this page
$sql = "SELECT order_id_midtrans, total_harga, status_pembayaran, created_at FROM orders WHERE user_id = ? AND order_id_midtrans NOT LIKE 'TOPUP-%' ORDER BY created_at DESC";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$orders = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">My Orders</h1>
        <a href="dashboard.php" class="text-red-600 dark:text-red-500 font-semibold">‹ Back to Dashboard</a>
    </div>

    <?php if (empty($orders)): ?>
        <div class="text-center py-16 text-gray-500 dark:text-gray-400">
            <p>You have no order history yet.</p>
            <a href="/toko-hotwheels/etalase.php" class="mt-4 inline-block bg-red-700 text-white font-bold py-2 px-6 rounded-md hover:bg-red-800 transition">
                Start Shopping
            </a>
        </div>
    <?php else: ?>
        <div class="hidden md:block bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead class="bg-gray-200 dark:bg-gray-700">
                    <tr class="text-left">
                        <th class="px-6 py-3 font-bold">Order ID</th>
                        <th class="px-6 py-3 font-bold">Date</th>
                        <th class="px-6 py-3 font-bold">Total</th>
                        <th class="px-6 py-3 font-bold">Status</th>
                        <th class="px-6 py-3 font-bold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td class="px-6 py-4 font-mono text-sm"><?= htmlspecialchars($order['order_id_midtrans']); ?></td>
                        <td class="px-6 py-4"><?= date('d M Y, H:i', strtotime($order['created_at'])); ?></td>
                        <td class="px-6 py-4">Rp <?= number_format($order['total_harga'], 0, ',', '.'); ?></td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                <?php 
                                if ($order['status_pembayaran'] == 'paid') echo 'bg-green-200 text-green-800';
                                elseif ($order['status_pembayaran'] == 'pending') echo 'bg-yellow-200 text-yellow-800';
                                else echo 'bg-red-200 text-red-800'; 
                                ?>">
                                <?= ucfirst($order['status_pembayaran']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="order_detail.php?id=<?= htmlspecialchars($order['order_id_midtrans']); ?>" class="text-indigo-600 dark:text-indigo-400 hover:underline font-semibold">Details</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="md:hidden space-y-4">
            <?php foreach ($orders as $order): ?>
            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-md border-l-4 
                <?php 
                if ($order['status_pembayaran'] == 'paid') echo 'border-green-500';
                elseif ($order['status_pembayaran'] == 'pending') echo 'border-yellow-500';
                else echo 'border-red-500'; 
                ?>">
                <div class="flex justify-between items-center mb-2">
                    <span class="font-mono text-sm font-semibold text-gray-700 dark:text-gray-200"><?= htmlspecialchars($order['order_id_midtrans']); ?></span>
                    <span class="px-3 py-1 text-xs font-semibold rounded-full 
                        <?php 
                        if ($order['status_pembayaran'] == 'paid') echo 'bg-green-200 text-green-800';
                        elseif ($order['status_pembayaran'] == 'pending') echo 'bg-yellow-200 text-yellow-800';
                        else echo 'bg-red-200 text-red-800'; 
                        ?>">
                        <?= ucfirst($order['status_pembayaran']); ?>
                    </span>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-2"><?= date('d M Y, H:i', strtotime($order['created_at'])); ?></p>
                <div class="flex justify-between items-center mt-4">
                    <span class="text-lg font-bold text-gray-800 dark:text-white">Rp <?= number_format($order['total_harga'], 0, ',', '.'); ?></span>
                    <a href="order_detail.php?id=<?= htmlspecialchars($order['order_id_midtrans']); ?>" class="text-indigo-600 dark:text-indigo-400 hover:underline font-semibold">Details</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php
require_once '../layouts/footer.php';
?>