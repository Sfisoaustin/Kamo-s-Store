<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['userId'])) {
    die("Access denied. Please log in.");
}

// Include database connection
require 'dbh_conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get user inputs
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if new password and confirm password match
    if ($new_password !== $confirm_password) {
        die("New passwords do not match.");
    }

    // Get the logged-in user's ID
    $userId = $_SESSION['userId'];

    // Fetch the current password hash from the database
    $stmt = $conn->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();

    $result = $stmt->get_result(); // Fetch the result set
    $user = $result->fetch_assoc(); // Fetch the associative array

    if (!$user) {
        die("User not found.");
    }

    // Verify the current password
    if (!password_verify($current_password, $user['password_hash'])) {
        die("Current password is incorrect.");
    }

    // Hash the new password
    $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);

    // Update the password in the database
    $update_stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
    $update_stmt->bind_param("si", $new_password_hash, $userId);
    $update_stmt->execute();

    echo "Password changed successfully.";
}

?>
