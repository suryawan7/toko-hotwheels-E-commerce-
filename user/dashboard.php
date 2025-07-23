<?php
// 1. Keamanan & Setup
require_once '../core/security.php';
check_is_logged_in();
require_once '../config/database.php';

// 2. Ambil data user
$user_id = $_SESSION['user_id'];
$stmt_user = mysqli_prepare($koneksi, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt_user, "i", $user_id);
mysqli_stmt_execute($stmt_user);
$user_result = mysqli_stmt_get_result($stmt_user);
$user = mysqli_fetch_assoc($user_result);

// 3. Ambil data produk highlight
$highlight_query = "SELECT * FROM hotwheels WHERE is_highlighted = 1 ORDER BY id DESC";
$highlight_result = mysqli_query($koneksi, $highlight_query);
$highlight_products = mysqli_fetch_all($highlight_result, MYSQLI_ASSOC);

// 4. Ambil data produk untuk etalase di dashboard (misal, 8 produk terbaru)
$etalase_query = "SELECT * FROM hotwheels WHERE stok > 0 ORDER BY id DESC LIMIT 8";
$etalase_result = mysqli_query($koneksi, $etalase_query);
$etalase_products = mysqli_fetch_all($etalase_result, MYSQLI_ASSOC);

// 5. Hitung item di keranjang untuk notifikasi
$jumlah_item_keranjang = 0;
if (isset($_SESSION['keranjang']) && is_array($_SESSION['keranjang'])) {
    $jumlah_item_keranjang = count($_SESSION['keranjang']);
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= htmlspecialchars($user['username']); ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script> tailwind.config = { darkMode: 'class' } </script>
    <style> 
        body { font-family: 'Noto Sans JP', sans-serif; }
        @keyframes scroll {
            0% { transform: translateX(0); }
            /* PERBAIKAN: Menambahkan 2rem (mx-4) ke dalam kalkulasi pergeseran
               untuk membuat loop animasi berjalan mulus.
            */
            100% { transform: translateX(calc((-250px - 2rem) * <?= count($highlight_products) ?>)); }
        }
        .animate-scroll { animation: scroll 40s linear infinite; }
        .fade-in-on-scroll { opacity: 0; transform: translateY(20px); transition: opacity 0.5s ease-out, transform 0.5s ease-out; }
        .fade-in-on-scroll.is-visible { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900">

<div class="relative min-h-screen md:flex">
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/60 z-20 md:hidden hidden"></div>

    <aside id="sidebar" class="w-64 flex-shrink-0 bg-white dark:bg-gray-800 border-r dark:border-gray-700 fixed inset-y-0 left-0 z-30 transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-200 ease-in-out flex flex-col">
        <div class="p-6">
            <a href="/toko-hotwheels/index.php">
                <img src="/toko-hotwheels/assets/images/layout/logo.png" alt="TokoHW Logo" class="h-10 w-auto">
            </a>
        </div>
        <nav class="mt-6 px-4 flex-grow">
            <ul>
                <li><a href="dashboard.php" class="flex items-center px-4 py-2 text-white bg-red-700 rounded-md">
                    <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>Dashboard</a></li>
                
                <li class="mt-2">
                    <a href="/toko-hotwheels/keranjang/" class="flex items-center justify-between px-4 py-2 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-md transform hover:-translate-y-0.5 transition">
                        <div class="flex items-center">
                            <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            <span>Keranjang</span>
                        </div>
                        <?php if ($jumlah_item_keranjang > 0): ?>
                            <span class="bg-red-600 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">
                                <?= $jumlah_item_keranjang; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>
                
                <li class="mt-2"><a href="riwayat_pembelian.php" class="flex items-center px-4 py-2 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-md transform hover:-translate-y-0.5 transition">
                    <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>Pesananku</a></li>
                <li class="mt-2"><a href="riwayat_topup.php" class="flex items-center px-4 py-2 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-md transform hover:-translate-y-0.5 transition">
                    <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    Top Up History</a></li>
                <li class="mt-2"><a href="layanan_pelanggan.php" class="flex items-center px-4 py-2 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-md transform hover:-translate-y-0.5 transition">
                    <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    Customer Service
                </a></li>
                
                <?php if ($user['role'] === 'user'): ?>
                <li class="mt-2"><a href="menjadi_seller.php" class="flex items-center px-4 py-2 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-md transform hover:-translate-y-0.5 transition">
                    <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    Menjadi Seller
                </a></li>
                <?php endif; ?>

                <?php if ($user['role'] === 'seller'): ?>
                <li class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <span class="px-4 text-xs font-semibold text-gray-400 uppercase">Seller Menu</span>
                </li>
                <li class="mt-2"><a href="/toko-hotwheels/seller/dashboard.php" class="flex items-center px-4 py-2 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-md transform hover:-translate-y-0.5 transition">
                    <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    Tokoku
                </a></li>
                <?php endif; ?>
                </ul>
        </nav>
        <div class="px-4 pb-4 mt-auto">
            <div class="border-t dark:border-gray-700 pt-4">
                <button id="theme-toggle" class="w-full flex items-center px-4 py-2 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-md">
                    <svg id="theme-toggle-sun-icon" class="h-6 w-6 mr-3 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <svg id="theme-toggle-moon-icon" class="h-6 w-6 mr-3 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    Switch Mode
                </button>
                <a href="/toko-hotwheels/auth/logout.php" class="flex items-center mt-2 px-4 py-2 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-md">
                    <svg class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>Logout</a>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="flex justify-between items-center p-6 md:hidden border-b dark:border-gray-700 bg-white dark:bg-gray-800">
            <button id="sidebar-toggle" class="text-gray-500 dark:text-gray-400 focus:outline-none">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 6H20M4 12H20M4 18H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <h1 class="text-xl font-bold text-gray-800 dark:text-white">Dashboard</h1>
        </header>

        <main class="flex-1 p-6 md:p-10 overflow-y-auto">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 dark:text-white hidden md:block">Welcome, <?= htmlspecialchars($user['username']); ?>!</h1>
            <p class="text-gray-500 dark:text-gray-400 hidden md:block">Here's your dashboard summary.</p>


            <div class="fade-in-on-scroll mt-10">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Product Highlights</h2>
                <?php if (!empty($highlight_products)): ?>
                    <div class="relative w-full overflow-hidden [mask-image:_linear-gradient(to_right,transparent_0,_black_128px,_black_calc(100%-200px),transparent_100%)]">
                        <div class="flex w-max animate-scroll hover:[animation-play-state:paused]">
                            <?php foreach (array_merge($highlight_products, $highlight_products) as $produk): ?>
                                <div class="flex-shrink-0 w-[250px] h-48 mx-4">
                                    <a href="../produk.php?id=<?= $produk['id']; ?>" class="block bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden border border-gray-200 dark:border-gray-700 group h-full">
                                        <img src="../assets/images/produk/<?= !empty($produk['gambar']) ? htmlspecialchars($produk['gambar']) : 'default.jpg'; ?>" 
                                             alt="<?= htmlspecialchars($produk['nama']); ?>" 
                                             class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center text-gray-500 dark:text-gray-400 p-8 bg-white dark:bg-gray-800 rounded-lg">
                        Tidak ada produk highlight. Admin dapat menambahkannya di panel admin.
                    </div>
                <?php endif; ?>
            </div>

            <div class="fade-in-on-scroll mt-10">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Jelajahi Etalase</h2>
                    <a href="/toko-hotwheels/etalase.php" class="text-red-600 dark:text-red-500 font-semibold hover:underline">
                        Lihat Semua &rarr;
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <?php if (!empty($etalase_products)): ?>
                        <?php foreach ($etalase_products as $produk): ?>
                            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden flex flex-col group transition-transform duration-300 hover:-translate-y-1 border border-gray-200 dark:border-gray-700">
                                <a href="../produk.php?id=<?= $produk['id']; ?>" class="relative block">
                                    <img src="../assets/images/produk/<?= !empty($produk['gambar']) ? htmlspecialchars($produk['gambar']) : 'default.jpg'; ?>" 
                                         alt="<?= htmlspecialchars($produk['nama']); ?>" class="h-52 w-full object-cover">
                                </a>
                                <div class="p-4 flex flex-col flex-grow">
                                    <h3 class="text-md font-bold text-gray-800 dark:text-white truncate" title="<?= htmlspecialchars($produk['nama']); ?>">
                                        <a href="../produk.php?id=<?= $produk['id']; ?>" class="hover:underline"><?= htmlspecialchars($produk['nama']); ?></a>
                                    </h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-2"><?= htmlspecialchars($produk['seri']); ?></p>
                                    <div class="mt-auto flex justify-between items-center pt-2">
                                        <p class="text-lg font-extrabold text-red-600 dark:text-red-500">
                                            Rp <?= number_format($produk['harga'], 0, ',', '.'); ?>
                                        </p>
                                        <form action="/toko-hotwheels/keranjang/aksi.php" method="POST" class="inline-block">
                                            <input type="hidden" name="product_id" value="<?= $produk['id']; ?>">
                                            <input type="hidden" name="action" value="add">
                                            <button type="submit" title="Tambah ke Keranjang" class="text-white bg-red-600 hover:bg-red-700 p-2 rounded-full shadow-md transition-transform transform group-hover:scale-110">
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="col-span-full text-center text-gray-500 dark:text-gray-400 py-8">
                            Belum ada produk di etalase.
                        </p>
                    <?php endif; ?>
                </div>
            </div>

        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // --- DARK MODE & MOBILE SIDEBAR LOGIC ---
    const themeToggleBtn = document.getElementById('theme-toggle');
    const sunIcon = document.getElementById('theme-toggle-sun-icon');
    const moonIcon = document.getElementById('theme-toggle-moon-icon');
    const htmlEl = document.documentElement;

    function toggleTheme() {
        htmlEl.classList.toggle('dark');
        const isDarkMode = htmlEl.classList.contains('dark');
        localStorage.setItem('theme', isDarkMode ? 'dark' : 'light');
        updateIcons();
    }

    function updateIcons() {
        if (htmlEl.classList.contains('dark')) {
            sunIcon.classList.remove('hidden');
            moonIcon.classList.add('hidden');
        } else {
            sunIcon.classList.add('hidden');
            moonIcon.classList.remove('hidden');
        }
    }
    if(themeToggleBtn) {
        themeToggleBtn.addEventListener('click', toggleTheme);
    }

    const savedTheme = localStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
        htmlEl.classList.add('dark');
    }
    updateIcons();

    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebar-overlay');

    function toggleSidebar() {
        sidebar.classList.toggle('-translate-x-full');
        sidebar.classList.toggle('translate-x-0');
        sidebarOverlay.classList.toggle('hidden');
    }

    if(sidebarToggle) {
        sidebarToggle.addEventListener('click', toggleSidebar);
    }
    if(sidebarOverlay) {
        sidebarOverlay.addEventListener('click', toggleSidebar);
    }
    
    // --- SCROLL ANIMATION LOGIC ---
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
            }
        });
    }, {
        threshold: 0.1
    });

    const sectionsToAnimate = document.querySelectorAll('.fade-in-on-scroll');
    sectionsToAnimate.forEach(section => {
        observer.observe(section);
    });
});
</script>
</body>
</html>
