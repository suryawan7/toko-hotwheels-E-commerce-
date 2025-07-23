<?php
// Start the session to access login data
session_start();

// 1. Load ALL required files first
require_once '../core/security.php';
require_once '../config/database.php';

// Load the Midtrans library and all necessary classes
require_once '../lib/midtrans-php/Midtrans.php';
require_once '../lib/midtrans-php/Midtrans/Config.php';
require_once '../lib/midtrans-php/Midtrans/Sanitizer.php';
require_once '../lib/midtrans-php/Midtrans/ApiRequestor.php';
require_once '../lib/midtrans-php/Midtrans/Snap.php';

// 2. Now, run the security check
check_is_logged_in();

// 3. Validate amount
if (!isset($_POST['jumlah']) || (int)$_POST['jumlah'] < 10000) {
    die("Invalid top-up amount.");
}
$jumlah_topup = (int)$_POST['jumlah'];
$user_id = $_SESSION['user_id'];

// Get user details
$stmt_user = mysqli_prepare($koneksi, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt_user, "i", $user_id);
mysqli_stmt_execute($stmt_user);
$user_result = mysqli_stmt_get_result($stmt_user);
$user = mysqli_fetch_assoc($user_result);

// 4. Create a unique Order ID
$order_id_midtrans = 'TOPUP-' . $user_id . '-' . time();

// 5. Save top-up transaction to `topups` table
$sql_topup = "INSERT INTO topups (user_id, order_id_midtrans, total_harga, status_pembayaran) VALUES (?, ?, ?, 'pending_topup')";
$stmt_topup = mysqli_prepare($koneksi, $sql_topup);
mysqli_stmt_bind_param($stmt_topup, "isi", $user_id, $order_id_midtrans, $jumlah_topup);
mysqli_stmt_execute($stmt_topup);


// 6. Configure Midtrans
\Midtrans\Config::$isProduction = false;
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;

// 7. Prepare parameters for Midtrans
$params = [
    'transaction_details' => ['order_id' => $order_id_midtrans, 'gross_amount' => $jumlah_topup],
    'customer_details'    => ['first_name' => $user['username'], 'email' => $user['email']],
    'item_details'        => [['id' => 'TOPUP1', 'price' => $jumlah_topup, 'quantity' => 1, 'name' => 'Top Up Saldo']],
];

$snapToken = \Midtrans\Snap::getSnapToken($params);

// 8. Load the header AFTER all PHP logic is complete
require_once '../layouts/header.php';
?>
<main class="container mx-auto px-6 py-12 text-center">
    <div class="max-w-md mx-auto bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4">Complete Payment</h1>
        <p class="mb-2">You are about to Top Up your balance with:</p>
        <p class="text-4xl font-black text-red-700 dark:text-red-500 mb-6">Rp <?= number_format($jumlah_topup, 0, ',', '.'); ?></p>
        
        <button id="pay-button" class="w-full bg-red-700 text-white font-bold py-3 px-6 rounded-lg text-lg hover:bg-red-800 transition">
            <h1>Lanjutkan Bayar</h1>
            (⚠️akan dikembangkan lebih lanjut dengan pembayaran asli⚠️)
        </button>
            
        <a href="../user/simulasi_pembayaran.php?order_id=<?=  $order_id_midtrans; ?>" 
           class="mt-4 inline-block w-full bg-blue-600 text-white font-bold py-3 px-6 rounded-lg text-lg hover:bg-blue-700 transition">
           Simulasi Bayar Instan!
        </a>
    </div>
</main>

<script>
    document.getElementById('pay-button').onclick = function(){
        snap.pay('<?= $snapToken ?>', {
            onSuccess: function(result){
                alert("Payment successful! Your balance will be updated shortly."); 
                window.location.href = '../dashboard.php'; 
            },
        });
    };
</script>

<?php
require_once '../layouts/footer.php';
?>