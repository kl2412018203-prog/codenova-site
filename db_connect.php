<?php
$servername = "localhost";
$username = "root";
$password = ""; // usually empty for XAMPP
$dbname = "codenova_db";
$port = 3307; // change to match your MySQL port

$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Note: Even if connection fails, mysqli creates an object
// Check $conn->connect_error to verify connection status
?>
