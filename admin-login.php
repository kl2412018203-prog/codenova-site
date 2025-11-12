<?php
session_start();

// Redirect to dashboard if already logged in
if (!empty($_SESSION['admin_logged_in'])) {
  header('Location: admin-dashboard.html');
  exit;
}

// Handle login POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  // Hardcoded admin credentials
  $adminUsername = 'niolson';
  $adminPassword = 'niel123';

  if ($username === $adminUsername && $password === $adminPassword) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_username'] = $username;
    header('Location: admin-dashboard.html');
    exit;
  } else {
    header('Location: admin.php?error=Invalid username or password');
    exit;
  }
}

// Redirect to login page if not POST
header('Location: admin.php');
exit;
