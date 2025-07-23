-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 23 Jul 2025 pada 16.31
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `toko_hotwheels`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `customer_service`
--

CREATE TABLE `customer_service` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `subjek` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `status` enum('Baru','Dibalas','Selesai') NOT NULL DEFAULT 'Baru',
  `tanggal_kirim` datetime NOT NULL DEFAULT current_timestamp(),
  `tanggal_update` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_pengajuan`
--

CREATE TABLE `data_pengajuan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama_toko` varchar(255) DEFAULT NULL,
  `nomor_hp` varchar(20) DEFAULT NULL,
  `alasan` text DEFAULT NULL,
  `pernah_ecommerce` varchar(10) DEFAULT NULL,
  `ecommerce_lain` varchar(100) DEFAULT NULL,
  `nama_toko_lain` varchar(100) DEFAULT NULL,
  `foto_ktp` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `tanggal_bergabung` datetime DEFAULT NULL,
  `tanggal_pengajuan` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_pengajuan`
--

INSERT INTO `data_pengajuan` (`id`, `user_id`, `nama_toko`, `nomor_hp`, `alasan`, `pernah_ecommerce`, `ecommerce_lain`, `nama_toko_lain`, `foto_ktp`, `status`, `tanggal_bergabung`, `tanggal_pengajuan`) VALUES
(9, 10, 'ZilanStore Diecast', '08118719085', 'ingin menjual koleksi', 'yes', 'shopee', 'zilstore diecast', '6880d9b9c618c_e4300aec3ba318b11c98cb83d579204b.jpg', 'menunggu_verifikasi', NULL, '2025-07-23 19:46:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `hotwheels`
--

CREATE TABLE `hotwheels` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) DEFAULT NULL,
  `nama` varchar(255) NOT NULL,
  `seri` varchar(100) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `is_highlighted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `hotwheels`
--

INSERT INTO `hotwheels` (`id`, `seller_id`, `nama`, `seri`, `harga`, `stok`, `deskripsi`, `gambar`, `is_highlighted`) VALUES
(4, 6, 'Nissan Skyline GTR r34', 'Silver Series', 170000, 1, 'mulusss', '687f61e4bb9db_HOTr34.jpeg', 1),
(5, 8, 'BMW M3', 'reguler', 35000, 1, 'card mulus', '6880c4d9a76fc_bmwm3.png', 0),
(6, 8, 'Bumblebee', 'reguler', 50000, 1, 'card mulus', '6880c51374c93_bumblebee.png', 0),
(7, 8, 'BMW M3 Wagon', 'reguler', 40000, 1, 'card mulus', '6880c543289c8_m3wagon.png', 0),
(8, 8, 'Nissan 180Sx type x', 'reguler', 50000, 1, 'JDM mulus', '6880c59a39615_nissantypex.png', 1),
(9, 6, 'supra cebol', 'reguler', 49999, 1, 'card mulus', '6880d18f5a85b_supramk4tooned.png', 0),
(10, 6, 'Transport Optimus Prime', 'Transporter', 290000, 1, 'aman mulus', '6880d1d91cd4b_optimus.png', 1),
(11, 6, 'Supra MK4 hijau', 'reguler', 100000, 1, 'aman', '6880d20d04575_supramk4.png.jpg', 1),
(12, 6, 'Lamborghini Huracan', 'reguler', 45000, 0, 'mulus aman', '6880d23af07da_huracan.png', 1),
(13, 6, 'Mc Laren p1', 'reguler', 40000, 1, 'mulusss', '6880d26e191d0_mclarenp1.png', 0),
(14, 6, 'RX7 police', 'reguler', 30000, 1, 'mulus aman', '6880d2a42f227_rx7police.jpg', 0),
(15, 6, 'Toyota Tacoma', 'reguler', 25000, 1, 'aman card', '6880d2e423e76_tacoma.png', 0),
(16, 6, 'fish\'d & chip\'d (Treasure Hunt)', 'reguler', 90000, 1, 'carrd aman mulus', '6880d3669627e_fishdrth.png', 0),
(17, 6, 'Cadillac Project GTP Hypercar', 'reguler', 25000, 1, 'mulus', '6880d3af8e77f_cadilac.png', 0),
(18, 6, 'Car De Asada (Treasure Hunt)', 'reguler', 20000, 1, '', '6880d3efad38c_asadart.png', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_id_midtrans` varchar(100) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status` enum('pending','sukses','gagal') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `order_id_midtrans`, `user_id`, `status`, `created_at`) VALUES
(1, NULL, 8, 'sukses', '2025-07-23 05:52:45'),
(2, NULL, 8, 'sukses', '2025-07-23 06:25:37'),
(3, NULL, 8, 'sukses', '2025-07-23 06:44:49'),
(4, NULL, 8, 'sukses', '2025-07-23 06:50:42'),
(5, NULL, 8, 'sukses', '2025-07-23 06:56:00'),
(6, NULL, 8, 'sukses', '2025-07-23 06:59:05'),
(7, NULL, 9, 'sukses', '2025-07-23 19:41:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `status_penjual` enum('baru','diproses','dikirim','selesai') NOT NULL DEFAULT 'baru'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `nama_produk`, `jumlah`, `harga`, `status_penjual`) VALUES
(6, 6, 4, 'Nissan Skyline GTR r34', 1, 170000, 'selesai'),
(7, 7, 12, 'Lamborghini Huracan', 1, 45000, 'selesai');

-- --------------------------------------------------------

--
-- Struktur dari tabel `topups`
--

CREATE TABLE `topups` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_id_midtrans` varchar(255) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `status_pembayaran` varchar(50) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `topups`
--

