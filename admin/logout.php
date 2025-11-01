<?php
// Fixed Logout - NK Food Court Admin

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
session_unset();
session_destroy();

// Redirect to login page with a success message
header("Location: login.php?logout=1");
exit;
?>
