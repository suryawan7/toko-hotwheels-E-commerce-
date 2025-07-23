<?php
// admin/pengajuan/index.php
require_once '../../core/security.php';
check_is_admin();
require_once '../../config/database.php';
require_once '../../layouts/header.php';

// Get all pending seller applications
$sql = "SELECT id, username, email FROM users WHERE pengajuan_seller = 'pending'";
$result = mysqli_query($koneksi, $sql);
?>

<main class="container mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-8">Pengajuan Seller</h1>

    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
        <table class="w-full">
            <thead>
                <tr class="text-left border-b dark:border-gray-700">
                    <th class="px-6 py-3">Username</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($user = mysqli_fetch_assoc($result)): ?>
                <tr class="border-b dark:border-gray-700">
                    <td class="px-6 py-4"><?= htmlspecialchars($user['username']); ?></td>
                    <td class="px-6 py-4"><?= htmlspecialchars($user['email']); ?></td>
                    <td class="px-6 py-4 flex space-x-2">
                        <form action="proses_approval.php" method="POST" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?= $user['id']; ?>">
                            <button type="submit" name="action" value="approve" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">Approve</button>
                        </form>
                        <form action="proses_approval.php" method="POST" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?= $user['id']; ?>">
                            <button type="submit" name="action" value="reject" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Reject</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>
<?php require_once '../../layouts/footer.php'; ?>