<?php
// 1. Setup & Security
require_once '../core/security.php';
check_is_logged_in();
require_once '../config/database.php';
require_once '../layouts/header.php';

// 2. Validate Order ID and Ownership
if (!isset($_GET['id'])) {
    die("Order ID is missing.");
}
$order_id_midtrans = $_GET['id'];
$user_id = $_SESSION['user_id'];

// 3. Fetch Order Details (and ensure the user owns this order)
$sql_order = "SELECT * FROM orders WHERE order_id_midtrans = ? AND user_id = ?";
$stmt_order = mysqli_prepare($koneksi, $sql_order);
mysqli_stmt_bind_param($stmt_order, "si", $order_id_midtrans, $user_id);
mysqli_stmt_execute($stmt_order);
$result_order = mysqli_stmt_get_result($stmt_order);
$order = mysqli_fetch_assoc($result_order);

if (!$order) {
    die("Order not found or you do not have permission to view it.");
}

// 4. Fetch Order Items
$sql_items = "SELECT * FROM order_items WHERE order_id = ?";
$stmt_items = mysqli_prepare($koneksi, $sql_items);
mysqli_stmt_bind_param($stmt_items, "i", $order['id']);
mysqli_stmt_execute($stmt_items);
$result_items = mysqli_stmt_get_result($stmt_items);
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Order Details</h1>
            <p class="font-mono text-sm text-gray-500 dark:text-gray-400"><?= htmlspecialchars($order['order_id_midtrans']); ?></p>
        </div>
        <a href="my_orders.php" class="text-red-600 dark:text-red-500 font-semibold">‹ Back to My Orders</a>
    </div>

    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 border-b dark:border-gray-700 pb-4 mb-4">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Order Date</p>
                <p class="font-semibold"><?= date('d M Y', strtotime($order['created_at'])); ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Total</p>
                <p class="font-semibold">Rp <?= number_format($order['total_harga'], 0, ',', '.'); ?></p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Status</p>
                <p class="font-semibold">
                    <span class="px-3 py-1 text-xs font-semibold rounded-full 
                        <?php 
                        if ($order['status_pembayaran'] == 'paid') echo 'bg-green-200 text-green-800';
                        elseif ($order['status_pembayaran'] == 'pending') echo 'bg-yellow-200 text-yellow-800';
                        else echo 'bg-red-200 text-red-800'; 
                        ?>">
                        <?= ucfirst($order['status_pembayaran']); ?>
                    </span>
                </p>
            </div>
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
</main>

<?php
require_once '../layouts/footer.php';
?>