<?php
session_start();
require_once '../core/security.php';
require_once '../config/database.php';

// Security: Make sure a user is logged in
check_is_logged_in();

// Get the Order ID from the URL
if (!isset($_GET['order_id'])) {
    die("Order ID is missing.");
}
$order_id_midtrans = $_GET['order_id'];
$user_id = $_SESSION['user_id'];

// Default values
$message = "Payment simulation successful!";
$redirect_url = 'user/my_orders.php'; // Default redirect for product purchase

// Check if it is a Top-Up or a regular purchase
$is_topup = (strpos($order_id_midtrans, 'TOPUP-') === 0);

if ($is_topup) {
    // --- LOGIKA UNTUK TOP UP ---

    // 1. Get the top-up transaction from the `topups` table and verify ownership
    $sql_get_topup = "SELECT * FROM topups WHERE order_id_midtrans = ? AND user_id = ?";
    $stmt_get_topup = mysqli_prepare($koneksi, $sql_get_topup);
    mysqli_stmt_bind_param($stmt_get_topup, "si", $order_id_midtrans, $user_id);
    mysqli_stmt_execute($stmt_get_topup);
    $result_topup = mysqli_stmt_get_result($stmt_get_topup);
    $topup_data = mysqli_fetch_assoc($result_topup);

    if (!$topup_data) {
        die("Top-up transaction not found or you do not have permission.");
    }

    $gross_amount = $topup_data['total_harga'];

    // 2. Update user's balance
    $sql_update_saldo = "UPDATE users SET saldo = saldo + ? WHERE id = ?";
    $stmt_update_saldo = mysqli_prepare($koneksi, $sql_update_saldo);
    mysqli_stmt_bind_param($stmt_update_saldo, "ii", $gross_amount, $user_id);
    mysqli_stmt_execute($stmt_update_saldo);

    // 3. Update top-up status in `topups` table
    $sql_update_topup = "UPDATE topups SET status_pembayaran = 'paid_topup' WHERE order_id_midtrans = ?";
    $stmt_update_topup = mysqli_prepare($koneksi, $sql_update_topup);
    mysqli_stmt_bind_param($stmt_update_topup, "s", $order_id_midtrans);
    mysqli_stmt_execute($stmt_update_topup);

    $message = "Top up simulation successful!";
    $redirect_url = '../user/dashboard.php'; // Redirect to dashboard after top-up

} else {
    // --- LOGIKA UNTUK PEMBELIAN PRODUK ---

    // 1. Get the order from the `orders` table and verify ownership
    $sql_get_order = "SELECT * FROM orders WHERE order_id_midtrans = ? AND user_id = ?";
    $stmt_get_order = mysqli_prepare($koneksi, $sql_get_order);
    mysqli_stmt_bind_param($stmt_get_order, "si", $order_id_midtrans, $user_id);
    mysqli_stmt_execute($stmt_get_order);
    $result_order = mysqli_stmt_get_result($stmt_get_order);
    $order_data = mysqli_fetch_assoc($result_order);

    if (!$order_data) {
        die("Order not found or you do not have permission to modify it.");
    }
    
    // 2. Update order status in `orders` table
    $sql_update_order = "UPDATE orders SET status = 'sukses' WHERE order_id_midtrans = ?"; // Changed to 'status' and 'sukses' to match your DB
    $stmt_update_order = mysqli_prepare($koneksi, $sql_update_order);
    mysqli_stmt_bind_param($stmt_update_order, "s", $order_id_midtrans);
    mysqli_stmt_execute($stmt_update_order);

    unset($_SESSION['keranjang']); // Clear the cart after successful purchase
    $redirect_url = 'my_orders.php'; // Redirect to order list
}

// Set the redirect header
header("Refresh:3; url=$redirect_url");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processing Payment...</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style> 
        body { font-family: 'Noto Sans JP', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900 flex items-center justify-center min-h-screen">
    <div class="text-center p-10 bg-white dark:bg-gray-800 rounded-lg shadow-xl">
        <svg class="animate-spin h-12 w-12 text-red-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white mt-6"><?= htmlspecialchars($message) ?></h1>
        <p class="text-gray-500 dark:text-gray-400 mt-2">You will be redirected shortly...</p>
    </div>
</body>
</html>