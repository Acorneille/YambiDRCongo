<?php
$host = 'localhost';         // or your server IP
$dbname = 'yambirdcong_db';  // your database name
$username = 'your_db_user';  // your DB username
$password = 'your_db_pass';  // your DB password

$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
