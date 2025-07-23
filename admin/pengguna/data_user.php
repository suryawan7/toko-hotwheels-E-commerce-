<?php
// 1. Security & Setup
require_once '../../core/security.php';
check_is_admin();
require_once '../../config/database.php';
require_once '../../layouts/header.php';

// 2. Logic for Search & Filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter_role = isset($_GET['role']) ? $_GET['role'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

$sql = "SELECT id, username, email, role, status FROM users";
$conditions = [];
$params = [];
$types = '';

if (!empty($search)) {
    $conditions[] = "(username LIKE ? OR email LIKE ?)";
    $search_like = "%" . $search . "%";
    $params[] = $search_like;
    $params[] = $search_like;
    $types .= 'ss';
}

if (!empty($filter_role)) {
    $conditions[] = "role = ?";
    $params[] = $filter_role;
    $types .= 's';
}

if (!empty($filter_status)) {
    $conditions[] = "status = ?";
    $params[] = $filter_status;
    $types .= 's';
}

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY id DESC";

$stmt = mysqli_prepare($koneksi, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-8">Kelola Pengguna</h1>

    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-md mb-8">
        <form action="" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cari Nama / Email</label>
                <input type="text" name="search" id="search" value="<?= htmlspecialchars($search); ?>" class="mt-1 w-full px-3 py-2 border rounded-md shadow-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600 focus:ring-red-500 focus:border-red-500">
            </div>
            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Filter Role</label>
                <select name="role" id="role" class="mt-1 block w-full py-2 px-3 border rounded-md shadow-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600 focus:ring-red-500 focus:border-red-500">
                    <option value="">Semua Role</option>
                    <option value="user" <?= $filter_role == 'user' ? 'selected' : ''; ?>>User</option>
                    <option value="admin" <?= $filter_role == 'admin' ? 'selected' : ''; ?>>Admin</option>
                    <option value="seller" <?= $filter_role == 'seller' ? 'selected' : ''; ?>>Seller</option>
                </select>
            </div>

<div class="flex space-x-2">
    <button type="submit" class="w-full bg-red-700 text-white font-semibold py-2 px-4 rounded-md hover:bg-red-800">Filter</button>
    <a href="data_user.php" class="w-full text-center bg-gray-300 dark:bg-gray-600 text-gray-800 dark:text-gray-200 font-semibold py-2 px-4 rounded-md hover:bg-gray-400">Reset</a>
</div>

        </form>
    </div>

    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md overflow-x-auto">
        <table class="w-full whitespace-nowrap">
            <thead class="bg-gray-200 dark:bg-gray-700">
                <tr class="text-left">
                    <th class="px-6 py-3 font-bold">Nama</th>
                    <th class="px-6 py-3 font-bold">Email</th>
                    <th class="px-6 py-3 font-bold">Role</th>
                    <th class="px-6 py-3 font-bold">Status</th>
                    <th class="px-6 py-3 font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td class="px-6 py-4 font-semibold"><?= htmlspecialchars($user['username']); ?></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($user['email']); ?></td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                <?php 
                                if ($user['role'] == 'admin') echo 'bg-red-200 text-red-800';
                                elseif ($user['role'] == 'seller') echo 'bg-purple-200 text-purple-800';
                                else echo 'bg-blue-200 text-blue-800'; 
                                ?>">
                                <?= ucfirst($user['role']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                             <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                <?= $user['status'] == 'aktif' ? 'bg-green-200 text-green-800' : 'bg-gray-200 text-gray-800'; ?>">
                                <?= ucfirst($user['status']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="edit.php?id=<?= $user['id']; ?>" class="text-indigo-600 dark:text-indigo-400 hover:underline mr-4">Edit</a>
                            <a href="hapus.php?id=<?= $user['id']; ?>" class="text-red-600 dark:text-red-400 hover:underline" onclick="return confirm('Anda yakin ingin menghapus user ini?');">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-8 text-gray-500 dark:text-gray-400">Tidak ada pengguna yang ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php
require_once '../../layouts/footer.php';
?>