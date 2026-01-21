<?php

	session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha512-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
	<link rel="stylesheet" href="css/Iphones.css">
<Style>

</Style>
</head>
<body>

<div class="container">
<div class="Sticky">
 <div class="search-bar">
   <input type="text" id="searchInput" placeholder="Search Gadget.glamour...">
   <select id="categoryFilter">
      <option value="">All Categories</option>
      <option value="electronics">Electronics</option>
      <option value="Perfumes">Perfumes</option>
      <option value="Fashion">Fashion</option>
   </select>
   <button onclick="filterProducts()">Search</button>
   
      <div class="icons">
      <div class="wishlist-icon" onclick="togglePopup('wishlistPopup')">
         <i class="fa fa-heart"></i>
         <span class="badge" id="wishlistCount">0</span>
      </div>
      <div class="cart-icon" onclick="togglePopup('cartPopup')">
         <i class="fa fa-shopping-bag"></i>
         <span class="badge" id="cartCount">0</span>
      </div>
   </div>
   
   <!-- Wishlist Popup -->
<div class="popup" id="wishlistPopup">
   <div class="popup-content">
      <span class="close-btn" onclick="togglePopup('wishlistPopup')">&times;</span>
      <h3>Your Wishlist</h3>
	  <div id="wishlistItems">
</div>

	  
      
   </div>
</div>

<!-- Account popup-->
<div class="popup" id="AccountPopup">
   <div class="popup-content">
      <span class="close-btn" onclick="togglePopup('AccountPopup')">&times;</span>
      <h3>Account</h3>
	  <div id="wishlistItems">
         
      </div>
	  
      
   </div>
</div>

<!-- Cart Popup -->
<div class="popup" id="cartPopup">
    <div class="popup-content">
        <span class="close-btn" onclick="togglePopup('cartPopup')">&times;</span>
        <h3>Your Shopping Cart</h3>
       <div id="cartItems">
    <?php if (!empty($cartItems)): ?>
        <?php foreach ($cartItems as $item): ?>
            <p>
                Product ID: <?php echo $item['product_id']; ?> <br>
                Type: <?php echo ucfirst($item['product_type']); ?> <br>
                Quantity: <?php echo $item['quantity']; ?>
            </p>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No items in your cart.</p>
    <?php endif; ?>
</div>

    </div>
</div>


</div>

<!-- Navigation Bar -->
<nav class="navbar">
   <ul class="nav-links-left">
      <li><a href="Homepage.php" class="nav-link">Home</a></li>
      <li><a href="Store.php" class="nav-link">Store</a></li>
       <li><a href="Perfumes.php" class="nav-link">Perfumes</a></li>
      <li><a href="Iphones.php" class="nav-link">Iphones</a></li>
      <li><a href="#" class="nav-link">Fashion</a></li>
	  <li><a href="About-us.php" class="nav-link">About Us</a></li>
   </ul>

   <ul class="nav-links-right">
   <?php
   
	if(isset($_SESSION["userId"])){
		echo '<li><a href="Account.php" class="nav-link" >Account</a></li>';
		echo '<li><a href="includes/Logout.php" class="nav-link" >Logout</a></li>';
	}
	else{
		echo '<li><a href="" class="nav-link">Account</a></li>';
		echo '<li><a href="#" class="nav-link" id="login-register-link">Login/Register</a></li>';
	}
   
   ?>
   </ul>
</nav>
</div>

<!-- Modal -->
    <div class="modal" id="login-modal">
      <div class="modal-content">
        <span class="close-button" id="close-modal">&times;</span>
        <div class="button-container">
          <button id="show-login" class="toggle-button">Log In</button>
          <button id="show-register" class="toggle-button">Register</button>
        </div>
		<div class="card">
	<h1>Gadget.glamour</h1>
	<h2>Perfumes-Iphones-Fashion</h2>
	</div>
        <div class="containerf" id="container">
          <div class="sign-in" id="sign-in">
            <form action="includes/Login.php"  method="POST">
              <h1>Log In</h1>
              <input type="text" name="email" placeholder="Email" required>
			<input type="password" name="password" placeholder="Password" required>

              <a href="#">Forgot password?</a>
              <button type="submit" name="submit">Log In</button>
            </form>
			<?php
		if(isset($_GET["error"])){
		if($_GET["error"] == "All fields are required."){
			echo "<p> Fill in all fields</p>";
		}
		else if($_GET["error"] == "Invalid login credentials."){
			echo "<p>incorrect email or password</p>";
		}	
		}
		?>
          </div>
          <div class="sign-up" id="sign-up">
    <form action="includes/register.php" method="POST">
        <h1>Create Account</h1>
        <input type="text" name="full_name" placeholder="Full Names" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit" name="submit">Register</button>
    </form>
	
	<?php
	if(isset($_GET["error"])){
		if($_GET["error"] == "All fields are required."){
			echo "<p> Fill in all fields</p>";
		}
		else if($_GET["error"] == "Full name should only contain letters and spaces."){
			echo "<p>Full names should only contain letters and spaces. </p>";
		}
		else if($_GET["error"] == "Invalid email address."){
			echo "<p> enter a proper email</p>";
		}
		else if($_GET["error"] == "Passwords do not match."){
			echo "<p> Passwords do not match</p>";
		}
		else if($_GET["error"] == "Password must be at least 8 characters."){
			echo "<p> Password must be at least 8 characters.</p>";
		}
		else if($_GET["error"] == "An account with this email already exists."){
			echo "<p>An account with that email already exists.</p>";
		}
		else if($_GET["error"] == "none"){
			echo "<p> you have sucessfully registered.</p>";
		}
	}
	?>
</div>

        </div>
      </div>
    </div>

</body>
</html>