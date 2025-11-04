<?php
session_start();
require_once 'db_connection.php'; // Update with your actual DB connection file

$email = trim($_POST['email']);
$password = trim($_POST['password']);
$_SESSION['vendor_subscription'] = $subscription;

try {
    $stmt = $conn->prepare("SELECT id, vendor_name, password_hash, subscription_package FROM vendors WHERE business_email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $name, $hashed_password, $subscription);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['vendor_id'] = $id;
            $_SESSION['vendor_name'] = $name;
            $_SESSION['vendor_email'] = $email;

            header("Location: ../vendashboard.php");
            exit;
        } else {
            $_SESSION['login_error'] = "Invalid password.";
        }
    } else {
        $_SESSION['login_error'] = "Vendor not found.";
    }

    header("Location: ../vendashboard.php");
    exit;

} catch (Exception $e) {
    error_log("Login error: " . $e->getMessage());
    $_SESSION['login_error'] = "Login failed. Please try again.";
    header("Location: ../vendashboard.php");
    exit;
}
