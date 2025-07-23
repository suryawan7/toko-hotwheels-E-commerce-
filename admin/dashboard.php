<?php
require_once '../core/security.php';
check_is_admin();
require_once '../config/database.php';

// Statistik
$totalProduk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id) as total FROM hotwheels"))['total'];
$totalPengguna = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id) as total FROM users WHERE role = 'user'"))['total'];
$totalSeller = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id) as total FROM data_pengajuan WHERE status = 'aktif'"))['total'];
$totalPesananSukses = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(id) as total FROM orders WHERE status = 'sukses'"))['total'];

// Data Grafik ...
$dataHarian = mysqli_query($koneksi, "SELECT DATE(created_at) AS tanggal, COUNT(*) AS total FROM orders WHERE status = 'sukses' GROUP BY DATE(created_at) ORDER BY tanggal DESC LIMIT 7");
$dataMingguan = mysqli_query($koneksi, "SELECT YEARWEEK(created_at, 1) AS minggu, COUNT(*) AS total FROM orders WHERE status = 'sukses' GROUP BY minggu ORDER BY minggu DESC LIMIT 4");
$dataBulanan = mysqli_query($koneksi, "SELECT DATE_FORMAT(created_at, '%Y-%m') AS bulan, COUNT(*) AS total FROM orders WHERE status = 'sukses' GROUP BY bulan ORDER BY bulan DESC LIMIT 6");

function formatChartData($result, $labelField, $valueField) {
    $labels = $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $labels[] = $row[$labelField];
        $data[] = (int)$row[$valueField];
    }
    return [$labels, $data];
}

[$labelsHarian, $dataHarianChart] = formatChartData($dataHarian, 'tanggal', 'total');
[$labelsMingguan, $dataMingguanChart] = formatChartData($dataMingguan, 'minggu', 'total');
[$labelsBulanan, $dataBulananChart] = formatChartData($dataBulanan, 'bulan', 'total');
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config = { darkMode: 'class' }</script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-white">

<div id="sidebar-overlay" class="fixed inset-0 bg-black/60 z-20 md:hidden hidden"></div>

<div class="relative min-h-screen md:flex">
  <aside id="sidebar" class="w-64 bg-white dark:bg-gray-800 shadow-lg flex flex-col fixed inset-y-0 left-0 z-30 transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-200 ease-in-out">
    <div class="p-6">
      <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Admin Panel</h2>
    </div>
    <nav class="flex-1 px-4">
      <a href="dashboard.php" class="block py-2.5 px-4 font-semibold text-white bg-red-600 rounded">📊 Dashboard</a>
      <a href="pengguna/index.php" class="block py-2.5 px-4 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-700 rounded mt-1">👥 Kelola User</a>
      <a href="kelola-seller/index.php" class="block py-2.5 px-4 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-700 rounded mt-1">🛒 Kelola Seller</a>
      <a href="produk/highlight.php" class="block py-2.5 px-4 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-700 rounded mt-1">🌟 Kelola Highlight</a>
      <a href="layanan/index.php" class="block py-2.5 px-4 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-700 rounded mt-1">💬 Layanan Pelanggan</a>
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
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">Admin Panel</h2>
    </header>

    <main class="flex-1 p-6 overflow-y-auto">
        <h1 class="text-2xl md:text-3xl font-bold mb-2">Dashboard Admin</h1>
        <p class="mb-6 text-gray-600 dark:text-gray-300">Selamat datang kembali, <?= htmlspecialchars($_SESSION['username']); ?>!</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg border-l-4 border-red-500"><h3 class="text-lg font-semibold text-gray-500 dark:text-gray-400">Total Produk</h3><p class="text-3xl md:text-4xl font-bold"><?= $totalProduk ?></p></div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg border-l-4 border-purple-500"><h3 class="text-lg font-semibold text-gray-500 dark:text-gray-400">Total Pengguna</h3><p class="text-3xl md:text-4xl font-bold"><?= $totalPengguna ?></p></div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg border-l-4 border-blue-500"><h3 class="text-lg font-semibold text-gray-500 dark:text-gray-400">Total Seller</h3><p class="text-3xl md:text-4xl font-bold"><?= $totalSeller ?></p></div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg border-l-4 border-green-500"><h3 class="text-lg font-semibold text-gray-500 dark:text-gray-400">Pesanan Sukses</h3><p class="text-3xl md:text-4xl font-bold"><?= $totalPesananSukses ?></p></div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg flex flex-col h-96">
            <div class="flex-shrink-0"><h2 class="text-2xl font-bold mb-4">Grafik Pesanan Sukses</h2><select id="filter" class="mb-4 px-3 py-2 rounded border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"><option value="harian">Per Hari</option><option value="mingguan">Per Minggu</option><option value="bulanan">Per Bulan</option></select></div>
            <div class="flex-grow relative"><canvas id="pesananChart"></canvas></div>
        </div>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// ... (Seluruh kode Javascript Anda tetap sama, tidak perlu diubah) ...
document.addEventListener('DOMContentLoaded', () => {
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
    const chartData = {
        harian: { labels: <?= json_encode(array_reverse($labelsHarian)) ?>, data: <?= json_encode(array_reverse($dataHarianChart)) ?> },
        mingguan: { labels: <?= json_encode(array_reverse($labelsMingguan)) ?>, data: <?= json_encode(array_reverse($dataMingguanChart)) ?> },
        bulanan: { labels: <?= json_encode(array_reverse($labelsBulanan)) ?>, data: <?= json_encode(array_reverse($dataBulananChart)) ?> }
    };
    const ctx = document.getElementById('pesananChart').getContext('2d');
    let chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.harian.labels,
            datasets: [{ label: 'Pesanan Sukses', data: chartData.harian.data, borderColor: 'rgb(34, 197, 94)', backgroundColor: 'rgba(34, 197, 94, 0.2)', borderWidth: 2, tension: 0.3, fill: true, pointRadius: 4 }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });
    document.getElementById('filter').addEventListener('change', (e) => {
        const selected = e.target.value;
        chart.data.labels = chartData[selected].labels;
        chart.data.datasets[0].data = chartData[selected].data;
        chart.update();
    });
});
</script>
</body>
</html>