<?php  
	include_once 'includes/header.php';

?>

<?php
if (!isset($_SESSION['userId'])) {
    die("Access denied. Please log in.");
}

// Include database connection
require 'includes/dbh_conn.php';

// Fetch the current user's details
$userId = $_SESSION['userId'];

$stmt = $conn->prepare("SELECT full_name, email, phone_number, address, profile_picture, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found.");
}
?>

<link rel="stylesheet" href="css/Account.css">

<body>
    <div class="container">
	
	
	
        <div class="profile-header">
    <img src="<?php echo htmlspecialchars($user['profile_picture'] ?: 'images/default-profile.png'); ?>"  id="profile-pic">
    <div class="user-info">
        <h1><?php echo htmlspecialchars($user['full_name']); ?></h1>
        <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
        <p>Joined: <?php echo date("F d, Y", strtotime($user['created_at'])); ?></p>
		</div>
		</div>

        <div class="section">
    <h2>Account Information</h2>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone_number']); ?></p>
    <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
    <button class="button" onclick="openModal('editInfoModal')">Edit Information</button>
	</div>
			
			 <div class="section">
                <h2>Change password</h2>
                <p>change your password for this account</p>
                <button class="button" onclick="openModal('settingsModal')">Change password</button>
            </div>

            <div class="section">
                <h2>Order History</h2>
                <p>No orders yet</p>
                <button class="button" onclick="openModal('viewOrdersModal')">View All Orders</button>
            </div>

           
        </div>
    </div>

    <!-- Modals
	
	<div class="modal-overlay" id="modalOverlay" onclick="closeModal()"></div>

    <div class="modal" id="updatePictureModal">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2>Update Profile Picture</h2>
        <form method="POST" action="update_picture.php" enctype="multipart/form-data">
            <input type="file" name="profile_picture" accept="image/*" required>
            <button type="submit">Upload</button>
        </form>
    </div> -->
    
    <!-- Modal: Edit Information -->
<div class="modal" id="editInfoModal">
    <span class="close" onclick="closeModal()">&times;</span>
    <h2>Edit Information</h2>
      <form method="POST" action="includes/update_profile.php" enctype="multipart/form-data">
      <label for="full_name">Full Name:</label>
      <input type="text" id="full_name" name="full_name">

      <label for="phone_number">Phone Number:</label>
      <input type="text" id="phone_number" name="phone_number">
	  
	  <label for="address">Address:</label>
      <input type="text" id="address" name="address" placeholder="Street address /City /Surbub /Province /Postal code">
	  
      <label for="profile_picture">Profile Picture:</label>
      <input type="file" id="profile_picture" name="profile_picture" accept="image/*">

      <button type="submit" name="update_profile">Save Changes</button>
    </form>
</div>

<!-- Modal: View All Orders -->
<div class="modal" id="viewOrdersModal">
    <span class="close" onclick="closeModal()">&times;</span>
    <h2>Order History</h2>
    <div>
    <p>no orders yet</p>
       
    </div>
</div>

<!-- Modal: Account Settings -->
<div class="modal" id="settingsModal">
    <span class="close" onclick="closeModal()">&times;</span>
    <h2>Change password</h2>
    <form method="POST" action="includes/update_password.php">
        <input type="password" name="current_password" placeholder="Current Password" required>
        <input type="password" name="new_password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
        <button type="submit">Change Password</button>
    </form>
</div>

<script src="js/header.js"></script>
<script src="js/Account.js"></script>
	
</body>


