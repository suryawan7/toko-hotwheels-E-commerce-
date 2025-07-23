<?php
require_once '../../core/security.php';
check_is_admin();
require_once '../../config/database.php';

// Aksi untuk menambah atau menghapus highlight
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    $action = $_POST['action'];
    $new_status = ($action === 'add') ? 1 : 0;

    $stmt = mysqli_prepare($koneksi, "UPDATE hotwheels SET is_highlighted = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $new_status, $product_id);
    mysqli_stmt_execute($stmt);

    // Redirect untuk menghindari resubmit form
    header("Location: highlight.php");
    exit();
}

// Ambil produk yang sudah di-highlight
$highlighted_sql = "SELECT id, nama, gambar FROM hotwheels WHERE is_highlighted = 1";
$highlighted_result = mysqli_query($koneksi, $highlighted_sql);
$highlighted_products = mysqli_fetch_all($highlighted_result, MYSQLI_ASSOC);

// Ambil produk yang belum di-highlight
$available_sql = "SELECT id, nama, gambar FROM hotwheels WHERE is_highlighted = 0 ORDER BY id DESC";
$available_result = mysqli_query($koneksi, $available_sql);
$available_products = mysqli_fetch_all($available_result, MYSQLI_ASSOC);

require_once '../../layouts/header.php';
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800 dark:text-white">Kelola Produk Highlight</h1>
        <a href="../dashboard.php" class="text-red-600 dark:text-red-500 font-semibold text-sm">‹ Kembali ke Dashboard</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Produk Tersedia</h2>
            <div class="space-y-4 max-h-96 overflow-y-auto pr-2">
                <?php if (!empty($available_products)): ?>
                    <?php foreach ($available_products as $product): ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-md">
                            <div class="flex items-center">
                                <img src="/toko-hotwheels/assets/images/produk/<?= htmlspecialchars($product['gambar'] ?: 'default.jpg'); ?>" class="h-10 w-10 object-cover rounded-md mr-4">
                                <span class="font-medium text-sm"><?= htmlspecialchars($product['nama']); ?></span>
                            </div>
                            <form action="highlight.php" method="POST">
                                <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                                <input type="hidden" name="action" value="add">
                                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-1 px-3 rounded text-sm">Tambah</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-gray-500">Semua produk sudah di-highlight.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Produk di Highlight (<?= count($highlighted_products) ?>)</h2>
            <div class="space-y-4 max-h-96 overflow-y-auto pr-2">
                <?php if (!empty($highlighted_products)): ?>
                    <?php foreach ($highlighted_products as $product): ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-md">
                            <div class="flex items-center">
                                <img src="/toko-hotwheels/assets/images/produk/<?= htmlspecialchars($product['gambar'] ?: 'default.jpg'); ?>" class="h-10 w-10 object-cover rounded-md mr-4">
                                <span class="font-medium text-sm"><?= htmlspecialchars($product['nama']); ?></span>
                            </div>
                            <form action="highlight.php" method="POST">
                                <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                                <input type="hidden" name="action" value="remove">
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-3 rounded text-sm">Hapus</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-gray-500">Belum ada produk yang di-highlight.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</main>

<?php
require_once '../../layouts/footer.php';
?>