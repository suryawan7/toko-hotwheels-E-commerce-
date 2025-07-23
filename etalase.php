<?php 
session_start();
require_once 'config/database.php';

// --- LOGIKA PENCARIAN & FILTER ---
$search_query = '';
if (isset($_GET['q'])) {
    $search_query = trim($_GET['q']);
}

// Ambil nilai filter seri dari URL
$selected_seri = '';
if (isset($_GET['seri']) && !empty($_GET['seri'])) {
    $selected_seri = trim($_GET['seri']);
}

$sql = "SELECT * FROM hotwheels WHERE stok > 0";
$params = [];
$types = '';

// Tambahkan kondisi untuk pencarian teks
if (!empty($search_query)) {
    $sql .= " AND (nama LIKE ? OR seri LIKE ?)";
    $search_term = "%" . $search_query . "%";
    $params[] = $search_term;
    $params[] = $search_term;
    $types .= 'ss';
}

// Tambahkan kondisi untuk filter seri
if (!empty($selected_seri)) {
    $sql .= " AND seri = ?";
    $params[] = $selected_seri;
    $types .= 's';
}


$sql .= " ORDER BY id DESC";

$stmt = mysqli_prepare($koneksi, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$produk_list = mysqli_fetch_all($result, MYSQLI_ASSOC);

require_once 'layouts/header.php';
?>

<main class="container mx-auto px-4 md:px-6 py-8">

    <?php if (isset($_SESSION['user_id'])): ?>
    <div class="mb-6">
        <a href="/toko-hotwheels/user/dashboard.php" class="inline-flex items-center gap-2 text-gray-600 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-500 font-semibold transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
            </svg>
            Kembali ke Dashboard
        </a>
    </div>
    <?php endif; ?>
    <div class="mb-8 text-center">
        <h1 class="text-4xl font-extrabold text-gray-800 dark:text-white tracking-tight">Etalase Produk</h1>
        <p class="mt-2 text-lg text-gray-500 dark:text-gray-400">Temukan Hot Wheels favoritmu di sini!</p>
    </div>

    <div class="mb-8 max-w-2xl mx-auto">
        <form action="etalase.php" method="GET" class="flex flex-col sm:flex-row gap-2">
            <input type="text" name="q" value="<?= htmlspecialchars($search_query) ?>" placeholder="Cari nama mobil..." class="w-full px-4 py-2 border border-gray-300 rounded-lg sm:rounded-r-none dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
            
            <select name="seri" class="w-full sm:w-64 px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500" onchange="this.form.submit()">
                <option value="">Semua Seri</option>
                <option value="Reguler" <?= ($selected_seri == 'Reguler') ? 'selected' : '' ?>>Reguler</option>
                <option value="Premium" <?= ($selected_seri == 'Premium') ? 'selected' : '' ?>>Premium</option>
                <option value="Transporter" <?= ($selected_seri == 'Transporter') ? 'selected' : '' ?>>Transporter</option>
                <option value="Silver Series" <?= ($selected_seri == 'Silver Series') ? 'selected' : '' ?>>Silver Series</option>
            </select>
            
            <button type="submit" class="bg-red-600 text-white font-bold py-2 px-4 rounded-lg sm:rounded-l-none hover:bg-red-700">
                Cari
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        <?php if (!empty($produk_list)): ?>
            <?php foreach ($produk_list as $produk): ?>
                <div class="product-card bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden flex flex-col group transition-transform duration-300 hover:-translate-y-2">
                    <a href="produk.php?id=<?= $produk['id']; ?>" class="relative">
                        <img src="/toko-hotwheels/assets/images/produk/<?= !empty($produk['gambar']) ? htmlspecialchars($produk['gambar']) : 'default.jpg'; ?>" 
                             alt="<?= htmlspecialchars($produk['nama']); ?>" class="product-image h-56 w-full object-cover">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
                            <form action="/toko-hotwheels/keranjang/aksi.php" method="POST" class="inline-block" onclick="event.stopPropagation();">
                                <input type="hidden" name="product_id" value="<?= $produk['id']; ?>">
                                <input type="hidden" name="action" value="add">
                                <button type="submit" class="text-white font-bold bg-red-600 hover:bg-red-700 py-2 px-4 rounded-lg shadow-md">
                                    + Tambah ke Keranjang
                                </button>
                            </form>
                        </div>
                    </a>
                    <a href="produk.php?id=<?= $produk['id']; ?>" class="p-4 flex flex-col flex-grow">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white truncate" title="<?= htmlspecialchars($produk['nama']); ?>"><?= htmlspecialchars($produk['nama']); ?></h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400"><?= htmlspecialchars($produk['seri']); ?></p>
                        <div class="mt-4 flex-grow"></div> 
                        <div class="flex justify-between items-center">
                            <p class="text-xl font-extrabold text-red-600 dark:text-red-500">
                                Rp <?= number_format($produk['harga'], 0, ',', '.'); ?>
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Stok: <?= $produk['stok']; ?></p>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md text-center">
                <h2 class="text-2xl font-semibold mb-2">
                    <?php if (!empty($search_query) || !empty($selected_seri)): ?>
                        Produk Tidak Ditemukan
                    <?php else: ?>
                        Belum Ada Produk
                    <?php endif; ?>
                </h2>
                <p class="text-gray-500 dark:text-gray-400">
                    <?php if (!empty($search_query) || !empty($selected_seri)): ?>
                        Tidak ada produk yang cocok dengan kriteria pencarian Anda.
                    <?php else: ?>
                        Etalase masih kosong. Silakan cek kembali nanti.
                    <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once 'layouts/footer.php'; ?>

<script>
document.querySelectorAll('form[action$="keranjang/aksi.php"]').forEach(form => {
    form.addEventListener('submit', function (e) {
        const card = form.closest('.product-card');
        const img = card.querySelector('.product-image');
        const cartIcon = document.getElementById('cart-icon');
        if (!cartIcon || !img) return;

        // ... sisa script animasi ...
        const clone = img.cloneNode(true);
        const rect = img.getBoundingClientRect();
        const cartRect = cartIcon.getBoundingClientRect();

        clone.style.position = 'fixed';
        clone.style.top = rect.top + 'px';
        clone.style.left = rect.left + 'px';
        clone.style.width = rect.width + 'px';
        clone.style.height = rect.height + 'px';
        clone.style.transition = 'all 0.75s ease-in-out';
        clone.style.zIndex = 1000;

        document.body.appendChild(clone);

        setTimeout(() => {
            clone.style.top = cartRect.top + 'px';
            clone.style.left = cartRect.left + 'px';
            clone.style.width = '30px';
            clone.style.height = '30px';
            clone.style.opacity = 0.4;
        }, 10);

        setTimeout(() => {
            clone.remove();
            cartIcon.classList.add('animate-bounce');
            setTimeout(() => cartIcon.classList.remove('animate-bounce'), 500);
        }, 800);
    });
});
</script>