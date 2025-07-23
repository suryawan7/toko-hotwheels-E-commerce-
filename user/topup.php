<?php
require_once '../core/security.php';
check_is_logged_in();
require_once '../config/database.php';
require_once '../layouts/header.php';
?>

<main class="container mx-auto px-6 py-12">
    <div class="max-w-md mx-auto bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 text-center">Top Up Saldo</h1>
        <form action="proses_topup.php" method="POST">
            <div class="mb-4">
                <label for="jumlah" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jumlah Top Up (Rp)</label>
                <input type="number" id="jumlah" name="jumlah" min="10000" placeholder="Minimal Rp 10.000" required
                       class="w-full mt-1 px-4 py-2 border rounded-md shadow-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600 focus:ring-red-500 focus:border-red-500">
            </div>
            <button type="submit" class="w-full bg-red-700 text-white font-bold py-3 px-6 rounded-lg text-lg hover:bg-red-800 transition">
                Lanjutkan Pembayaran
            </button>
        </form>
    </div>
</main>

<?php
require_once '../layouts/footer.php';
?>