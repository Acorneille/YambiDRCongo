<?php
session_start();
require_once 'db_connection.php';

// Enable detailed MySQLi error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // 🔒 Sanitize and validate input
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $_SESSION['login_status'] = 'error';
        header("Location: ../index.php");
        exit;
    }

    // 🔍 Prepare and execute query
    $stmt = $conn->prepare("SELECT id, vendor_name, password_hash FROM vendors WHERE business_email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $name, $emailFromDB, $hashedPassword);
        $stmt->fetch();

        // 🔐 Verify password
        if (password_verify($password, $hashedPassword)) {
            $_SESSION['user_id']       = $id;
            $_SESSION['user_name']     = $name;
            $_SESSION['user_email']    = $emailFromDB;
            $_SESSION['user_initials'] = strtoupper(substr($name, 0, 2));
            $_SESSION['login_status']  = 'success';
        } else {
            $_SESSION['login_status'] = 'invalid_password';
        }
    } else {
        $_SESSION['login_status'] = 'user_not_found';
    }

    // Redirect after processing
    header("Location: ../index.php");
    exit;

} catch (mysqli_sql_exception $e) {
    // Log error details in production
    error_log("Database error: " . $e->getMessage());
    $_SESSION['login_status'] = 'db_error';
    header("Location: ../index.php");
    exit;
}