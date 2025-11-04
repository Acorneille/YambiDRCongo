<?php
session_start();
require_once '../backend/db_connection.php'; // adjust path as needed

// Ensure vendor is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'vendor') {
  header("Location: ../index.php");
  exit;
}

$vendor_id = $_SESSION['vendor_id'] ?? null; // You should store vendor_id during login

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $room_type = trim($_POST['room_type'] ?? '');
  $price = floatval($_POST['price'] ?? 0);
  $availability = intval($_POST['availability'] ?? 0);
  $description = trim($_POST['description'] ?? '');

  if ($vendor_id && $room_type && $price > 0 && $availability >= 0) {
    $stmt = $conn->prepare("INSERT INTO hotel_rooms (vendor_id, room_type, price, availability, description) VALUES (?, ?, ?, ?, ?)");
    if ($stmt) {
      $stmt->bind_param("isdss", $vendor_id, $room_type, $price, $availability, $description);
      $stmt->execute();
      $stmt->close();
      $_SESSION['alerts'][] = ['type' => 'success', 'message' => 'Room added successfully.'];
    } else {
      $_SESSION['alerts'][] = ['type' => 'error', 'message' => 'Database error: ' . $conn->error];
    }
  } else {
    $_SESSION['alerts'][] = ['type' => 'error', 'message' => 'Please fill in all required fields.'];
  }

  header("Location: ../vendor_dashboard.php");
  exit;
}
?>
