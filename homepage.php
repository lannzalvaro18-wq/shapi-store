<?php
session_start();
include('db_connect.php');

// --- Handle Logout ---
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php"); // redirect back to login page
    exit;
}

$categories = [
    ["T-Shirts", "shirt1.jpg"],
    ["Polo Shirts", "poloshirt1.jpg"],
    ["Jeans", "jeans1.jpg"],
    ["Pants", "pants1.jpg"],
    ["Hoodies", "hoodie.jpg"],
    ["Suits", "suit1.jpg"],
    ["Shorts", "shorts1.jpg"],
    ["Dress Shirts", "dress_shirt1.jpg"]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>STEVIANREX MEN'S APPAREL</title>
<style>
body { 
    font-family: 'Poppins', Arial, sans-serif; 
    margin: 0; 
    padding: 0; 
    background: linear-gradient(to right, #213448, #2c5364); 
    color: #333;
}
nav { background-color: rgba(33,52,72,0.95); padding: 15px 0; }
.nav-container { 
    max-width: 1200px; 
    margin: 0 auto; 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
}
.logo { 
    font-size: 30px;   
    font-weight: bold; 
    color: #ffffff; 
    text-decoration: none; 
    text-transform: uppercase; 
    margin-right: auto; 
}
.nav-links { display: flex; list-style: none; margin: 0; padding: 0; }
.nav-links li { margin-left: 30px; }
.nav-links a { text-decoration: none; color: #ffffff; font-weight: 500; transition: color 0.3s; padding: 5px 0; position: relative; }
.nav-links a:hover { color: #f0f0f0; }
.nav-links a:after { content: ''; position: absolute; width: 0; height: 2px; background: whitesmoke; bottom: 0; left: 0; transition: width 0.3s; }
.nav-links a:hover:after { width: 100%; }

/* ✅ Logout button style */
.logout-btn {
    background: #dc3545;
    color: #fff;
    border: none;
    padding: 8px 14px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    margin-left: 20px;
}
.logout-btn:hover { background: #bd2130; }

.hero-banner {
    background: whitesmoke;
    padding: 80px 20px;
    text-align: center;
    border-bottom: 4px solid #213448;
}
.hero-content {
    display: inline-block;
    padding: 30px 40px;
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
}
.hero-logo {
    width: 220px;
    height: auto;
    margin-bottom: 25px;
}
.hero-content h1 {
    font-size: 2.5rem;
    color: #213448;
    margin-bottom: 10px;
}
.hero-content p {
    font-size: 1.2rem;
    color: #555;
}
.categories { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
.categories h2 { text-align: center; margin-bottom: 30px; color: #fff; font-size: 2rem; }
.category-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
.category-item { background-color: #547792; border-radius: 10px; padding: 20px; text-align: center; transition: transform 0.3s, box-shadow 0.3s; }
.category-item:hover { transform: translateY(-5px); box-shadow: 0 5px 45px #94B4C1; }
.category-item img { width: 100%; height: 300px; object-fit: cover; border-radius: 8px; margin-bottom: 15px; }
.category-item h3 { margin: 0; color: whitesmoke; font-size: 1.2rem; }

.cta { text-align: center; margin: 50px 0; }
.cta a {
    background: #28a745;
    color: #fff;
    padding: 15px 30px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 1.1rem;
    font-weight: bold;
    transition: background 0.3s;
}
.cta a:hover { background: #218838; }

.footer { background-color: #213448; color: white; padding: 30px 0; text-align: center; }
.footer-container { max-width: 1200px; margin: 0 auto; }
.footer-left h4 { margin-bottom: 10px; font-size: 1.5rem; }
.footer-left p { font-size: 0.9rem; color: #ccc; }
</style>
</head>
<body>

<nav>
<div class="nav-container">
    <a href="homepage.php" class="logo">STEVIANREX MEN'S APPAREL</a>
    <ul class="nav-links">
        <li><a href="homepage.php">Home</a></li>
        <li><a href="product.php">Products</a></li>
        <li><a href="cart.php">Cart</a></li>
        <li><a href="checkout.php">Checkout</a></li>
        <li><a href="faq.php">FAQ</a></li>
        <li><a href="reviews.php">Reviews</a></li>
        <li><a href="contact.php">Contact Us</a></li>
    </ul>
    <!-- ✅ Logout button -->
    <form method="post" style="margin:0;">
        <button type="submit" name="logout" class="logout-btn">Logout</button>
    </form>
</div>
</nav>

<section class="hero-banner">
    <div class="hero-content">
        <img src="stevianlogo2.png" alt="Stevian Logo" class="hero-logo">
        <h1>Welcome to Stevianrex Men's Apparel</h1>
        <p>Quality clothing for every occasion</p>
    </div>
</section>

<section class="categories">
<h2>Shop By Category</h2>
<div class="category-grid">
<?php foreach ($categories as $category): ?>
<div class="category-item">
    <a href="product.php"><img src="<?php echo $category[1]; ?>" alt="<?php echo $category[0]; ?>"></a>
    <h3><?php echo $category[0]; ?></h3>
</div>
<?php endforeach; ?>
</div>
</section>

<div class="cta">
    <a href="product.php">Start Shopping Now</a>
</div>

<footer class="footer">
<div class="footer-container">
    <div class="footer-left">
        <h4>STEVIANREX MEN'S APPAREL</h4>
        <p>© 2025 All rights reserved.</p>
    </div>
</div>
</footer>
</body>
</html>