<?php
require_once '../../core/security.php';
check_is_admin();
require_once '../../config/database.php';
require_once '../../layouts/header.php';

// Ambil semua pengajuan seller yang masih menunggu verifikasi
$query = mysqli_query($koneksi, "
    SELECT dp.*, u.username, u.email
    FROM data_pengajuan dp
    JOIN users u ON dp.user_id = u.id
    WHERE dp.status = 'menunggu_verifikasi'
    ORDER BY dp.id DESC
");

$data_pengajuan = mysqli_fetch_all($query, MYSQLI_ASSOC);
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Pengajuan Menjadi Seller</h1>

    <?php if (count($data_pengajuan) > 0): ?>
        <div class="overflow-x-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
            <table class="w-full border border-gray-300 dark:border-gray-700 text-sm">
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-white">
                    <tr>
                        <th class="border px-4 py-2">No</th>
                        <th class="border px-4 py-2">Username</th>
                        <th class="border px-4 py-2">Email</th>
                        <th class="border px-4 py-2">Nama Toko</th>
                        <th class="border px-4 py-2">No HP</th>
                        <th class="border px-4 py-2">Alasan</th>
                        <th class="border px-4 py-2">KTP</th>
                        <th class="border px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_pengajuan as $i => $row): ?>
                        <tr class="border-t dark:border-gray-700 text-gray-800 dark:text-white">
                            <td class="border px-4 py-2"><?= $i + 1 ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($row['username']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($row['email']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($row['nama_toko']) ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($row['nomor_hp']) ?></td>
                            <td class="border px-4 py-2"><?= nl2br(htmlspecialchars($row['alasan'])) ?></td>
                            <td class="border px-4 py-2 text-center">
                                <?php
                                    $ktp_file = htmlspecialchars($row['foto_ktp']);
                                    $ktp_path = "ktp/" . $ktp_file;
                                    $full_path = __DIR__ . "/" . $ktp_path;
                                ?>
                                <?php if (!empty($ktp_file) && file_exists($full_path)): ?>
                                    <img src="<?= $ktp_path ?>" alt="Foto KTP" class="w-32 h-auto border rounded shadow" />
                                <?php else: ?>
                                    <span class="text-red-600">Tidak tersedia</span>
                                <?php endif; ?>
                            </td>
                            <td class="border px-4 py-2 space-y-2">
                                <form action="proses_verifikasi.php" method="post">
                                    <input type="hidden" name="submission_id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
                                    <input type="hidden" name="action" value="setujui">
                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">Terima</button>
                                </form>
                                <form action="proses_verifikasi.php" method="post">
                                    <input type="hidden" name="submission_id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
                                    <input type="hidden" name="action" value="tolak">
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">Tolak</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="bg-yellow-100 text-yellow-800 p-4 rounded-lg">Tidak ada pengajuan seller saat ini.</div>
    <?php endif ?>
</main>

<?php require_once '../../layouts/footer.php'; ?>
