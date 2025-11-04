<?php
session_start();
require_once 'db_connection.php';

// 🔒 Sanitize input
$name           = trim($_POST['name'] ?? '');
$email          = trim($_POST['email'] ?? '');
$password       = trim($_POST['password'] ?? '');
$phone          = trim($_POST['traveler_phone'] ?? '');
$passportId     = trim($_POST['passport_id'] ?? '');

// 🚫 Validate required fields
if (!$name || !$email || !$password) {
    $_SESSION['registration_status'] = 'error';
    header("Location: ../index.php");
    exit;
}

// 🔍 Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $_SESSION['registration_status'] = 'exists';
    $stmt->close();
    header("Location: ../index.php");
    exit;
}
$stmt->close();

// 🔐 Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// 📁 Handle passport/ID upload
$passportFile = '';
if (!empty($_FILES['passport_upload']['name'])) {
    $uploadDir = '../uploads/passports/';
    $filename = uniqid() . '_' . basename($_FILES['passport_upload']['name']);
    $targetPath = $uploadDir . $filename;

    if (move_uploaded_file($_FILES['passport_upload']['tmp_name'], $targetPath)) {
        $passportFile = $filename;
    }
}

// 🧾 Insert into users table
$stmt = $conn->prepare("INSERT INTO users (name, email, password_hash, traveler_phone, passport_id, passport_file) VALUES (?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("sssssss", $name, $email, $hashedPassword, $phone, $passportId, $passportFile);

if ($stmt->execute()) {
    $_SESSION['registration_status'] = 'success';
} else {
    $_SESSION['registration_status'] = 'error';
}
$stmt->close();

// 🔁 Redirect to homepage for modal feedback
header("Location: ../index.php");
exit;
?>
