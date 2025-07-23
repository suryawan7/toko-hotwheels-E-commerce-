<?php

if (session_status() === PHP_SESSION_NONE) {

    session_start();

}



// --- LOGIKA BARU UNTUK LINK LOGO ---

// Tentukan link tujuan untuk logo berdasarkan role pengguna

$logoLink = '/toko-hotwheels/index.php'; // Link default untuk user biasa dan pengunjung

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {

    $logoLink = '/toko-hotwheels/admin/dashboard.php'; // Link khusus untuk admin

}

?>

<!DOCTYPE html>

<html lang="id" class="scroll-smooth">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Toko Hot Wheels</title>

   

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

    <script src="https://cdn.tailwindcss.com"></script>



    <script>

        tailwind.config = { darkMode: 'class' }

    </script>

    <style>

        body { font-family: 'Noto Sans JP', sans-serif; }

        .fade-in-section { opacity: 0; transform: translateY(20px); transition: opacity 0.6s ease-out, transform 0.6s ease-out; }

        .fade-in-section.is-visible { opacity: 1; transform: translateY(0); }

        .swiper-pagination-bullet-active { background-color: #DC2626 !important; }

    </style>

</head>

<body class="bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 transition-colors duration-300">



<nav class="bg-white/90 dark:bg-black/80 backdrop-blur-md shadow-sm fixed w-full top-0 z-50 border-b border-gray-200 dark:border-gray-800">

    <div class="container mx-auto px-6 py-2 flex justify-between items-center">

        <a href="<?= $logoLink; ?>">

            <img src="/toko-hotwheels/assets/images/layout/logo.png" alt="TokoHW Logo" class="h-12 w-auto">

        </a>

        <div class="flex items-center space-x-4">

            <?php if (isset($_SESSION['user_id'])): ?>

                <span class="font-semibold text-gray-700 dark:text-gray-300">Halo, <?= htmlspecialchars($_SESSION['username']); ?>!</span>

                <?php if ($_SESSION['role'] === 'admin'): ?>

                    <a href="/toko-hotwheels/admin/dashboard.php" class="text-gray-600 dark:text-gray-300 hover:text-red-700 font-semibold">Dashboard</a>

                <?php endif; ?>

                <a href="/toko-hotwheels/auth/logout.php" class="bg-gray-800 text-white font-bold py-2 px-4 rounded-md shadow-sm hover:bg-black transition">Logout</a>

            <?php else: ?>

                <a href="/toko-hotwheels/auth/login.php" class="text-gray-600 dark:text-gray-300 hover:text-red-700 font-semibold">Login</a>

                <a href="/toko-hotwheels/auth/register.php" class="bg-red-700 text-white font-bold py-2 px-4 rounded-md shadow-md hover:bg-red-800 transition">Register</a>

            <?php endif; ?>

            <button id="theme-toggle" class="p-2 rounded-full text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none">

                <svg id="theme-toggle-sun-icon" class="h-5 w-5 hidden" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm-.707 12.243l.707-.707a1 1 0 10-1.414-1.414l-.707.707a1 1 0 001.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 100 2h1z"/></svg>

                <svg id="theme-toggle-moon-icon" class="h-5 w-5 hidden" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/></svg>

            </button>

        </div>

    </div>

</nav>

<div class="pt-20">