<?php
// 1. Keamanan & Setup
require_once '../../core/security.php';
check_is_admin();
require_once '../../config/database.php';
require_once '../../layouts/header.php';

// 2. Validasi & Ambil Data User dari Database
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}
$id = (int)$_GET['id'];
$stmt = mysqli_prepare($koneksi, "SELECT username, email, role, status FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header('Location: index.php');
    exit();
}
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-8">Edit Pengguna: <?= htmlspecialchars($user['username']); ?></h1>

    <div class="max-w-lg mx-auto bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md">
        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="id" value="<?= $id; ?>">

            <div class="mb-4">
                <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Username</label>
                <input type="text" name="username" id="username" value="<?= htmlspecialchars($user['username']); ?>" required class="mt-1 w-full px-3 py-2 border rounded-md bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                <input type="email" name="email" id="email" value="<?= htmlspecialchars($user['email']); ?>" required class="mt-1 w-full px-3 py-2 border rounded-md bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">
            </div>

            <div class="mb-4">
                <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Role</label>
                <select name="role" id="role" class="mt-1 block w-full py-2 px-3 border rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">
                    <option value="user" <?= $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                    <option value="seller" <?= $user['role'] == 'seller' ? 'selected' : ''; ?>>Seller</option>
                    <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                </select>
            </div>

            <div class="mb-6">
                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                <select name="status" id="status" class="mt-1 block w-full py-2 px-3 border rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">
                    <option value="aktif" <?= $user['status'] == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                    <option value="nonaktif" <?= $user['status'] == 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                </select>
            </div>
            
            <div class="border-t dark:border-gray-700 pt-6">
                 <h3 class="text-lg font-semibold mb-2 text-gray-800 dark:text-white">Ganti Password (Opsional)</h3>
                 <input type="password" name="password" id="password" placeholder="Kosongkan jika tidak ingin diubah" class="mt-1 w-full px-3 py-2 border rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="index.php" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-md hover:bg-gray-400">Batal</a>
                <button type="submit" class="px-4 py-2 bg-red-700 text-white rounded-md hover:bg-red-800">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</main>

<?php require_once '../../layouts/footer.php'; ?>