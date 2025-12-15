<?php
session_start();
include('db_connect.php');

// Fetch cart from session
$cart = $_SESSION['cart'] ?? [];

// Calculate total
$totalPrice = 0;
foreach ($cart as $item) {
    $totalPrice += $item['price'];
}

// Optional: Remove item from cart
if (isset($_GET['remove'])) {
    $index = $_GET['remove'];
    if (isset($cart[$index])) {
        unset($cart[$index]);
        $_SESSION['cart'] = array_values($cart);
        header("Location: cart.php");
        exit;
    }
}

// Optional: Clear cart
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>STEVIANREX MEN'S APPAREL - Your Cart</title>
<style>
body { 
    font-family: Arial, sans-serif; 
    margin: 0; 
    padding: 0; 
    /* ✅ New background gradient */
    background: linear-gradient(to right, #213448, #2c5364); 
}
nav { background-color: #213448; padding: 15px 0; }
.nav-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
.logo { font-size: 28px; font-weight: bold; color: #ffffff; text-decoration: none; }
.nav-links { display: flex; list-style: none; margin: 0; padding: 0; }
.nav-links li { margin-left: 30px; }
.nav-links a { text-decoration: none; color: #ffffff; font-weight: 500; transition: color 0.3s; padding: 5px 0; position: relative; }
.nav-links a:hover { color: #f0f0f0; }
.nav-links a:after { content: ''; position: absolute; width: 0; height: 2px; background: #ffffff; bottom: 0; left: 0; transition: width 0.3s; }
.nav-links a:hover:after { width: 100%; }

.container { 
    max-width: 700px; 
    margin: 30px auto; 
    padding: 25px; 
    background: #fff; /* ✅ White container stands out on dark bg */
    border-radius: 10px; 
    box-shadow: 0 4px 12px rgba(0,0,0,0.2); 
}
h1 { color: #333; margin-bottom: 20px; text-align:center; }
table { width:100%; border-collapse:collapse; margin-bottom:20px; }
th, td { padding:12px; border-bottom:1px solid #ddd; }
th { background:#213448; color:#fff; text-align:left; }
td { color:#555; }
.remove-btn { background:#dc3545; color:#fff; padding:6px 12px; border-radius:5px; text-decoration:none; font-size:14px; }
.remove-btn:hover { background:#bd2130; }
#total-price { font-size:18px; font-weight:bold; color:#007bff; margin-bottom:20px; text-align:right; }
.action-buttons { display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px; }
.action-buttons a { text-decoration:none; font-weight:bold; border-radius:6px; padding:10px 20px; }
.clear-btn { background:#6c757d; color:#fff; }
.clear-btn:hover { background:#5a6268; }
.checkout-btn { background:#28a745; color:#fff; }
.checkout-btn:hover { background:#218838; }
</style>
</head>
<body>

<nav>
<div class="nav-container">
    <a href="Product.php" class="logo">STEVIANREX MEN'S APPAREL</a>
    <ul class="nav-links">
        <li><a href="Homepage.php">Home</a></li>
        <li><a href="Product.php">Products</a></li>
        <li><a href="cart.php">Cart</a></li>
        <li><a href="checkout.php">Checkout</a></li>
        <li><a href="FAQ.php">FAQ</a></li>
        <li><a href="Reviews.php">Reviews</a></li>
        <li><a href="Contact.php">Contact Us</a></li>
    </ul>
</div>
</nav>

<div class="container">
<h1>Your Cart</h1>

<?php if (empty($cart)): ?>
    <p style="color:#666; font-size:16px;">Your cart is empty.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th style="text-align:center;">Price</th>
                <th style="text-align:center;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cart as $index => $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']); ?></td>
                <td style="text-align:center;">₱<?= number_format($item['price'], 2); ?></td>
                <td style="text-align:center;">
                    <a href="?remove=<?= $index; ?>" class="remove-btn">Remove</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<p id="total-price">Total Price: ₱<?= number_format($totalPrice,2); ?></p>

<div class="action-buttons">
    <a href="?clear=true" class="clear-btn">Clear Cart</a>
    <a href="checkout.php" class="checkout-btn">Proceed to Checkout →</a>
</div>
</div>
</body>
</html>