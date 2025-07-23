<form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
    ... (input nama, harga, dll.) ...

    <div class="mb-6">
        <label for="gambar">Gambar Produk:</label>
        <input type="file" id="gambar" name="gambar" accept="image/*">
    </div>
    
    <button type="submit" name="submit">Simpan Produk</button>
</form>