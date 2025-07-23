<?php 
session_start();
require_once '../core/security.php';
require_once '../config/database.php';

check_is_logged_in();

$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;
$saldo_pengguna = 0;
$alamat_pengguna = '';

if ($user_id) {
    $query_user = mysqli_query($koneksi, "SELECT saldo, alamat FROM users WHERE id = $user_id LIMIT 1");
    if ($query_user && mysqli_num_rows($query_user) > 0) {
        $data_user = mysqli_fetch_assoc($query_user);
        $saldo_pengguna = $data_user['saldo'];
        $alamat_pengguna = $data_user['alamat'] ?? '';
    }
}

$cart_items = [];
$total_harga = 0;

if (isset($_SESSION['keranjang']) && !empty($_SESSION['keranjang'])) {
    $product_ids = array_keys($_SESSION['keranjang']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $types = str_repeat('i', count($product_ids));

    $sql = "SELECT id, nama, harga, gambar, stok FROM hotwheels WHERE id IN ($placeholders)";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$product_ids);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    while ($produk = mysqli_fetch_assoc($result)) {
        $kuantitas = $_SESSION['keranjang'][$produk['id']];
        if ($kuantitas > $produk['stok']) {
            $kuantitas = $produk['stok'];
            $_SESSION['keranjang'][$produk['id']] = $kuantitas;
        }
        $subtotal = $produk['harga'] * $kuantitas;
        $total_harga += $subtotal;

        $cart_items[] = [
            'id' => $produk['id'],
            'nama' => $produk['nama'],
            'harga' => $produk['harga'],
            'gambar' => $produk['gambar'],
            'stok' => $produk['stok'],
            'kuantitas' => $kuantitas,
            'subtotal' => $subtotal
        ];
    }
}

require_once '../layouts/header.php';
?>

<main class="container mx-auto px-4 md:px-6 py-8">
    <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-6">Keranjang Belanja Anda</h1>

    <input type="hidden" id="saldo-user" value="<?= $saldo_pengguna ?>">

    <a href="/toko-hotwheels/user/dashboard.php" class="inline-flex items-center gap-2 text-gray-600 dark:text-gray-300 hover:text-red-600 font-semibold mb-4">
        ← Kembali ke Dashboard
    </a>

    <!-- Alamat Pengiriman -->
    <div class="mb-4 bg-white dark:bg-gray-800 px-4 py-3 rounded-md shadow">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Alamat</h2>
        <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1">Alamat Lengkap</label>
        <textarea id="alamat" name="alamat" rows="2"
            class="w-full px-2 py-1 border border-gray-300 dark:border-gray-600 rounded-md text-sm dark:bg-gray-700 dark:text-white"
            placeholder="Masukkan alamat pengiriman..."><?= htmlspecialchars($alamat_pengguna); ?></textarea>
    </div>

    <?php if (empty($cart_items)): ?>
        <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md text-center">
            <h2 class="text-2xl font-semibold mb-2">Keranjang Anda Kosong</h2>
            <a href="/toko-hotwheels/etalase.php" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg">Jelajahi Produk</a>
        </div>
    <?php else: ?>
        <div class="flex flex-col lg:flex-row gap-8">
            <div class="flex-grow bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-gray-600 dark:text-gray-300 border-b-2">
                            <th class="py-3">Produk</th>
                            <th class="py-3">Harga</th>
                            <th class="py-3 text-center">Kuantitas</th>
                            <th class="py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                        <tr class="border-b">
                            <td class="py-4 flex items-center gap-4">
                                <img src="/toko-hotwheels/assets/images/produk/<?= htmlspecialchars($item['gambar'] ?? 'default.jpg') ?>" class="h-20 w-20 object-cover rounded-md">
                                <div>
                                    <p class="font-bold"><?= htmlspecialchars($item['nama']); ?></p>
                                    <a href="aksi.php?action=remove&product_id=<?= $item['id']; ?>" class="text-red-500 text-xs">Hapus</a>
                                </div>
                            </td>
                            <td class="py-4">Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                            <td class="py-4 text-center">
                                <input type="number" class="kuantitas-input w-16 text-center border rounded-md text-black"
                                    value="<?= $item['kuantitas']; ?>" 
                                    min="1" 
                                    max="<?= $item['stok']; ?>" 
                                    data-id="<?= $item['id']; ?>"
                                    data-harga="<?= $item['harga']; ?>">
                            </td>
                            <td class="py-4 text-right font-bold" id="subtotal-<?= $item['id']; ?>">
                                Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="w-full lg:w-80">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                    <h2 class="text-xl font-bold border-b pb-3">Ringkasan Pesanan</h2>
                    <div class="flex justify-between my-4">
                        <p>Total:</p>
                        <p class="font-bold text-lg" id="total-harga">Rp <?= number_format($total_harga, 0, ',', '.'); ?></p>
                    </div>
                    <form id="checkout-form" action="/toko-hotwheels/proses_checkout.php" method="POST">
                        <input type="hidden" name="total_harga" id="input-total-harga" value="<?= $total_harga ?>">
                        <input type="hidden" name="alamat" id="input-alamat" value="">
                        <button type="button" onclick="showPopup()" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-lg">Bayar Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<!-- Popup -->
