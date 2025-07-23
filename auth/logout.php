<?php
// 1. Start the session to access it
session_start();

// 2. Unset all session variables
$_SESSION = array();

// 3. Destroy the session
session_destroy();

// 4. Redirect the user to the main page (index.php)
header("Location: ../index.php"); // This line is changed
exit(); // Ensure no other code is executed after the redirect
?>