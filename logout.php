<?php
session_start();

// Clear session data
$_SESSION = [];
session_destroy();

// Redirect to logout success page
header("Location: logout-success.php");
exit;
