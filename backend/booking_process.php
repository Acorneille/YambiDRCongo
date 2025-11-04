<?php
session_start();
require_once 'db_connection.php'; // Make sure this connects to your database

// ✅ Check if user is logged in
if (!isset($_SESSION['user_id'])) {
  $_SESSION['booking_status'] = 'unauthorized';
  header("Location: index.php");
  exit;
}

// ✅ Sanitize and collect booking data
$user_id = $_SESSION['user_id'];
$booking_type = $_POST['booking_type'] ?? ''; // e.g., 'hotel', 'flight', 'tour'
$item_id = $_POST['item_id'] ?? '';           // ID of the hotel, flight, etc.
$booking_date = $_POST['booking_date'] ?? ''; // e.g., '2025-11-01'
$notes = trim($_POST['notes'] ?? '');

// ✅ Basic validation
if (!$booking_type || !$item_id || !$booking_date) {
  $_SESSION['booking_status'] = 'missing';
  header("Location: index.php");
  exit;
}

// ✅ Insert booking into database
$stmt = $conn->prepare("INSERT INTO bookings (user_id, booking_type, item_id, booking_date, notes) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issss", $user_id, $booking_type, $item_id, $booking_date, $notes);

if ($stmt->execute()) {
  $_SESSION['booking_status'] = 'success';
} else {
  $_SESSION['booking_status'] = 'error';
}

$stmt->close();
header("Location: index.php");
exit;
?>