INSERT INTO `topups` (`id`, `user_id`, `order_id_midtrans`, `total_harga`, `status_pembayaran`, `created_at`) VALUES
(30, 1, 'TOPUP-1-1753120171', 10000, 'pending_topup', '2025-07-21 17:49:31'),
(31, 1, 'TOPUP-1-1753120200', 10000, 'pending_topup', '2025-07-21 17:50:00'),
(32, 1, 'TOPUP-1-1753120277', 10000, 'pending_topup', '2025-07-21 17:51:17'),
(33, 1, 'TOPUP-1-1753120374', 10000, 'paid_topup', '2025-07-21 17:52:54'),
(34, 1, 'TOPUP-1-1753120428', 10000, 'paid_topup', '2025-07-21 17:53:48'),
(35, 1, 'TOPUP-1-1753120450', 10000, 'paid_topup', '2025-07-21 17:54:10'),
(36, 1, 'TOPUP-1-1753120513', 10000, 'paid_topup', '2025-07-21 17:55:13'),
(37, 1, 'TOPUP-1-1753120595', 10000, 'paid_topup', '2025-07-21 17:56:35'),
(38, 1, 'TOPUP-1-1753120621', 10000, 'paid_topup', '2025-07-21 17:57:01'),
(39, 1, 'TOPUP-1-1753120651', 10000, 'paid_topup', '2025-07-21 17:57:31'),
(40, 7, 'TOPUP-7-1753170360', 10000, 'pending_topup', '2025-07-22 07:46:00'),
(41, 7, 'TOPUP-7-1753170566', 10000, 'paid_topup', '2025-07-22 07:49:26'),
(42, 7, 'TOPUP-7-1753170598', 10000, 'paid_topup', '2025-07-22 07:49:58'),
(43, 7, 'TOPUP-7-1753170625', 50000, 'paid_topup', '2025-07-22 07:50:25'),
(44, 7, 'TOPUP-7-1753170653', 10000, 'paid_topup', '2025-07-22 07:50:53'),
(45, 8, 'TOPUP-8-1753224405', 200000, 'paid_topup', '2025-07-22 22:46:45'),
(46, 8, 'TOPUP-8-1753226717', 500000, 'paid_topup', '2025-07-22 23:25:17'),
(47, 8, 'TOPUP-8-1753228549', 1000000, 'paid_topup', '2025-07-22 23:55:49'),
(48, 6, 'TOPUP-6-1753273366', 30000, 'paid_topup', '2025-07-23 12:22:46'),
(50, 9, 'TOPUP-9-1753273764', 200000, 'paid_topup', '2025-07-23 12:29:24');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin','seller') NOT NULL DEFAULT 'user',
  `status` varchar(20) NOT NULL DEFAULT 'aktif',
  `saldo` int(11) NOT NULL DEFAULT 0,
  `pengajuan_seller` enum('pending','approved','rejected') DEFAULT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `status`, `saldo`, `pengajuan_seller`, `alamat`) VALUES
(5, 'admin', 'admin@gmail.com', '$2y$10$usUZiTvA1ZSDvcgL5sWCIOqmKMnQwZab/kncOPk31hpybJIr3L0eW', 'admin', 'aktif', 0, NULL, NULL),
(6, 'zee', 'zee@gmail.com', '$2y$10$WHATYU01s5qcsns7c2AXU.6WEnyOtXVbn0aOK4rTLTnTBwfKQUW86', 'seller', 'aktif', 245000, 'approved', NULL),
(7, 'aji', 'aji@gmail.com', '$2y$10$ZR06IYEBVkygZZC0tLTvHeTfeyUEqurzL8GxNlcksBwIaQntzf0T.', 'user', 'aktif', 80000, NULL, NULL),
(8, 'FixKun', 'fixkun@gmail.com', '$2y$10$FKUk0PwqJj/ell4jklkpSuPvPmitHjKPE2NHGADYdXzzDY0YkZ7NC', 'seller', 'aktif', 680000, 'approved', NULL),
(9, 'zilan', 'zilan@gmail.com', '$2y$10$c3aNf1KLzEFzw906E3PVqedS4vjpqPEZojo2aFKOOYEyPUMVa.RLq', 'user', 'aktif', 155000, 'pending', NULL),
(10, 'ZiIan', 'ZiIan@gmail.com', '$2y$10$2lcJS7xMQn5HkwLB8SD0du62cJ/Or8E8CEd3wN4Iij3XTPVK3TlFq', 'user', 'aktif', 0, 'pending', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `customer_service`
--
ALTER TABLE `customer_service`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `data_pengajuan`
--
ALTER TABLE `data_pengajuan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `hotwheels`
--
ALTER TABLE `hotwheels`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `topups`
--
ALTER TABLE `topups`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `customer_service`
--
ALTER TABLE `customer_service`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `data_pengajuan`
--
ALTER TABLE `data_pengajuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `hotwheels`
--
ALTER TABLE `hotwheels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `topups`
--
ALTER TABLE `topups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
