<?php
require_once '../../core/security.php';
check_is_admin();
require_once '../../config/database.php';

// Hitung jumlah pengajuan seller yang masih menunggu
$sql_pengajuan = "SELECT COUNT(id) as total FROM data_pengajuan WHERE status = 'menunggu_verifikasi'";
$result_pengajuan = mysqli_query($koneksi, $sql_pengajuan);
$totalPengajuan = mysqli_fetch_assoc($result_pengajuan)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kelola Seller</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' }</script>
    <style>body { font-family: 'Noto Sans JP', sans-serif; }</style>
</head>
<body class="bg-gray-100 dark:bg-gray-900">

<div id="sidebar-overlay" class="fixed inset-0 bg-black/60 z-20 md:hidden hidden"></div>

<div class="relative min-h-screen md:flex">
    <aside id="sidebar" class="w-64 bg-white dark:bg-gray-800 shadow-lg flex-shrink-0 flex flex-col fixed inset-y-0 left-0 z-30 transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-200 ease-in-out">
        <div class="p-6">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Admin Panel</h2>
        </div>
        <nav class="flex-1 px-4">
            <a href="../dashboard.php" class="block py-2.5 px-4 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-700 rounded">📊 Dashboard</a>
            <a href="../pengguna/index.php" class="block py-2.5 px-4 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-700 rounded mt-1">👥 Kelola User</a>
            <a href="index.php" class="block py-2.5 px-4 font-semibold text-white bg-red-600 rounded mt-1">🛒 Kelola Seller</a>
            <a href="../produk/highlight.php" class="block py-2.5 px-4 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-700 rounded mt-1">🌟 Kelola Highlight</a>
            <a href="../layanan/index.php" class="block py-2.5 px-4 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-700 rounded mt-1">💬 Layanan Pelanggan</a>
        </nav>
        <div class="mt-auto p-4 border-t border-gray-200 dark:border-gray-700">
                <button id="theme-toggle" class="w-full flex items-center px-4 py-2 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-md">
                    <svg id="theme-toggle-sun-icon" class="h-6 w-6 mr-3 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <svg id="theme-toggle-moon-icon" class="h-6 w-6 mr-3 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    Switch Mode
                </button>
            <a href="/toko-hotwheels/auth/logout.php" class="w-full flex items-center gap-2 mt-1 text-left px-4 py-2 text-red-600 dark:text-red-400 hover:bg-gray-200 dark:hover:bg-gray-700 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Logout
            </a>
        </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="flex justify-between items-center p-4 md:hidden bg-white dark:bg-gray-800 border-b dark:border-gray-700">
            <button id="sidebar-toggle" class="text-gray-800 dark:text-white focus:outline-none">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 6H20M4 12H20M4 18H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <h2 class="text-xl font-bold text-gray-800 dark:text-white">Manajemen Seller</h2>
        </header>

        <main class="flex-1 p-6 overflow-y-auto">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 dark:text-white mb-8">Manajemen Seller</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <a href="pengajuan_seller.php" class="group relative flex flex-col items-center justify-center bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300">
                    <?php if ($totalPengajuan > 0): ?>
                        <span class="absolute top-4 right-4 bg-red-500 text-white text-sm font-bold rounded-full h-8 w-8 flex items-center justify-center animate-pulse">
                            <?= $totalPengajuan; ?>
                        </span>
                    <?php endif; ?>
                    <div class="p-4 bg-purple-100 dark:bg-purple-900/50 rounded-full">
                        <svg class="h-10 w-10 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-xl font-bold text-gray-800 dark:text-white">Pengajuan Seller</h3>
                    <p class="mt-1 text-sm text-center text-gray-500 dark:text-gray-400">Proses verifikasi seller baru.</p>
                </a>

                <a href="data_seller.php" class="group flex flex-col items-center justify-center bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300">
                    <div class="p-4 bg-blue-100 dark:bg-blue-900/50 rounded-full">
                        <svg class="h-10 w-10 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M15 21a6 6 0 00-9-5.197M15 21a6 6 0 006-6v-1a6 6 0 00-9-5.197"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 text-xl font-bold text-gray-800 dark:text-white">Data Seller</h3>
                    <p class="mt-1 text-sm text-center text-gray-500 dark:text-gray-400">Lihat semua seller yang terdaftar.</p>
                </a>
            </div>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // --- Dark Mode Logic ---
    const themeToggleBtn = document.getElementById('theme-toggle');
    const sunIcon = document.getElementById('theme-toggle-sun-icon');
    const moonIcon = document.getElementById('theme-toggle-moon-icon');
    const htmlEl = document.documentElement;

    function updateIcons() {
        if (htmlEl.classList.contains('dark')) {
            sunIcon.classList.remove('hidden');
            moonIcon.classList.add('hidden');
        } else {
            sunIcon.classList.add('hidden');
            moonIcon.classList.remove('hidden');
        }
    }
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        htmlEl.classList.add('dark');
    }
    updateIcons();
    themeToggleBtn.addEventListener('click', () => {
        htmlEl.classList.toggle('dark');
        localStorage.setItem('theme', htmlEl.classList.contains('dark') ? 'dark' : 'light');
        updateIcons();
    });

    // --- Mobile Sidebar Toggle Logic ---
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebar-overlay');

    if (sidebarToggle && sidebar && sidebarOverlay) {
        const toggleSidebar = () => {
            sidebar.classList.toggle('-translate-x-full');
            sidebarOverlay.classList.toggle('hidden');
        };
        sidebarToggle.addEventListener('click', toggleSidebar);
        sidebarOverlay.addEventListener('click', toggleSidebar);
    }
});
</script>
</body>
</html>