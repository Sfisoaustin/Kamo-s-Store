<?php  
	include_once 'includes/header.php';

?>


<?php

include 'includes/dbh_conn.php';

$sql = "SELECT * FROM iphones";
$result = $conn->query($sql);
?>



<link rel="stylesheet" href="css/Iphones.css">


<div class="search-bar1">
   <select id="categoryFilter">
      <option value="">filter iphone</option>
      <option value="Iphone 7">Iphone 7</option>
      <option value="Iphone 8">Iphone 8</option>
      <option value="Iphone X">Iphone X</option>
	  <option value="Iphone 11">Iphone 11</option>
	  <option value="Iphone 12">Iphone 12</option>
	  <option value="Iphone 13">Iphone 13</option>
	  <option value="Iphone 14">Iphone 14</option>
	  <option value="Iphone 15">Iphone 15</option>
	  <option value="Iphone 16">Iphone 16</option>
   </select>
   <button onclick="filterProducts()">Search</button>

</div>

<div class="card1">
	<h1>Shop iphones</h1>
	<h2>At some lowest reasonable prices</h2>
</div>

<div class="container">
   <div class="products-container">
      <?php while ($row = $result->fetch_assoc()): ?>
      <div class="product" data-name="p-<?php echo $row['id']; ?>">
         <img src="<?php echo htmlspecialchars($row['product_image']); ?>" alt="">
         <h3><?php echo htmlspecialchars($row['product_name']); ?></h3>
         <p><?php echo htmlspecialchars($row['product_storage']); ?></p>
         <div class="price">R<?php echo htmlspecialchars($row['product_price']); ?></div>
      </div>
      <?php endwhile; ?>
   </div>
</div>

<div class="products-preview">
   <?php
   // Reset pointer for the result set and loop again for previews
   $result->data_seek(0);
   while ($row = $result->fetch_assoc()): 
   ?>
   <div class="preview" data-target="p-<?php echo $row['id']; ?>">
      <i class="fas fa-times close-btn"></i>

      <div class="preview-container">
         <!-- Left Section -->
         <div class="left-section">
            <img src="<?php echo htmlspecialchars($row['product_image']); ?>" alt="" class="product-image">

            <!-- New Message Section -->
            <div class="message-section">
               <h4>If you have any queries about this product you can send us a message here</h4>
               <textarea placeholder="Write your message here..." rows="5"></textarea>
               <button type="button" class="send-message">Send Message</button>
            </div>
         </div>
         
         <!-- Product Details -->
         <div class="product-details">
            <h3><?php echo htmlspecialchars($row['product_name']); ?></h3>
            <p><?php echo htmlspecialchars($row['product_type']); ?></p>
            <div class="stars">
               <i class="fas fa-star"></i>
               <i class="fas fa-star"></i>
               <i class="fas fa-star"></i>
               <i class="fas fa-star"></i>
               <i class="fas fa-star-half-alt"></i>
               <span>( 250 )</span>
            </div>
            <p><?php echo htmlspecialchars($row['product_description']); ?></p>
            <p>Storage: <?php echo htmlspecialchars($row['product_storage']); ?></p>
            <p>Color: <?php echo htmlspecialchars($row['product_colour']); ?></p>
            <p>Stock Quantity: <?php echo htmlspecialchars($row['stock_quantity']); ?> available</p>
            <div class="price">R<?php echo htmlspecialchars($row['product_price']); ?></div>
            <div class="buttons">
               <a href="#" class="buy" >Add To Wishlist</a>
				<a href="#" class="cart" >Add To Cart</a>


            </div>
         </div>
      </div>
   </div>
   <?php endwhile; ?>
</div>

<?php
// Close database connection
$conn->close();
?>

<script src="js/header.js"></script>
<script src="js/Iphones.js"></script>

</body>
</html>