<?php
session_start();
require_once 'db_connection.php'; // Update with your actual DB connection file

// Sanitize and collect form data
$vendor_name     = trim($_POST['vendor_name']);
$vendor_email    = trim($_POST['vendor_email']);
$vendor_phone    = trim($_POST['vendor_phone']);
$business_name   = trim($_POST['business_name']);
$business_email  = trim($_POST['business_email']);
$business_phone  = trim($_POST['business_phone']);
$subscription    = $_POST['subscription'];
$password        = $_POST['password'];

// Hash the password securely
$password_hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $conn->prepare("INSERT INTO vendors (
        vendor_name, vendor_email, vendor_phone,
        business_name, business_email, business_phone,
        subscription_package, password_hash
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssssss", $vendor_name, $vendor_email, $vendor_phone, $business_name, $business_email, $business_phone, $subscription, $password_hash);
    $stmt->execute();

    $_SESSION['vendor_id'] = $stmt->insert_id;
    $_SESSION['vendor_name'] = $vendor_name;
    $_SESSION['vendor_email'] = $vendor_email;

    header("Location: ../vendor_dashboard.php");
    exit;

} catch (Exception $e) {
    error_log("Registration error: " . $e->getMessage());
    $_SESSION['registration_error'] = "Registration failed. Please try again.";
    header("Location: ../vendorlanding.php");
    exit;
}