<?php
session_start();
require_once '../core/security.php';
require_once '../config/database.php';

check_is_logged_in(); // Pastikan pengguna login

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['total_harga'])) {
    $user_id = $_SESSION['user_id'];
    $total_harga = intval($_POST['total_harga']);
    $alamat_pengiriman = htmlspecialchars($_POST['alamat']); // Ambil alamat dari form

    // 1. Ambil saldo pengguna
    $query_user = mysqli_query($koneksi, "SELECT saldo FROM users WHERE id = $user_id LIMIT 1");
    if (!$query_user || mysqli_num_rows($query_user) == 0) {
        // Handle error: user not found
        $_SESSION['error_message'] = "Pengguna tidak ditemukan.";
        header("Location: ../keranjang/index.php");
        exit();
    }
    $data_user = mysqli_fetch_assoc($query_user);
    $saldo_pengguna = $data_user['saldo'];

    // 2. Periksa apakah saldo mencukupi
    if ($saldo_pengguna < $total_harga) {
        $_SESSION['error_message'] = "Saldo Anda tidak mencukupi untuk melakukan pembayaran.";
        header("Location: ../keranjang/index.php"); // Kembali ke keranjang jika saldo kurang
        exit();
    }

    // 3. Mulai transaksi database untuk memastikan konsistensi data
    mysqli_begin_transaction($koneksi);

    try {
        // 4. (Opsional) Update alamat pengguna jika diperlukan
        $update_alamat_sql = "UPDATE users SET alamat = ? WHERE id = ?";
        $stmt_update_alamat = mysqli_prepare($koneksi, $update_alamat_sql);
        mysqli_stmt_bind_param($stmt_update_alamat, "si", $alamat_pengiriman, $user_id);
        mysqli_stmt_execute($stmt_update_alamat);
        mysqli_stmt_close($stmt_update_alamat);

        // 5. Kurangi saldo pengguna
        $new_saldo = $saldo_pengguna - $total_harga;
        $update_saldo_sql = "UPDATE users SET saldo = ? WHERE id = ?";
        $stmt_saldo = mysqli_prepare($koneksi, $update_saldo_sql);
        mysqli_stmt_bind_param($stmt_saldo, "ii", $new_saldo, $user_id);
        mysqli_stmt_execute($stmt_saldo);
        mysqli_stmt_close($stmt_saldo);

        // 6. Buat entri baru di tabel 'orders'
        $insert_order_sql = "INSERT INTO orders (user_id, status) VALUES (?, 'sukses')"; // Status awal 'sukses' karena dibayar saldo
        $stmt_order = mysqli_prepare($koneksi, $insert_order_sql);
        mysqli_stmt_bind_param($stmt_order, "i", $user_id);
        mysqli_stmt_execute($stmt_order);
        $order_id = mysqli_insert_id($koneksi); // Dapatkan ID order yang baru dibuat
        mysqli_stmt_close($stmt_order);

        // 7. Proses setiap item di keranjang dan masukkan ke tabel 'order_items'
        if (isset($_SESSION['keranjang']) && !empty($_SESSION['keranjang'])) {
            $product_ids_in_cart = array_keys($_SESSION['keranjang']);

            // PENTING: Ambil detail produk dari database 'hotwheels', TERMASUK NAMA FILE GAMBARNYA
            $placeholders = implode(',', array_fill(0, count($product_ids_in_cart), '?'));
            $types = str_repeat('i', count($product_ids_in_cart));

            $sql_products = "SELECT id, nama, harga, gambar, stok FROM hotwheels WHERE id IN ($placeholders)"; // Pastikan 'gambar' diambil
            $stmt_products = mysqli_prepare($koneksi, $sql_products);
            mysqli_stmt_bind_param($stmt_products, $types, ...$product_ids_in_cart);
            mysqli_stmt_execute($stmt_products);
            $result_products = mysqli_stmt_get_result($stmt_products);

            $products_data = [];
            while ($row = mysqli_fetch_assoc($result_products)) {
                $products_data[$row['id']] = $row;
            }
            mysqli_stmt_close($stmt_products);

            foreach ($_SESSION['keranjang'] as $product_id => $quantity) {
                if (isset($products_data[$product_id])) {
                    $product = $products_data[$product_id];

                    $nama_produk = $product['nama'];
                    $harga_produk = $product['harga'];
                    $gambar_produk = $product['gambar']; // <--- Ini adalah variabel yang harus disimpan ke ORDER_ITEMS
                    $stok_saat_ini = $product['stok'];

                    // Pastikan kuantitas tidak melebihi stok yang tersedia
                    $final_quantity = min($quantity, $stok_saat_ini);

                    // Insert data item ke tabel order_items
                    $insert_item_sql = "INSERT INTO order_items (order_id, product_id, nama_produk, jumlah, harga, status_penjual, gambar)
                                        VALUES (?, ?, ?, ?, ?, 'baru', ?)"; // <--- KOLOM 'gambar' DISINI
                    $stmt_item = mysqli_prepare($koneksi, $insert_item_sql);
                    // Perhatikan 's' di "iiisds" untuk parameter '$gambar_produk' (string)
                    mysqli_stmt_bind_param($stmt_item, "iiisds", $order_id, $product_id, $nama_produk, $final_quantity, $harga_produk, $gambar_produk);
                    mysqli_stmt_execute($stmt_item);
                    mysqli_stmt_close($stmt_item);

                    // Kurangi stok produk di tabel hotwheels
                    $update_stok_sql = "UPDATE hotwheels SET stok = stok - ? WHERE id = ?";
                    $stmt_stok = mysqli_prepare($koneksi, $update_stok_sql);
                    mysqli_stmt_bind_param($stmt_stok, "ii", $final_quantity, $product_id);
                    mysqli_stmt_execute($stmt_stok);
                    mysqli_stmt_close($stmt_stok);
                }
            }
            // Kosongkan keranjang setelah berhasil checkout
            unset($_SESSION['keranjang']);
        }

        // 8. Commit transaksi jika semua operasi database berhasil
        mysqli_commit($koneksi);
        $_SESSION['success_message'] = "Pembayaran berhasil! Pesanan Anda telah dibuat.";
        header("Location: ../user/riwayat_pembelian.php"); // Arahkan ke riwayat pembelian
        exit();

    } catch (Exception $e) {
        // 9. Rollback transaksi jika ada kesalahan
        mysqli_rollback($koneksi);
        $_SESSION['error_message'] = "Terjadi kesalahan saat memproses pembayaran: " . $e->getMessage();
        header("Location: ../keranjang/index.php");
        exit();
    }

} else {
    // Jika akses langsung ke proses_checkout.php tanpa POST data
    header("Location: ../keranjang/index.php");
    exit();
}
?>