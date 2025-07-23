<?php
// 1. Setup & Security
require_once '../core/security.php';
check_is_logged_in();
require_once '../config/database.php';
require_once '../layouts/header.php';

// 2. Get user's top-up history from the correct table (`topups`)
$user_id = $_SESSION['user_id'];
// === INI BAGIAN YANG DIPERBAIKI ===
$sql = "SELECT order_id_midtrans, total_harga, status_pembayaran, created_at 
        FROM topups 
        WHERE user_id = ? 
        ORDER BY created_at DESC";
// =================================
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$topups = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Top Up History</h1>
        <a href="../user/dashboard.php" class="text-red-600 dark:text-red-500 font-semibold">‹ Back to Dashboard</a>
    </div>

    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md overflow-x-auto">
        <table class="w-full whitespace-nowrap">
            <thead class="bg-gray-200 dark:bg-gray-700">
                <tr class="text-left">
                    <th class="px-6 py-3 font-bold">Transaction ID</th>
                    <th class="px-6 py-3 font-bold">Date</th>
                    <th class="px-6 py-3 font-bold">Amount</th>
                    <th class="px-6 py-3 font-bold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <?php if (!empty($topups)): ?>
                    <?php foreach ($topups as $topup): ?>
                    <tr>
                        <td class="px-6 py-4 font-mono text-sm"><?= htmlspecialchars($topup['order_id_midtrans']); ?></td>
                        <td class="px-6 py-4"><?= date('d M Y, H:i', strtotime($topup['created_at'])); ?></td>
                        <td class="px-6 py-4 font-semibold">Rp <?= number_format($topup['total_harga'], 0, ',', '.'); ?></td>
                        <td class="px-6 py-4">
                            <?php
                                // Logic to display different status badges
                                $status = $topup['status_pembayaran'];
                                if ($status == 'paid_topup') {
                                    echo '<span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-200 text-green-800">Successful</span>';
                                } elseif ($status == 'pending_topup') {
                                    echo '<span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-200 text-yellow-800">Pending</span>';
                                } else {
                                    echo '<span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-200 text-gray-800">' . htmlspecialchars($status) . '</span>';
                                }
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center py-8 text-gray-500 dark:text-gray-400">You have no top up history.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php
require_once '../layouts/footer.php';
?>