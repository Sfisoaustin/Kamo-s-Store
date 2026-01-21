<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['userId'])) {
    die("Access denied. Please log in.");
}

// Include database connection
require 'dbh_conn.php';

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    // Get the logged-in user's ID
    $userId = $_SESSION['userId'];

    // Get the form inputs
    $full_name = htmlspecialchars(trim($_POST['full_name']));
    $phone_number = htmlspecialchars(trim($_POST['phone_number']));
    $address = htmlspecialchars(trim($_POST['address']));

    // Handle file upload for the profile picture
    $profile_picture = null;
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/profile_pictures/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_tmp = $_FILES['profile_picture']['tmp_name'];
        $file_name = basename($_FILES['profile_picture']['name']);
        $file_path = $upload_dir . uniqid() . "_" . $file_name;

        if (move_uploaded_file($file_tmp, $file_path)) {
            $profile_picture = $file_path;
        } else {
            die("Failed to upload profile picture.");
        }
    }

    // Prepare the SQL query to update the user's details
    $sql = "UPDATE users SET full_name = ?, phone_number = ?, address = ?";
    $params = [$full_name, $phone_number, $address];

    if ($profile_picture) {
        $sql .= ", profile_picture = ?";
        $params[] = $profile_picture;
    }

    $sql .= " WHERE id = ?";
    $params[] = $userId;

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        echo "Profile updated successfully.";
    } catch (PDOException $e) {
        die("Error updating profile: " . $e->getMessage());
    }
}
?>
