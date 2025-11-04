<?php
$host = 'localhost';
$user = 'root';  // Default for XAMPP
$password = ''; // or your actual password
$database = 'yambidrcongo_db';

$conn = new mysqli($host, $user, $password, $database);

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

