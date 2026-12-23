# Hot Wheels E-Commerce

Aplikasi web e-commerce dan marketplace koleksi Hot Wheels berbasis PHP native dan MySQL dengan dukungan tiga peran pengguna: **Admin**, **Seller**, dan **Pembeli (User)**.

## Fitur Utama

### Pembeli (User)
- Katalog dan etalase produk dengan filter pencarian berbasis AJAX (`ajax/filter_produk.php`).
- Keranjang belanja, checkout, dan pelacakan status pesanan (`user/my_orders.php`, `user/order_detail.php`).
- Sistem top-up saldo, riwayat top-up, dan simulasi pembayaran (`user/topup.php`, `user/simulasi_pembayaran.php`).
- Konfirmasi penerimaan barang, manajemen profil, dan layanan pelanggan.
- Pengajuan menjadi Seller disertai unggah dokumen verifikasi (`user/menjadi_seller.php`).

### Seller
- Dashboard seller dan etalase toko pribadi (`seller/dashboard.php`, `seller/etalase.php`).
- Tambah, ubah, dan hapus produk Hot Wheels (`seller/kelola_produk.php`).
- Pengelolaan pesanan masuk dan pembaruan status pengiriman (`seller/pesanan_masuk.php`).

### Admin
- Dashboard pengelolaan pengguna dan perubahan peran (`admin/pengguna/`).
- Verifikasi dan persetujuan pengajuan Seller beserta pemeriksaan KTP (`admin/kelola-seller/`).
- Pengelolaan seluruh produk dan fitur *highlight* produk (`admin/produk/`, `admin/kelola_semua_produk.php`).
- Pemantauan pesanan dan pesan layanan pelanggan (`admin/pesanan/`, `admin/layanan/`).

## Struktur Database

Skema database tersedia pada berkas `toko_hotwheels.sql`, meliputi tabel:
`users`, `hotwheels`, `orders`, `order_items`, `topups`, `data_pengajuan`, dan `customer_service`.

## Teknologi

- **Backend:** PHP (Native)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML, CSS, JavaScript (AJAX)

## Menjalankan Secara Lokal

1. Pastikan server lokal seperti XAMPP atau Laragon (Apache + MySQL) sudah aktif.
2. Letakkan folder proyek ini ke direktori web root (misalnya `htdocs/toko-hotwheels`).
3. Buat database baru di phpMyAdmin (misalnya `toko_hotwheels`) lalu impor berkas `toko_hotwheels.sql`.
4. Sesuaikan kredensial koneksi database pada `config/database.php`.
5. Buka `http://localhost/toko-hotwheels/index.php` di browser.

## Dokumentasi Tambahan

Laporan lengkap proyek tersedia pada berkas [`Laporan_ProyekUAS_Suryawan2023080196.pdf`](./Laporan_ProyekUAS_Suryawan2023080196.pdf).
