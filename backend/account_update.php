<?php
session_start();
require_once 'db_connection.php';

// ✅ Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: index.php");
  exit;
}

$user_id = $_SESSION['user_id'];

// ✅ Sanitize and collect form input
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$phone = trim($_POST['phone'] ?? '');

// ✅ Basic validation
if (!$name || !$email) {
  $_SESSION['update_status'] = 'missing';
  header("Location: account.php");
  exit;
}

// ✅ Check if email is already used by another user
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
$stmt->bind_param("si", $email, $user_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
  $_SESSION['update_status'] = 'email_exists';
  $stmt->close();
  header("Location: account.php");
  exit;
}
$stmt->close();

// ✅ Update user info
if (!empty($password)) {
  $hashed_password = password_hash($password, PASSWORD_DEFAULT);
  $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
  $stmt->bind_param("sssi", $name, $email, $hashed_password, $user_id);
} else {
  $stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
  $stmt->bind_param("ssi", $name, $email, $user_id);
}
$stmt->execute();
$stmt->close();

// ✅ Update traveler phone number (if applicable)
if ($_SESSION['user_role'] === 'user') {
  $stmt = $conn->prepare("UPDATE travelers SET phone_number = ? WHERE user_id = ?");
  $stmt->bind_param("si", $phone, $user_id);
  $stmt->execute();
  $stmt->close();
}

// ✅ Update session name
$_SESSION['user_name'] = $name;
$_SESSION['update_status'] = 'success';
header("Location: account.php");
exit;
?>
