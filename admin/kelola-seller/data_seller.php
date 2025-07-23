<?php
// 1. Keamanan & Setup
require_once '../../core/security.php';
check_is_admin();
require_once '../../config/database.php';
// Perbaikan: Menggunakan nama file layout yang seharusnya ada
require_once '../../layouts/header.php'; 

// 2. Ambil data semua seller yang AKTIF
$sql = "SELECT data_pengajuan.*, users.username as nama_pemilik, users.email 
        FROM data_pengajuan 
        JOIN users ON data_pengajuan.user_id = users.id 
        WHERE data_pengajuan.status = 'aktif'
        ORDER BY data_pengajuan.tanggal_bergabung DESC, data_pengajuan.id DESC";
$result = mysqli_query($koneksi, $sql);
$data_seller = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800 dark:text-white">Data Seller Aktif</h1>
        <a href="index.php" class="text-red-600 dark:text-red-500 font-semibold text-sm">‹ Kembali</a>
    </div>

    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md overflow-x-auto">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-100 dark:bg-gray-700 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                    <th class="px-5 py-3 border-b-2 border-gray-200 dark:border-gray-600">No</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 dark:border-gray-600">Nama Pemilik</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 dark:border-gray-600">Email</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 dark:border-gray-600">Nama Toko</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 dark:border-gray-600">Nomor HP</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 dark:border-gray-600">Status</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 dark:border-gray-600">Tanggal Bergabung</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_seller)): ?>
                    <?php foreach ($data_seller as $i => $data): ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-5 py-4 border-b border-gray-200 dark:border-gray-600 text-sm"><?= $i + 1; ?></td>
                        <td class="px-5 py-4 border-b border-gray-200 dark:border-gray-600 text-sm"><?= htmlspecialchars($data['nama_pemilik']); ?></td>
                        <td class="px-5 py-4 border-b border-gray-200 dark:border-gray-600 text-sm"><?= htmlspecialchars($data['email']); ?></td>
                        <td class="px-5 py-4 border-b border-gray-200 dark:border-gray-600 text-sm font-medium"><?= htmlspecialchars($data['nama_toko']); ?></td>
                        <td class="px-5 py-4 border-b border-gray-200 dark:border-gray-600 text-sm"><?= htmlspecialchars($data['nomor_hp']); ?></td>
                        <td class="px-5 py-4 border-b border-gray-200 dark:border-gray-600 text-sm">
                            <span class="capitalize px-3 py-1 font-semibold rounded-full text-xs bg-green-200 text-green-800">
                                <?= htmlspecialchars($data['status']); ?>
                            </span>
                        </td>
                        <td class="px-5 py-4 border-b border-gray-200 dark:border-gray-600 text-sm">
                            <?= !empty($data['tanggal_bergabung']) ? date('d M Y', strtotime($data['tanggal_bergabung'])) : '-'; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-10 text-gray-500 dark:text-gray-400">
                            Tidak ada data seller yang aktif saat ini.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php 
// Perbaikan: Menggunakan nama file layout yang seharusnya ada
require_once '../../layouts/footer.php'; 
?>