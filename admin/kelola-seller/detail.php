<?php
// 1. Keamanan & Setup
require_once '../../core/security.php';
check_is_admin();
require_once '../../config/database.php';
require_once '../../layouts/header.php';

// 2. Validasi ID Pengajuan dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}
$submission_id = (int)$_GET['id'];

// 3. Ambil data pengajuan dari database
$sql = "SELECT dp.*, u.username as nama_pemilik, u.email 
        FROM data_pengajuan dp
        JOIN users u ON dp.user_id = u.id 
        WHERE dp.id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $submission_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$submission = mysqli_fetch_assoc($result);

if (!$submission) {
    echo "Pengajuan tidak ditemukan.";
    exit();
}
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Detail Pengajuan Seller</h1>
        <a href="pengajuan_seller.php" class="text-red-600 dark:text-red-500 font-semibold">‹ Kembali ke Daftar Pengajuan</a>
    </div>

    <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h3 class="text-xl font-bold border-b dark:border-gray-700 pb-2 mb-4">Informasi Pemohon</h3>
                <div class="space-y-4 text-gray-700 dark:text-gray-300">
                    <p><strong>Nama Toko:</strong><br><?= htmlspecialchars($submission['nama_toko']); ?></p>
                    <p><strong>Nama Pemilik:</strong><br><?= htmlspecialchars($submission['nama_pemilik']); ?></p>
                    <p><strong>Email:</strong><br><?= htmlspecialchars($submission['email']); ?></p>
                    <p><strong>Nomor HP:</strong><br><?= htmlspecialchars($submission['nomor_hp']); ?></p>
                    <p><strong>Alasan Menjadi Seller:</strong><br><?= nl2br(htmlspecialchars($submission['alasan'])); ?></p>
                    <p><strong>E-commerce Lain:</strong><br><?= !empty($submission['ecommerce_lain']) ? htmlspecialchars($submission['ecommerce_lain']) : '-'; ?></p>
                    <p><strong>Nama Toko Lain:</strong><br><?= !empty($submission['nama_toko_lain']) ? htmlspecialchars($submission['nama_toko_lain']) : '-'; ?></p>
                </div>
            </div>
            <div>
                <h3 class="text-xl font-bold border-b dark:border-gray-700 pb-2 mb-4">Verifikasi Dokumen</h3>
                <p class="font-semibold mb-2">Foto KTP:</p>
                <img src="../../assets/uploads/ktp/<?= htmlspecialchars($submission['poto_ktp']); ?>" alt="Foto KTP" class="rounded-lg shadow-md max-w-sm w-full">
            
                <div class="mt-8 border-t dark:border-gray-700 pt-6">
                    <h3 class="text-xl font-bold mb-4">Tindakan</h3>
                    <form action="proses_verifikasi.php" method="POST" class="flex space-x-4">
                        <input type="hidden" name="submission_id" value="<?= $submission['id']; ?>">
                        <input type="hidden" name="user_id" value="<?= $submission['user_id']; ?>">
                        <button type="submit" name="action" value="setujui" class="w-full bg-green-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-700 transition">Setujui</button>
                        <button type="submit" name="action" value="tolak" class="w-full bg-red-700 text-white font-bold py-3 px-6 rounded-lg hover:bg-red-800 transition">Tolak</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once '../../layouts/footer.php'; ?>