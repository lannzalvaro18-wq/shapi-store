<?php
session_start();
include('db_connect.php');
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: homepage.php");
        exit;
    } else {
        $message = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Stevian Men's Apparel</title>
<style>
/* Existing CSS unchanged */
body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
nav { background-color: #213448; padding: 15px 0; }
.nav-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
.logo { font-size: 24px; font-weight: bold; color: #ffffff; text-decoration: none; }
.nav-links { display: flex; list-style: none; margin: 0; padding: 0; }
.nav-links li { margin-left: 30px; }
.nav-links a { text-decoration: none; color: #ffffff; font-weight: 500; transition: color 0.3s; padding: 5px 0; position: relative; }
.nav-links a:hover { color: #f0f0f0; }
.nav-links a:after { content: ''; position: absolute; width: 0; height: 2px; background: #ffffff; bottom: 0; left: 0; transition: width 0.3s; }
.nav-links a:hover:after { width: 100%; }
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav>
<div class="nav-container">
    <a href="#" class="logo">STEVIAN MEN'S APPAREL</a>
    <ul class="nav-links">
        <li><a href="Homepage.php">Home</a></li>
        <li><a href="Product.php">Products</a></li>
        <li><a href="Cart.php">Cart</a></li>
        <li><a href="Checkout.php">Checkout</a></li>
        <li><a href="Account.php">My Account</a></li>
        <li><a href="FAQ.php">FAQ</a></li>
        <li><a href="Reviews.php">Reviews</a></li>
        <li><a href="Contact.php">Contact Us</a></li>
    </ul>
</div>
</nav>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">
<h2 class="text-center mb-4">My Account</h2>
<p class="text-center text-muted">Sign in to view your order history or create a new account.</p>

<?php if ($message) echo "<p class='text-danger'>$message</p>"; ?>

<form method="POST">
<div class="mb-3">
<label class="form-label">Username</label>
<input type="text" name="username" class="form-control" placeholder="Enter your username" required>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control" placeholder="Enter your password" required>
</div>

<div class="d-grid">
<button type="submit" class="btn btn-primary">Login</button>
</div>
</form>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
