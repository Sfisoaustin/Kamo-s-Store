<?php  
	include_once 'includes/header.php';

?>

<?php
include 'includes/dbh_conn.php';

// Fetch iPhones
$iphones_query = "SELECT 'iphone' AS product_type, id, product_image, product_name, product_description, product_price, product_colour, product_storage, stock_quantity, product_type AS item_type FROM iphones";
$iphones_result = $conn->query($iphones_query);
$iphones = $iphones_result->fetch_all(MYSQLI_ASSOC);

// Fetch perfumes
$perfumes_query = "SELECT 'perfume' AS product_type, id, product_image, product_name, product_description, product_price, NULL AS product_colour, NULL AS product_storage, stock_quantity, product_type AS item_type, product_category FROM perfumes";
$perfumes_result = $conn->query($perfumes_query);
$perfumes = $perfumes_result->fetch_all(MYSQLI_ASSOC);

// Combine and shuffle
$products = array_merge($iphones, $perfumes);
shuffle($products);
?>

	<link rel="stylesheet" href="css/Store.css">


<div class="card1">
	<h1>ALL PRODUCTS</h1>
</div>


<div class="container">
   <div class="products-container">
      <?php foreach ($products as $product): ?>
      <div class="product" data-name="p-<?php echo $product['id']; ?>">
         <img src="<?php echo htmlspecialchars($product['product_image']); ?>" alt="">
         <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
         <?php if ($product['product_type'] == 'iphone'): ?>
            <p><?php echo htmlspecialchars($product['product_storage']); ?> - <?php echo htmlspecialchars($product['product_colour']); ?></p>
         <?php elseif ($product['product_type'] == 'perfume'): ?>
            <p>Type: <?php echo htmlspecialchars($product['item_type']); ?></p>
         <?php endif; ?>
         <div class="price">R<?php echo htmlspecialchars($product['product_price']); ?></div>
      </div>
      <?php endforeach; ?>
   </div>
</div>

<div class="products-preview">
   <?php foreach ($products as $product): ?>
   <div class="preview" data-target="p-<?php echo $product['id']; ?>">
      <i class="fas fa-times close-btn"></i>
      
      <div class="preview-container">
         <!-- Left Section -->
         <div class="left-section">
            <img src="<?php echo htmlspecialchars($product['product_image']); ?>" alt="" class="product-image">

            <!-- New Message Section -->
            <div class="message-section">
               <h4>If you have any queries about this product you can send us a message here</h4>
               <textarea placeholder="Write your message here..." rows="5"></textarea>
               <button type="button" class="send-message">Send Message</button>
            </div>
         </div>
         
         <!-- Product Details -->
         <div class="product-details">
            <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
            <div class="stars">
               <i class="fas fa-star"></i>
               <i class="fas fa-star"></i>
               <i class="fas fa-star"></i>
               <i class="fas fa-star"></i>
               <i class="fas fa-star-half-alt"></i>
               <span>( 250 )</span>
            </div>
            <p>Description: <?php echo htmlspecialchars($product['product_description']); ?></p>
            <p>Stock Quantity: <?php echo htmlspecialchars($product['stock_quantity']); ?> available</p>
            <div class="price">R<?php echo htmlspecialchars($product['product_price']); ?></div>
            
            <?php if ($product['product_type'] == 'iphone'): ?>
               <p>Storage: <?php echo htmlspecialchars($product['product_storage']); ?></p>
               <p>Color: <?php echo htmlspecialchars($product['product_colour']); ?></p>
               <p>Type: <?php echo htmlspecialchars($product['item_type']); ?></p>
            <?php elseif ($product['product_type'] == 'perfume'): ?>
               <p>Type: <?php echo htmlspecialchars($product['item_type']); ?></p>
               <p>Category: <?php echo htmlspecialchars($product['product_category']); ?></p>
            <?php endif; ?>

            <div class="buttons">
               <a href="#" class="buy">Add To Wishlist</a>
               <a href="#" class="cart">Add To Cart</a>
            </div>
         </div>
      </div>
   </div>
   <?php endforeach; ?>
</div>

  <script src="js/header.js"></script>
  <script src="js/Store.js"></script>
</body>
</html>