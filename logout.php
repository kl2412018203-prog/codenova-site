<?php
// Logout Handler for CodeNova Admin
session_start();

// Destroy session
$_SESSION = [];
if (isset($_COOKIE[session_name()])) {
  setcookie(session_name(), '', time() - 3600, '/');
}
session_destroy();

// Redirect to login page
header('Location: admin.php');
exit;

