<?php
session_start();

// Initialize cart if not already
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_name'])) {
    $productName = trim($_POST['product_name']);
    $price = floatval($_POST['price']);
    $size = isset($_POST['size']) ? $_POST['size'] : '';
    $category = isset($_POST['category']) ? $_POST['category'] : '';

    // Add to session cart
    $_SESSION['cart'][] = [
        'name' => $productName,
        'price' => $price,
        'size' => $size,
        'category' => $category
    ];

    $message = htmlspecialchars("$productName (Size: $size) added to cart!");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Stevianrex Men's Apparel - Products</title>
<style>
    body { 
        font-family: Arial, sans-serif; 
        margin: 0; 
        padding: 0; 
        /* ✅ Changed background to gradient */
        background: linear-gradient(to right, #213448, #2c5364); 
    }
    nav { background-color: #213448; padding: 15px 0; }
    .nav-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 0 20px; }
    .logo { font-size: 24px; font-weight: bold; color: #ffffff; text-decoration: none; }
    .nav-links { display: flex; list-style: none; margin: 0; padding: 0; }
    .nav-links li { margin-left: 20px; }
    .nav-links a { text-decoration: none; color: #ffffff; font-weight: 500; transition: color 0.2s; }
    .nav-links a:hover { color: #f0f0f0; }

    .hero { background: url('banner.jpg') center/cover no-repeat; color: black; text-align: center; padding: 60px 20px; }
    .hero h1 { font-size: 42px; margin: 0 0 10px; color: white; }
    .hero p { font-size: 18px; margin: 0; color: white; }

    .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
    .section { margin-bottom: 40px; }
    .section h2 { color: #213448; margin-bottom: 15px; border-left: 6px solid #213448; padding-left: 10px; display: inline-block; background: #fff; border-radius: 4px; padding-right: 10px; }

    .product-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
    .product-card { background: #fff; border: 1px solid #e6e6e6; border-radius: 8px; padding: 15px; text-align: center; position: relative; }
    .product-card img { width: 150px; height: 150px; object-fit: cover; margin-bottom: 10px; border-radius: 6px; }
    .product-card h3 { margin: 8px 0; font-size: 1.05rem; color: #333; }
    .price { color: #007bff; font-weight: bold; margin-bottom: 8px; }
    select { padding: 6px; border-radius: 4px; border: 1px solid #ccc; margin-bottom: 8px; width: 100%; max-width: 140px; }
    .product-card form { display: flex; flex-direction: column; align-items: center; gap: 8px; }
    button { background: #007bff; color: #fff; border: none; padding: 10px 14px; border-radius: 6px; cursor: pointer; width: 100%; max-width: 160px; }
    button:hover { background: #0056b3; }
    .badge { position: absolute; top: 10px; left: 10px; background: #ff4757; color: #fff; padding: 4px 8px; font-size: 12px; border-radius: 4px; }
    .message { color: green; font-weight: bold; margin-bottom: 12px; text-align: center; }

    footer { background: #213448; color: #fff; text-align: center; padding: 20px; margin-top: 40px; }
    .cart-count { background: #fff; color: #213448; padding: 4px 8px; border-radius: 4px; font-weight: bold; }

    @media (max-width:700px) { 
        .nav-container { flex-direction: column; gap: 10px; } 
        .hero h1 { font-size:28px; } 
    }
</style>
</head>
<body>

<nav>
    <div class="nav-container">
        <a href="product.php" class="logo">STEVIANREX MEN'S APPAREL</a>
        <ul class="nav-links">
            <li><a href="homepage.php">Home</a></li>
            <li><a href="product.php">Products</a></li>
            <li><a href="cart.php">Cart (<span class="cart-count"><?php echo count($_SESSION['cart']); ?></span>)</a></li>
            <li><a href="checkout.php">Checkout</a></li>
            <li><a href="reviews.php">Reviews</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </div>
</nav>

<div class="hero">
    <h1>Style Meets Comfort</h1>
    <p>Discover premium apparel at affordable prices</p>
</div>

<div class="container">

    <?php if(isset($message)): ?>
        <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>

    <!-- Section: T-Shirts (existing) -->
    <div class="section" id="tshirts">
        <h2>T-Shirts</h2>
        <div class="product-grid">
            <!-- Khaki T-Shirt -->
            <div class="product-card">
                <div class="badge">New</div>
                <img src="shirt1.jpg" alt="Midnight Blue Basic">
                <h3>Midnight Blue Basic</h3>
                <div class="price">₱150.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">Small</option>
                        <option value="Medium">Medium</option>
                        <option value="Large">Large</option>
                        <option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Midnight Blue Basic">
                    <input type="hidden" name="price" value="150">
                    <input type="hidden" name="category" value="T-Shirts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <!-- Gray T-Shirt -->
            <div class="product-card">
                <img src="shirt2.jpg" alt="Urban Sketch Tee">
                <h3>Urban Sketch Tee</h3>
                <div class="price">₱200.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">Small</option>
                        <option value="Medium">Medium</option>
                        <option value="Large">Large</option>
                        <option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Urban Sketch Tee">
                    <input type="hidden" name="price" value="200">
                    <input type="hidden" name="category" value="T-Shirts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <!-- Basic T-Shirt -->
            <div class="product-card">
                <div class="badge">Sale</div>
                <img src="shirt3.jpg" alt="Textured Teal Shirt">
                <h3>Textured Teal Shirt</h3>
                <div class="price">₱250.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">Small</option>
                        <option value="Medium">Medium</option>
                        <option value="Large">Large</option>
                        <option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Textured Teal Shirt">
                    <input type="hidden" name="price" value="250">
                    <input type="hidden" name="category" value="T-Shirts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="shirt4.jpg" alt="Deep Green Basic">
                <h3>Deep Green Basic</h3>
                <div class="price">₱200.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">Small</option>
                        <option value="Medium">Medium</option>
                        <option value="Large">Large</option>
                        <option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Deep Green Basic">
                    <input type="hidden" name="price" value="200">
                    <input type="hidden" name="category" value="T-Shirts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="shirt5.jpg" alt="Topless Ride Tee">
                <h3>Topless Ride Tee</h3>
                <div class="price">₱200.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">Small</option>
                        <option value="Medium">Medium</option>
                        <option value="Large">Large</option>
                        <option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Topless Ride Tee">
                    <input type="hidden" name="price" value="200">
                    <input type="hidden" name="category" value="T-Shirts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Section: Polo Shirts -->
    <div class="section" id="polo">
        <h2>Polo Shirts</h2>
        <div class="product-grid">
            <div class="product-card">
                <img src="poloshirt1.jpg" alt="Midnight Luxe Polo">
                <h3>Midnight Luxe Polo</h3>
                <div class="price">₱250.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Midnight Luxe Polo">
                    <input type="hidden" name="price" value="250">
                    <input type="hidden" name="category" value="Polo Shirts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="poloshirt2.jpg" alt="Dark Ocean Contrast Polo">
                <h3>Dark Ocean Contrast Polo</h3>
                <div class="price">₱230.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Dark Ocean Contrast Polo">
                    <input type="hidden" name="price" value="230">
                    <input type="hidden" name="category" value="Polo Shirts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="poloshirt3.jpg" alt="Green Scene Polo">
                <h3>Green Scene Polo</h3>
                <div class="price">₱200.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Green Scene Polo">
                    <input type="hidden" name="price" value="200">
                    <input type="hidden" name="category" value="Polo Shirts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="poloshirt4.jpg" alt="Shadow Edge Polo">
                <h3>Shadow Edge Polo</h3>
                <div class="price">₱250.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Green Contrast Polo">
                    <input type="hidden" name="price" value="250">
                    <input type="hidden" name="category" value="Shadow Edge Polo">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="poloshirt5.jpg" alt="Vanilla Bean Polo">
                <h3>Vanilla Bean Polo</h3>
                <div class="price">₱300.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Vanilla Bean Polo">
                    <input type="hidden" name="price" value="300">
                    <input type="hidden" name="category" value="Polo Shirts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Section: Dress Shirts -->
    <div class="section" id="dressshirts">
        <h2>Dress Shirts</h2>
        <div class="product-grid">
            <div class="product-card">
                <img src="dress_shirt1.jpg" alt="Cloud White Dress Shirt">
                <h3>Cloud White Dress Shirt</h3>
                <div class="price">₱350.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Cloud White Dress Shirt">
                    <input type="hidden" name="price" value="350">
                    <input type="hidden" name="category" value="Dress Shirts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="dress_shirt2.jpg" alt="Night Fall Dress Shirt">
                <h3>Night Fall Dress Shirt</h3>
                <div class="price">₱280.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Night Fall Dress Shirt">
                    <input type="hidden" name="price" value="280">
                    <input type="hidden" name="category" value="Dress Shirts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="dress_shirt3.jpg" alt="Sky Blue Dress Shirt">
                <h3>Sky Blue Dress Shirt</h3>
                <div class="price">₱320.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Sky Blue Dress Shirt">
                    <input type="hidden" name="price" value="320">
                    <input type="hidden" name="category" value="Dress Shirts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="dress_shirt4.jpg" alt="Midnight Blue Dress Shirt">
                <h3>Midnight Blue Dress Shirt</h3>
                <div class="price">₱350.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Midnight Blue Dress Shirt">
                    <input type="hidden" name="price" value="350">
                    <input type="hidden" name="category" value="Dress Shirts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="dress_shirt5.jpg" alt="Stone Gray Dress Shirt">
                <h3>Stone Gray Dress Shirt</h3>
                <div class="price">₱250.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Stone Gray Dress Shirt">
                    <input type="hidden" name="price" value="250">
                    <input type="hidden" name="category" value="Dress Shirts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Section: Suits -->
    <div class="section" id="suits">
        <h2>Suits</h2>
        <div class="product-grid">
            <div class="product-card">
                <img src="suit1.jpg" alt="Classic Slim Suit">
                <h3>Classic Slim Suit</h3>
                <div class="price">₱1250.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Classic Slim Suit">
                    <input type="hidden" name="price" value="1250">
                    <input type="hidden" name="category" value="Suits">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="suit2.jpg" alt="Modern Patterned Suit">
                <h3>Modern Patterned Suit</h3>
                <div class="price">₱1100.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Modern Patterned Suit">
                    <input type="hidden" name="price" value="1100">
                    <input type="hidden" name="category" value="Suits">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="suit3.jpg" alt="Lightweight Linen Suit">
                <h3>Lightweight Linen Suit</h3>
                <div class="price">₱1500.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Lightweight Linen Suit">
                    <input type="hidden" name="price" value="1500">
                    <input type="hidden" name="category" value="Suits">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="suit4.jpg" alt="Executive Checkered Suit">
                <h3>Executive Checkered Suit</h3>
                <div class="price">₱1200.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Executive Checkered Suit">
                    <input type="hidden" name="price" value="1200">
                    <input type="hidden" name="category" value="Suits">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="suit5.jpg" alt="Modern Pinstripe Suit">
                <h3>Modern Pinstripe Suit</h3>
                <div class="price">₱1000.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Modern Pinstripe Suit">
                    <input type="hidden" name="price" value="1000">
                    <input type="hidden" name="category" value="Suits">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Section: Hoodies -->
    <div class="section" id="hoodies">
        <h2>Hoodies</h2>
        <div class="product-grid">
            <div class="product-card">
                <img src="hoodie1.jpg" alt="Basic Fleece Hoodie">
                <h3>Basic Fleece Hoodie</h3>
                <div class="price">₱450.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Basic Fleece Hoodie">
                    <input type="hidden" name="price" value="450">
                    <input type="hidden" name="category" value="Hoodies">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="hoodie2.jpg" alt="Beige Graphic Hoodie">
                <h3>Beige Graphic Hoodie</h3>
                <div class="price">₱350.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Beige Graphic Hoodie">
                    <input type="hidden" name="price" value="350">
                    <input type="hidden" name="category" value="Hoodies">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="hoodie3.jpg" alt="Neutral Pullover Hoodie">
                <h3>Neutral Pullover Hoodie</h3>
                <div class="price">₱400.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Neutral Pullover Hoodie">
                    <input type="hidden" name="price" value="400">
                    <input type="hidden" name="category" value="Hoodies">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="hoodie4.jpg" alt="Maroon Graphic Hoodie">
                <h3>Maroon Graphic Hoodie</h3>
                <div class="price">₱300.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Maroon Graphic Hoodie">
                    <input type="hidden" name="price" value="300">
                    <input type="hidden" name="category" value="Hoodies">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="hoodie5.jpg" alt="Royal Blue Hoodie">
                <h3>Royal Blue Hoodie</h3>
                <div class="price">₱250.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Royal Blue Hoodie">
                    <input type="hidden" name="price" value="4250">
                    <input type="hidden" name="category" value="Hoodies">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Section: Jeans -->
    <div class="section" id="jeans">
        <h2>Jeans</h2>
        <div class="product-grid">
            <div class="product-card">
                <img src="jeans1.jpg" alt="Slim Straight Jeans">
                <h3>Slim Straight Jeans</h3>
                <div class="price">₱200.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="28">28</option><option value="30">30</option><option value="32">32</option><option value="34">34</option>
                    </select>
                    <input type="hidden" name="product_name" value="Slim Straight Jeans">
                    <input type="hidden" name="price" value="200">
                    <input type="hidden" name="category" value="Jeans">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="jeans2.jpg" alt="Relaxed Jeans">
                <h3>Relaxed Bootcut Jeans</h3>
                <div class="price">₱350.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="28">28</option><option value="30">30</option><option value="32">32</option><option value="34">34</option>
                    </select>
                    <input type="hidden" name="product_name" value="Relaxed Bootcut Jeans">
                    <input type="hidden" name="price" value="350">
                    <input type="hidden" name="category" value="Jeans">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="jeans3.jpg" alt="Dark Wash Jeans">
                <h3>Dark Wash Denim</h3>
                <div class="price">₱300.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="28">28</option><option value="30">30</option><option value="32">32</option><option value="34">34</option>
                    </select>
                    <input type="hidden" name="product_name" value="Dark Wash Denim">
                    <input type="hidden" name="price" value="300">
                    <input type="hidden" name="category" value="Jeans">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="jeans4.jpg" alt="Relaxed Jeans">
                <h3>Classic Bootcut Jeans</h3>
                <div class="price">₱400.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="28">28</option><option value="30">30</option><option value="32">32</option><option value="34">34</option>
                    </select>
                    <input type="hidden" name="product_name" value="Relaxed Bootcut Jeans">
                    <input type="hidden" name="price" value="400">
                    <input type="hidden" name="category" value="Jeans">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="jeans5.jpg" alt="Relaxed Jeans">
                <h3>Acid Wash Bootcut Jeans</h3>
                <div class="price">₱280.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="28">28</option><option value="30">30</option><option value="32">32</option><option value="34">34</option>
                    </select>
                    <input type="hidden" name="product_name" value="Relaxed Bootcut Jeans">
                    <input type="hidden" name="price" value="280">
                    <input type="hidden" name="category" value="Jeans">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Section: Pants -->
    <div class="section" id="pants">
        <h2>Pants</h2>
        <div class="product-grid">
            <div class="product-card">
                <img src="pants1.jpg" alt="Tailored Wool Trousers">
                <h3>Tailored Wool Trousers</h3>
                <div class="price">₱400.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Tailored Wool Trousers">
                    <input type="hidden" name="price" value="400">
                    <input type="hidden" name="category" value="Pants">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="pants2.jpg" alt="Slim-Fit Trousers">
                <h3>Slim-Fit Ankle Trousers</h3>
                <div class="price">₱450.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Slim-Fit Ankle Trousers">
                    <input type="hidden" name="price" value="450">
                    <input type="hidden" name="category" value="Pants">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="pants3.jpg" alt="Stretch Cotton Trousers">
                <h3>Stretch Cotton Trousers</h3>
                <div class="price">₱350.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Stretch Cotton Trousers">
                    <input type="hidden" name="price" value="350">
                    <input type="hidden" name="category" value="Pants">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="pants4.jpg" alt="Slim-Fit Trousers">
                <h3>Navy Ankle Trousers</h3>
                <div class="price">₱400.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Slim-Fit Ankle Trousers">
                    <input type="hidden" name="price" value="400">
                    <input type="hidden" name="category" value="Pants">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="pants5.jpg" alt="Slim-Fit Trousers">
                <h3>Beige Ankle Trousers</h3>
                <div class="price">₱380.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Slim-Fit Ankle Trousers">
                    <input type="hidden" name="price" value="380">
                    <input type="hidden" name="category" value="Pants">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Section: Shorts -->
    <div class="section" id="shorts">
        <h2>Shorts</h2>
        <div class="product-grid">
            <div class="product-card">
                <img src="shorts1.jpg" alt="Green Graphic Short">
                <h3>Black Sport Short</h3>
                <div class="price">₱200.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Green Graphic Short">
                    <input type="hidden" name="price" value="200">
                    <input type="hidden" name="category" value="Shorts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="short2.jpg" alt="Brown Chino Short">
                <h3>Green Graphic Chino Short</h3>
                <div class="price">₱250.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Brown Chino Short">
                    <input type="hidden" name="price" value="250">
                    <input type="hidden" name="category" value="Shorts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="short3.jpg" alt="Khaki Short">
                <h3>Green Sport Short</h3>
                <div class="price">₱200.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Khaki Short">
                    <input type="hidden" name="price" value="200">
                    <input type="hidden" name="category" value="Shorts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="short4.jpg" alt="Brown Chino Short">
                <h3>Grey Chino Short</h3>
                <div class="price">₱150.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Brown Chino Short">
                    <input type="hidden" name="price" value="150">
                    <input type="hidden" name="category" value="Shorts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <img src="short5.jpg" alt="Brown Chino Short">
                <h3>Brown Chino Short</h3>
                <div class="price">220.00</div>
                <form method="post">
                    <select name="size" required>
                        <option value="Small">S</option><option value="Medium">M</option><option value="Large">L</option><option value="XL">XL</option>
                    </select>
                    <input type="hidden" name="product_name" value="Brown Chino Short">
                    <input type="hidden" name="price" value="220">
                    <input type="hidden" name="category" value="Shorts">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>

</div> <!-- .container -->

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
