<?php
require_once '../core/security.php';
check_is_logged_in();
require_once '../config/database.php';
require_once '../layouts/header.php';

$user_id = $_SESSION['user_id'];
$stmt = mysqli_prepare($koneksi, "SELECT role, pengajuan_seller FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
?>

<main class="container mx-auto px-6 py-12">
    <div class="max-w-2xl mx-auto bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-2 text-center">Pengajuan Menjadi Seller</h1>

        <div class="text-center mb-6">
            <a href="../user/dashboard.php" class="inline-block bg-gray-200 text-gray-800 dark:bg-gray-700 dark:text-white px-4 py-2 rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                ← Kembali ke Dashboard
            </a>
        </div>

        <?php if ($user['role'] === 'seller'): ?>
            <div class="p-4 text-green-800 bg-green-100 dark:bg-green-200 rounded-lg text-center">
                <p class="font-semibold">Anda sudah menjadi seorang Seller!</p>
            </div>
        <?php elseif ($user['pengajuan_seller'] === 'pending'): ?>
            <div class="p-4 text-yellow-800 bg-yellow-100 dark:bg-yellow-200 rounded-lg text-center">
                <p class="font-semibold">Pengajuan Anda sedang ditinjau.</p>
            </div>
        <?php else: ?>
            <form action="proses_pengajuan.php" method="POST" enctype="multipart/form-data" class="space-y-6">
                <div>
                    <label for="nama_toko" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Toko Anda</label>
                    <input type="text" id="nama_toko" name="nama_toko" required class="w-full mt-1 px-4 py-2 border rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">
                </div>
                <div>
                    <label for="nomor_hp" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nomor HP Aktif</label>
                    <input type="text" id="nomor_hp" name="nomor_hp" required class="w-full mt-1 px-4 py-2 border rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">
                </div>
                <div>
                    <label for="poto_ktp" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Foto KTP</label>
                    <input type="file" id="poto_ktp" name="poto_ktp" required accept="image/*" class="w-full mt-1 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-red-100 file:text-red-700 hover:file:bg-red-200">
                </div>

                <!-- Pertanyaan e-commerce -->
                <div>
                    <label for="pernah_ecommerce" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Apakah Anda pernah jualan di e-commerce lain?</label>
                    <select id="pernah_ecommerce" name="pernah_ecommerce" onchange="toggleEcommerceFields()" class="w-full mt-1 px-4 py-2 border rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">
                        <option value="no">Tidak</option>
                        <option value="yes">Iya</option>
                    </select>
                </div>

                <div id="ecommerce_fields" style="display: none;">
                    <div class="mt-4">
                        <label for="ecommerce_lain" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Platform e-commerce yang pernah digunakan</label>
                        <input type="text" id="ecommerce_lain" name="ecommerce_lain" placeholder="Contoh: Tokopedia, Shopee" class="w-full mt-1 px-4 py-2 border rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">
                    </div>
                    <div class="mt-4">
                        <label for="nama_toko_lain" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Toko di Platform Tersebut</label>
                        <input type="text" id="nama_toko_lain" name="nama_toko_lain" placeholder="Contoh: TokoHotwheels88" class="w-full mt-1 px-4 py-2 border rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600">
                    </div>
                </div>

                <div>
                    <label for="alasan" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Alasan ingin menjadi seller</label>
                    <textarea id="alasan" name="alasan" rows="4" required class="w-full mt-1 px-4 py-2 border rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 border-gray-300 dark:border-gray-600"></textarea>
                </div>

                <button type="submit" class="w-full bg-red-700 text-white font-bold py-3 px-6 rounded-lg hover:bg-red-800 transition">
                    Kirim Pengajuan
                </button>
            </form>

            <div class="text-center mt-6">
                <a href="../user/dashboard.php" class="inline-block bg-gray-200 text-gray-800 dark:bg-gray-700 dark:text-white px-4 py-2 rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                    ← Kembali ke Dashboard
                </a>
            </div>

            <script>
                function toggleEcommerceFields() {
                    const select = document.getElementById("pernah_ecommerce");
                    const fields = document.getElementById("ecommerce_fields");
                    fields.style.display = select.value === "yes" ? "block" : "none";
                }

                document.addEventListener("DOMContentLoaded", toggleEcommerceFields);
            </script>
        <?php endif; ?>
    </div>
</main>

<?php require_once '../layouts/footer.php'; ?>
