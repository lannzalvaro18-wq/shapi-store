<?php
session_start();
include('db_connect.php');

$cart = $_SESSION['cart'] ?? [];
$totalPrice = 0;

// ✅ Calculate total with quantity
foreach ($cart as $item) {
    $qty = $item['quantity'] ?? 1;
    $totalPrice += $item['price'] * $qty;
}

$message = "";

// Handle order submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);

    if (empty($cart)) {
        $message = "Your cart is empty. Please add items before proceeding.";
    } elseif (!$name || !$address || !$phone) {
        $message = "Please fill in all the fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO orders (name, address, phone, total_price, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssd", $name, $address, $phone, $totalPrice);
        $stmt->execute();
        $order_id = $stmt->insert_id;

        foreach ($cart as $item) {
            $qty = $item['quantity'] ?? 1;
            $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_name, price, size, quantity) VALUES (?,?,?,?,?)");
            $stmt2->bind_param("isdsi", $order_id, $item['name'], $item['price'], $item['size'], $qty);
            $stmt2->execute();
        }

        $_SESSION['cart'] = [];
        $message = "Thank you for your order, $name! Your order has been placed.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Stevian Men's Apparel - Checkout</title>
<style>
body { 
    font-family: 'Poppins', Arial, sans-serif; 
    margin:0; padding:0; 
    /* ✅ New gradient background */
    background: linear-gradient(to right, #213448, #2c5364); 
    color:#333;
}
nav { background-color: rgba(33,52,72,0.95); padding: 15px 0; }
.nav-container { max-width:1200px; margin:0 auto; display:flex; justify-content:space-between; align-items:center; }
.logo { font-size:28px; font-weight:bold; color:#fff; text-decoration:none; }
.nav-links { display:flex; list-style:none; margin:0; padding:0; }
.nav-links li { margin-left:30px; }
.nav-links a { text-decoration:none; color:#fff; font-weight:500; transition:color 0.3s; padding:5px 0; position:relative; }
.nav-links a:hover { color:#f0f0f0; }
.nav-links a:after { content:''; position:absolute; width:0; height:2px; background:#fff; bottom:0; left:0; transition:width 0.3s; }
.nav-links a:hover:after { width:100%; }

.container {
    max-width: 900px;
    margin: 40px auto;
    padding: 40px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
}
h1, h2 { color:#213448; margin-bottom:20px; }
#checkout-items, #total-price { margin-bottom:20px; }
.form-group { text-align:left; margin-bottom:15px; }
label { display:block; font-weight:bold; margin-bottom:5px; color:#213448; }
input { width:100%; padding:12px; border:1px solid #ccc; border-radius:6px; transition:border 0.3s; }
input:focus { border-color:#007bff; outline:none; }
button { background:#28a745; color:#fff; border:none; padding:12px 20px; border-radius:6px; cursor:pointer; font-size:16px; transition:background 0.3s; }
button:hover { background:#218838; }
.message { margin:15px 0; color:#007bff; font-weight:bold; }

.item-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
    font-size: 15px;
}
.item-table th, .item-table td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: left;
}
.item-table th {
    background-color: #213448;
    color:#fff;
}
.item-table tr:nth-child(even) {
    background:#f9f9f9;
}
#total-price {
    font-size:18px;
    font-weight:bold;
    color:#007bff;
    text-align:right;
}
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
</div>
</nav>

<div class="container">
<h1>Checkout</h1>

<div id="checkout-items">
<?php if(empty($cart)): ?>
<p>Your cart is empty.</p>
<?php else: ?>
<table class="item-table">
    <tr>
        <th>Product</th>
        <th>Size</th>
        <th>Qty</th>
        <th>Unit Price</th>
        <th>Subtotal</th>
    </tr>
    <?php foreach($cart as $item): 
        $qty = $item['quantity'] ?? 1;
        $subtotal = $item['price'] * $qty;
    ?>
    <tr>
        <td><?= htmlspecialchars($item['name']); ?></td>
        <td><?= htmlspecialchars($item['size']); ?></td>
        <td><?= $qty; ?></td>
        <td>₱<?= number_format($item['price'],2); ?></td>
        <td>₱<?= number_format($subtotal,2); ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
</div>

<p id="total-price"><strong>Total Price:</strong> ₱<?= number_format($totalPrice,2); ?></p>

<?php if($message): ?>
<div class="message"><?= htmlspecialchars($message); ?></div>
<?php endif; ?>

<h2>Shipping Information</h2>
<form method="post">
<div class="form-group">
<label for="name">Full Name</label>
<input type="text" name="name" id="name" placeholder="Enter your full name" required>
</div>
<div class="form-group">
<label for="address">Address</label>
<input type="text" name="address" id="address" placeholder="Enter your shipping address" required>
</div>
<div class="form-group">
<label for="phone">Phone Number</label>
<input type="text" name="phone" id="phone" placeholder="Enter your phone number" required>
</div>
<button type="submit">Place Order</button>
</form>
</div>
</body>
</html>