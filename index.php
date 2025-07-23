<?php
// Panggil file konfigurasi dan layout
require_once 'config/database.php';
require_once 'layouts/header.php';
?>

<section class="h-screen flex items-center justify-center text-center overflow-hidden">
    <video autoplay loop muted playsinline class="absolute top-1/2 left-1/2 w-auto h-auto min-w-full min-h-full -translate-x-1/2 -translate-y-1/2 z-0 object-cover">
        <source src="assets/videos/Video_Hotwheels_Siap_.mp4" type="video/mp4">
        Browser Anda tidak mendukung tag video.
    </video>
    <div class="absolute inset-0 bg-black/70 z-10"></div>
    
    <div class="relative z-20 px-4 -mt-20">
        <h1 class="text-5xl md:text-8xl font-black text-white mb-4 uppercase animate-fade-in-down" style="text-shadow: 0px 5px 10px rgba(0,0,0,0.7);">BERBURU HOTWHEELS</h1>
        <p class="text-lg md:text-xl text-gray-200 mb-8 max-w-2xl mx-auto animate-fade-in-up">Koleksi JDM paling ikonik menanti Anda.</p>
        
        <?php
        // --- LOGIKA UTAMA TOMBOL ---
        // Menentukan link dan teks tombol berdasarkan status login pengguna
        
        $linkTujuan = '/toko-hotwheels/auth/login.php'; // Link default untuk pengunjung
        $teksTombol = 'Login untuk Memulai'; // Teks default

        if (isset($_SESSION['user_id'])) {
            // Jika pengguna sudah login
            if ($_SESSION['role'] === 'admin') {
                // Jika rolenya admin
                $linkTujuan = '/toko-hotwheels/admin/dashboard.php';
                $teksTombol = 'Masuk ke Dashboard';
            } else {
                // Jika rolenya user biasa
                $linkTujuan = '/toko-hotwheels/user/dashboard.php'; 
                $teksTombol = 'Jelajahi Toko';
            }
        }
        ?>

        <a href="<?= $linkTujuan; ?>" class="bg-red-700 text-white font-bold py-3 px-10 rounded-md text-lg shadow-lg hover:shadow-xl hover:bg-red-800 transform hover:scale-105 transition-all duration-300 border-2 border-red-500">
            <?= $teksTombol; ?>
        </a>
    </div>
</section>

<?php
// Halaman ini tidak menampilkan produk, jadi langsung panggil footer
require_once 'layouts/footer.php';
?>