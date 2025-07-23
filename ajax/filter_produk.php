<?php
require_once '../config/database.php';

$seri = isset($_GET['seri']) ? $_GET['seri'] : 'all';

$sql = "SELECT * FROM hotwheels";

if ($seri !== 'all') {
    $sql .= " WHERE seri = ?";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "s", $seri);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $sql .= " ORDER BY id DESC LIMIT 8";
    $result = mysqli_query($koneksi, $sql);
}

if (mysqli_num_rows($result) > 0) {
    while ($produk = mysqli_fetch_assoc($result)) {
        echo '
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden border border-gray-200 dark:border-gray-700 group transition-all duration-300 hover:shadow-xl hover:border-red-600">
            <div class="overflow-hidden">
                 <a href="produk.php?id='. $produk['id'] .'">
                    <img src="assets/images/produk/'. (!empty($produk['gambar']) ? htmlspecialchars($produk['gambar']) : 'default.jpg') .'" 
                         alt="'. htmlspecialchars($produk['nama']) .'" 
                         class="h-56 w-full object-cover group-hover:scale-110 transition-transform duration-500">
                </a>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-bold mb-1 truncate text-gray-800 dark:text-gray-100">'. htmlspecialchars($produk['nama']) .'</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-3 text-sm">'. htmlspecialchars($produk['seri']) .'</p>
                <div class="text-2xl font-black text-red-700 dark:text-red-500">
                    Rp '. number_format($produk['harga'], 0, ',', '.') .'
                </div>
            </div>
        </div>
        ';
    }
} else {
    echo '<p class="text-center text-gray-500 col-span-4">Produk tidak ditemukan.</p>';
}
?>