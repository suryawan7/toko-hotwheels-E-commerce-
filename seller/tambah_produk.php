<?php
session_start();
require_once '../core/security.php';
require_once '../config/database.php';

// Keamanan: Pastikan yang mengakses adalah seller
check_is_logged_in();
if ($_SESSION['role'] !== 'seller') {
    header("Location: ../dashboard.php");
    exit();
}

require_once '../layouts/header.php';
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Tambah Produk Baru</h1>
        <a href="kelola_produk.php" class="text-red-600 dark:text-red-500 font-semibold">‹ Kembali ke Kelola Produk</a>
    </div>

    <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md max-w-2xl mx-auto">
        <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
            
            <div class="mb-4">
                <label for="nama" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Nama Produk:</label>
                <input type="text" id="nama" name="nama" required class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>

            <div class="mb-4">
                <label for="seri" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Seri:</label>
                <select id="seri" name="seri" required class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="" disabled selected>-- Pilih Seri Produk --</option>
                    <option value="Reguler">Reguler</option>
                    <option value="Premium">Premium</option>
                    <option value="Transporter">Transporter</option>
                    <option value="Silver Series">Silver Series</option>
                </select>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="harga" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Harga (Rp):</label>
                    <input type="number" id="harga" name="harga" required class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label for="stok" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Stok:</label>
                    <input type="number" id="stok" name="stok" required class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>
            </div>

            <div class="mb-4">
                <label for="deskripsi" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Deskripsi:</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500"></textarea>
            </div>
            
            <div class="mb-6">
                <label for="gambar" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Gambar Produk:</label>
                <input type="file" id="gambar" name="gambar" accept="image/png, image/jpeg, image/jpg" class="w-full text-gray-700 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-red-100 dark:file:bg-red-800 file:text-red-700 dark:file:text-red-200 hover:file:bg-red-200">
            </div>

            <div>
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg transition-transform transform hover:scale-105">
                    Simpan Produk
                </button>
            </div>

        </form>
    </div>
</main>

<?php
require_once '../layouts/footer.php';
?>