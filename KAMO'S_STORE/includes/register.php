<?php
// Database connection
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "ecommerce";

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


ini_set('display_errors', 1);
error_reporting(E_ALL);



// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize input data
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    $errors = [];

    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $errors[] = "All fields are required.";
    }

    if (!preg_match("/^[a-zA-Z\s]+$/", $full_name)) {
        $errors[] = "Full name should only contain letters and spaces.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = "An account with this email already exists.";
    }
    $stmt->close();

    // If no errors, insert into database
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $full_name, $email, $hashedPassword);

        if ($stmt->execute()) {
            header("Location: ../Homepage.php?status=registered");
            exit();
        } else {
            die("Error: " . $stmt->error);
        }
        $stmt->close();
    } else {
        // Handle errors
        header("Location: ../Homepage.php?error=" . urlencode(implode(", ", $errors)));
        exit();
    }
} else {
    header("Location: ../Homepage.php");
    exit();
}
