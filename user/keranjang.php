<?php
require_once 'config/database.php';
require_once 'layouts/header.php';
check_is_logged_in();

$keranjang = isset($_SESSION['keranjang']) ? $_SESSION['keranjang'] : [];
$total_harga = 0;
?>

<main class="container mx-auto px-6 py-12">
    <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-8">Keranjang Belanja Anda</h1>

    <?php if (empty($keranjang)): ?>
        <p class="text-center text-gray-600 dark:text-gray-300">Keranjang Anda masih kosong.</p>
    <?php else: ?>
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th class="py-2">Produk</th>
                        <th class="py-2">Harga</th>
                        <th class="py-2">Jumlah</th>
                        <th class="py-2 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($keranjang as $id => $item): ?>
                    <tr class="border-b dark:border-gray-700">
                        <td class="py-4 flex items-center">
                            <img src="assets/images/produk/<?= htmlspecialchars($item['gambar']); ?>" class="h-16 w-16 mr-4 object-cover rounded">
                            <span><?= htmlspecialchars($item['nama']); ?></span>
                        </td>
                        <td>Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                        <td><?= $item['jumlah']; ?></td>
                        <td class="text-right">Rp 
                            <?php
                            $subtotal = $item['harga'] * $item['jumlah'];
                            $total_harga += $subtotal;
                            echo number_format($subtotal, 0, ',', '.');
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="text-right mt-8">
                <p class="text-2xl font-bold">Total: Rp <?= number_format($total_harga, 0, ',', '.'); ?></p>
                <a href="checkout.php" class="inline-block mt-4 bg-red-700 text-white font-bold py-3 px-8 rounded-md text-lg hover:bg-red-800 transition">
                    Lanjut ke Checkout
                </a>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php require_once 'layouts/footer.php'; ?>