<div id="popup-confirm" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow-lg max-w-sm w-full text-center">
        <h3 class="text-xl font-bold mb-4 text-gray-800 dark:text-white">Konfirmasi Pembayaran</h3>
        <p id="popup-message" class="mb-4 text-gray-700 dark:text-gray-300">Yakin ingin membayar dengan saldo Anda?</p>
        <div class="flex justify-center gap-4">
            <button onclick="submitBayar()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Ya, Bayar</button>
            <button onclick="tutupPopup()" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded">Batal</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const kuantitasInputs = document.querySelectorAll('.kuantitas-input');
    kuantitasInputs.forEach(input => {
        input.addEventListener('input', function() {
            updateCart(this);
        });

        input.addEventListener('keydown', function(e) {
            if (e.key === "Enter") {
                e.preventDefault();
                this.blur();
            }
        });
    });

    function updateCart(input) {
        const id = input.dataset.id;
        const harga = parseInt(input.dataset.harga);
        const maxStok = parseInt(input.max);
        let kuantitas = parseInt(input.value);

        if (isNaN(kuantitas) || kuantitas < 1) {
            kuantitas = 1;
            input.value = 1;
        }

        if (kuantitas > maxStok) {
            kuantitas = maxStok;
            input.value = maxStok;
        }

        const subtotal = harga * kuantitas;
        document.getElementById('subtotal-' + id).textContent = 'Rp ' + subtotal.toLocaleString('id-ID');

        updateTotalHarga();
        updateSession(id, kuantitas);
    }

    function updateTotalHarga() {
        let total = 0;
        document.querySelectorAll('.kuantitas-input').forEach(input => {
            const harga = parseInt(input.dataset.harga);
            const kuantitas = parseInt(input.value);
            total += harga * kuantitas;
        });
        document.getElementById('total-harga').textContent = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('input-total-harga').value = total;
    }

    function updateSession(productId, quantity) {
        const formData = new FormData();
        formData.append('action', 'update');
        formData.append('product_id', productId);
        formData.append('kuantitas', quantity);
        formData.append('is_ajax', '1');

        fetch('aksi.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) console.error('Gagal update session');
        });
    }
});

function showPopup() {
    const total = parseInt(document.getElementById("input-total-harga").value);
    const saldo = parseInt(document.getElementById("saldo-user").value);
    const popupMsg = document.getElementById("popup-message");
    if (saldo < total) {
        popupMsg.textContent = "Saldo Anda tidak mencukupi untuk melakukan pembayaran.";
        document.querySelector("#popup-confirm button.bg-green-600").style.display = "none";
    } else {
        popupMsg.textContent = "Yakin ingin membayar dengan saldo Anda?";
        document.querySelector("#popup-confirm button.bg-green-600").style.display = "inline-block";
    }
    document.getElementById("popup-confirm").classList.remove("hidden");
}

function tutupPopup() {
    document.getElementById("popup-confirm").classList.add("hidden");
}

function submitBayar() {
    const alamat = document.getElementById('alamat').value;
    document.getElementById('input-alamat').value = alamat;
    document.getElementById("checkout-form").submit();
}
</script>

<?php require_once '../layouts/footer.php'; ?>
