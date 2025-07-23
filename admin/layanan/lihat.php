<?php
require_once '../../core/security.php';
check_is_admin();
require_once '../../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];

// Proses update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $status_baru = $_POST['status'];
    $update_sql = "UPDATE customer_service SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $update_sql);
    mysqli_stmt_bind_param($stmt, "si", $status_baru, $id);
    mysqli_stmt_execute($stmt);
    header("Location: lihat.php?id=$id&status_updated=1");
    exit();
}

// Ambil detail pesan
$sql = "SELECT cs.*, u.username, u.email 
        FROM customer_service cs
        JOIN users u ON cs.user_id = u.id
        WHERE cs.id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pesan = mysqli_fetch_assoc($result);

if (!$pesan) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Detail Pesan #<?= $pesan['id']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="flex min-h-screen">
    <aside class="w-64 bg-white shadow-lg flex flex-col">
       <div class="p-6">
            <h2 class="text-2xl font-bold text-gray-800">Admin Panel</h2>
        </div>
        <nav class="flex-1 px-4">
            <a href="../dashboard.php" class="block py-2.5 px-4 text-gray-700 hover:bg-gray-200 rounded mt-1">📊 Dashboard</a>
            <a href="../pengguna/index.php" class="block py-2.5 px-4 text-gray-700 hover:bg-gray-200 rounded mt-1">👥 Kelola User</a>
            <a href="../kelola-seller/index.php" class="block py-2.5 px-4 text-gray-700 hover:bg-gray-200 rounded mt-1">🛒 Kelola Seller</a>
            <a href="index.php" class="block py-2.5 px-4 font-semibold text-white bg-red-600 rounded">💬 Layanan Pelanggan</a>
        </nav>
    </aside>

    <main class="flex-1 p-6">
        <a href="index.php" class="text-red-600 hover:underline mb-6 inline-block">&larr; Kembali ke Daftar Pesan</a>
        <h1 class="text-3xl font-bold mb-4">Detail Pesan Tiket #<?= $pesan['id']; ?></h1>

        <?php if (isset($_GET['status_updated'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                Status berhasil diperbarui.
            </div>
        <?php endif; ?>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 pb-6 border-b">
                <div>
                    <h4 class="font-bold text-gray-700">Pengirim</h4>
                    <p><?= htmlspecialchars($pesan['username']); ?> (<?= htmlspecialchars($pesan['email']); ?>)</p>
                </div>
                <div>
                    <h4 class="font-bold text-gray-700">Tanggal Kirim</h4>
                    <p><?= date('d M Y, H:i', strtotime($pesan['tanggal_kirim'])); ?></p>
                </div>
                <div>
                    <h4 class="font-bold text-gray-700">Status Saat Ini</h4>
                    <p><?= htmlspecialchars($pesan['status']); ?></p>
                </div>
            </div>

            <div class="mb-6">
                <h4 class="font-bold text-gray-700 text-lg">Subjek: <?= htmlspecialchars($pesan['subjek']); ?></h4>
                <div class="mt-2 p-4 bg-gray-50 rounded-lg whitespace-pre-wrap">
                    <?= htmlspecialchars($pesan['pesan']); ?>
                </div>
            </div>

            <div>
                <h4 class="font-bold text-gray-700 mb-2">Ubah Status Tiket</h4>
                <form action="lihat.php?id=<?= $id; ?>" method="POST">
                    <select name="status" class="px-3 py-2 border border-gray-300 rounded-md">
                        <option value="Baru" <?= $pesan['status'] == 'Baru' ? 'selected' : ''; ?>>Baru</option>
                        <option value="Dibalas" <?= $pesan['status'] == 'Dibalas' ? 'selected' : ''; ?>>Dibalas</option>
                        <option value="Selesai" <?= $pesan['status'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                    </select>
                    <button type="submit" class="bg-red-600 text-white font-bold py-2 px-4 rounded-md ml-2 hover:bg-red-700">
                        Update Status
                    </button>
                </form>
            </div>
        </div>
    </main>
</div>
</body>
</html>