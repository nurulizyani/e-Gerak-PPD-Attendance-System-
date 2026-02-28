<?php
// Start the session
session_start();

// Clear all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to index.php
header("Location: index.php");

// Display an alert message
echo '<script>alert("Staff has logged out.");</script>';
exit();
?>
