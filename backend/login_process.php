<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db_connection.php'; // Ensure this sets up $conn

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($email) || empty($password)) {
    $_SESSION['login_error'] = "Email and password are required.";
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT id, vendor_name, password_hash FROM vendors WHERE business_email = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
    $stmt->bind_result($id, $vendor_name, $hashed_password);
    $stmt->fetch();

    if (password_verify($password, $hashed_password)) {
        $_SESSION['vendor_id'] = $id;
        $_SESSION['vendor_name'] = $vendor_name;
        $_SESSION['vendor_email'] = $email;

        header("Location: hotels.php"); // or your dashboard page
        exit;
    } else {
        $_SESSION['login_error'] = "Incorrect password.";
    }
} else {
    $_SESSION['login_error'] = "Vendor not found.";
}

header("Location: index.php");
exit;
