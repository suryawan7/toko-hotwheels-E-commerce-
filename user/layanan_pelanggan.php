<?php
// 1. Keamanan & Setup
require_once '../core/security.php';
check_is_logged_in();
require_once '../config/database.php';
require_once '../layouts/header.php'; // Menggunakan header yang sama

// 2. Logika proses form
$pesan_sukses = '';
$pesan_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $subjek = trim($_POST['subjek']);
    $pesan = trim($_POST['pesan']);

    if (empty($subjek) || empty($pesan)) {
        $pesan_error = "Subjek dan Pesan tidak boleh kosong.";
    } else {
        $sql = "INSERT INTO customer_service (user_id, subjek, pesan) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "iss", $user_id, $subjek, $pesan);
        if (mysqli_stmt_execute($stmt)) {
            $pesan_sukses = "Pesan Anda telah berhasil dikirim. Tim kami akan segera merespon.";
        } else {
            $pesan_error = "Terjadi kesalahan. Silakan coba lagi.";
        }
    }
}
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <div class="max-w-2xl mx-auto bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">Hubungi Layanan Pelanggan</h1>
        <p class="text-gray-500 dark:text-gray-400 mb-6">Punya pertanyaan atau masalah? Sampaikan kepada kami.</p>

        <?php if ($pesan_sukses): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Berhasil!</strong>
                <span class="block sm:inline"><?= htmlspecialchars($pesan_sukses); ?></span>
            </div>
            <a href="dashboard.php" class="text-red-600 dark:text-red-500 hover:underline">&larr; Kembali ke Dashboard</a>
        <?php elseif ($pesan_error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Gagal!</strong>
                <span class="block sm:inline"><?= htmlspecialchars($pesan_error); ?></span>
            </div>
        <?php endif; ?>

        <?php if (!$pesan_sukses): ?>
        <form action="layanan_pelanggan.php" method="POST">
            <div class="mb-4">
                <label for="subjek" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Subjek</label>
                <select id="subjek" name="subjek" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500" required>
                    <option value="">-- Pilih Subjek --</option>
                    <option value="Masalah Pembayaran/Top Up">Masalah Pembayaran/Top Up</option>
                    <option value="Pertanyaan Mengenai Produk">Pertanyaan Mengenai Produk</option>
                    <option value="Kendala Pengiriman">Kendala Pengiriman</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="mb-6">
                <label for="pesan" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Pesan Anda</label>
                <textarea id="pesan" name="pesan" rows="6" class="w-full px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="Jelaskan pertanyaan atau masalah Anda di sini..." required></textarea>
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg focus:outline-none focus:shadow-outline">
                    Kirim Pesan
                </button>
                <a href="dashboard.php" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Batal</a>
            </div>
        </form>
        <?php endif; ?>
    </div>
</main>

<?php require_once '../layouts/footer.php'; ?>