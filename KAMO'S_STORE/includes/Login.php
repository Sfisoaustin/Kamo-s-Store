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

// Display errors for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize input data
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validation
    $errors = [];

    if (empty($email) || empty($password)) {
        $errors[] = "All fields are required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    // Check if there are errors
    if (!empty($errors)) {
        header("Location: ../Homepage.php?error=" . urlencode(implode(", ", $errors)));
        exit();
    }

    // Verify email existence and password
    $stmt = $conn->prepare("SELECT id, password_hash FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        $stmt->close();
        header("Location: ../Homepage.php?error=Invalid login credentials.");
        exit();
    }

    $stmt->bind_result($userId, $passwordHash);
    $stmt->fetch();

    // Verify the password
    if (!password_verify($password, $passwordHash)) {
        $stmt->close();
        header("Location: ../Homepage.php?error=Invalid login credentials.");
        exit();
    }

    // Start session and set session variables
    session_start();
    $_SESSION["userId"] = $userId;
    $_SESSION["useremail"] = $email;

    $stmt->close();
    header("Location: ../Homepage.php");
    exit();
} else {
    // Redirect if the request method is not POST
    header("Location: ../Homepage.php");
    exit();
}
?>
