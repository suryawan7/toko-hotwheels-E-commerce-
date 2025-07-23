<?php
echo "<h1>Mengecek Path Library Midtrans</h1>";

// Path ke direktori saat ini
$current_directory = __DIR__;
echo "<p>Skrip ini dijalankan dari direktori: <strong>" . $current_directory . "</strong></p>";

// Path relatif yang kita gunakan untuk memanggil library
$relative_path_to_midtrans = '../lib/midtrans-php/Midtrans.php';
echo "<p>Path relatif yang dicoba: <strong>" . $relative_path_to_midtrans . "</strong></p>";

// Mengubah path relatif menjadi path absolut (nyata)
$absolute_path = realpath($current_directory . '/' . $relative_path_to_midtrans);
echo "<p>PHP mencoba mencari file di path absolut ini: <strong>" . ($absolute_path ? $absolute_path : 'TIDAK VALID') . "</strong></p>";

echo "<hr>";
echo "<h2>Hasil Pengecekan</h2>";

// Mengecek apakah file benar-benar ada di lokasi tersebut
if ($absolute_path && file_exists($absolute_path)) {
    echo "<p style='font-size: 20px; color: green; font-weight: bold;'>SUKSES!</p>";
    echo "<p>File <code>Midtrans.php</code> berhasil ditemukan.</p>";
    echo "<p>Ini berarti masalahnya kemungkinan ada pada isi file library Midtrans yang Anda download. Coba download ulang dari sumber resmi.</p>";
} else {
    echo "<p style='font-size: 20px; color: red; font-weight: bold;'>GAGAL!</p>";
    echo "<p>File <code>Midtrans.php</code> <strong>TIDAK DITEMUKAN</strong> di path yang diharapkan.</p>";
    echo "<p><strong>Solusi:</strong> Pastikan struktur folder Anda benar-benar seperti ini:</p>";
    echo "<pre style='background-color: #f0f0f0; padding: 10px; border: 1px solid #ccc; white-space: pre-wrap;'>
/toko-hotwheels/
└── lib/
    └── midtrans-php/
        ├── Midtrans.php  <-- FILE INI HARUS ADA
        └── Midtrans/
            └── ... (file-file lain dari library)
    </pre>";
}
?>