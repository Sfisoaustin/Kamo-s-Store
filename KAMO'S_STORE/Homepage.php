<?php  
	include_once 'includes/header.php';

?>


<link rel="stylesheet" href="css/Homepage.css">

<div class="container">

<div class="card">
	<h1>Gadget.glamour</h1>
	<h2>Perfumes-Iphones-Fashion</h2>
	<div class="buttons">
         <a href="Store.php" class="cart">Shop Now!</a>
      </div>
</div>
	<div id="content">
	<h1>Top Treding Perfumes!!🔥🔥💯</h1>
	
	  <div class="products-container">

      <div class="product" data-name="p-1" data-category="electronics">
         <img src="images/Suave.jpeg" alt="">
         <h3>Suave</h3>
         <div class="price">R380</div>
		
      </div>
		
      <div class="product" data-name="p-2">
         <img src="images/Poison dior.jpeg" alt="">
         <h3>Poison dior</h3>
         <div class="price">R400</div>
      </div>

      <div class="product" data-name="p-3">
         <img src="images/Villian.jpg" alt="">
         <h3>Villian</h3>
         <div class="price">R350</div>
      </div>
	  
	</div>
	<div class="Shop">
         <a href="Perfumes.php" class="Shop-more">Shop more!</a>
      </div>
	  
	 
	  
	  <h1>Recently fetured Iphones..🔥🔥</h1>
	  
	  <div class="products-container">

      <div class="product" data-name="p-1" data-category="electronics">
         <img src="images/Iphone X.jpg" alt="">
         <h3>Iphone X</h3>
         <div class="price">R6300</div>
		
      </div>
		
      <div class="product" data-name="p-2">
         <img src="images/Iphone 11.jpg" alt="">
         <h3>Iphone 11</h3>
         <div class="price">R8500</div>
      </div>

      <div class="product" data-name="p-3">
         <img src="images/Iphone 13.jpeg" alt="">
         <h3>Iphone 13</h3>
         <div class="price">R10500</div>
      </div>
	  
	</div>
	
	<div class="Shop">
         <a href="Iphones.php" class="Shop-more">Shop more!</a>
      </div>

 
 <div id="contact-us">
    <div class="contact-section">
        <h1 class="sub-titlee">Contact us</h1>
        
        <div class="contact-details">
            <p><strong>Address:</strong> 123 Event Street, Mbombela, South Africa</p>
            <p><strong>Phone:</strong> +27 123 456 7890</p>
            <p><strong>Email:</strong> contact@eventstar.com</p>
        </div>
        
        <div class="social-icons">
            <a href="#"><i class="fa-brands fa-facebook"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-twitter"></i></a>
            <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
        
        <div class="content-right">
            <form class="form1" action="contact.php" method="POST">
                <input type="text" name="Name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <textarea name="Message" rows="6" placeholder="Your Message"></textarea>
                <button id="sendMessage" type="Submit">Send Message</button>
            </form>
        </div>
    </div>
</div>


</div>
  </div> 
<script src="js/header.js"></script>
<script src="js/Homepage.js"></script>
</body>
</html>