<?php
session_start();
include('db_connect.php'); // make sure this connects to your DB

// Handle review submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $rating = $_POST['rating'] ?? '';
    $review = $_POST['review'] ?? '';

    if (!empty($name) && !empty($rating) && !empty($review)) {
        $stmt = $conn->prepare("INSERT INTO reviews (name, rating, comment) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $name, $rating, $review);
        $stmt->execute();
        $stmt->close();
        $success = "Thank you! Your review has been submitted.";
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stevian Men's Apparel - Reviews</title>
    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #213448, #2c5364);
        }
        nav { background-color: rgba(33,52,72,0.95); padding: 15px 0; }
        .nav-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 28px; font-weight: bold; color: #ffffff; text-decoration: none; }
        .nav-links { display: flex; list-style: none; margin: 0; padding: 0; }
        .nav-links li { margin-left: 30px; }
        .nav-links a { text-decoration: none; color: #ffffff; font-weight: 500; transition: color 0.3s; padding: 5px 0; position: relative; }
        .nav-links a:hover { color: #f0f0f0; }
        .nav-links a:after { content: ''; position: absolute; width: 0; height: 2px; background: #ffffff; bottom: 0; left: 0; transition: width 0.3s; }
        .nav-links a:hover:after { width: 100%; }
        .container { display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .reviews-section { background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 8px 24px rgba(0,0,0,0.2); width: 100%; max-width: 500px; }
        .reviews-section h3 { color: #213448; font-weight: bold; text-align: center; margin-bottom: 10px; }
        .reviews-section p { color: #555; text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: bold; margin-bottom: 6px; color: #213448; }
        input, select, textarea { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; transition: border 0.3s; }
        input:focus, select:focus, textarea:focus { border-color: #007bff; outline: none; }
        .buttons { display: flex; gap: 12px; margin-top: 15px; }
        button { flex: 1; padding: 12px; border: none; border-radius: 6px; font-size: 15px; cursor: pointer; transition: background 0.3s; }
        button[type="submit"] { background-color: #007bff; color: #fff; }
        button[type="submit"]:hover { background-color: #0056b3; }
        button[type="reset"] { background-color: #dc3545; color: #fff; }
        button[type="reset"]:hover { background-color: #c82333; }
        .message { text-align:center; font-weight:bold; margin-bottom:15px; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <nav>
        <div class="nav-container">
            <a href="homepage.php" class="logo">STEVIANREX MEN'S APPAREL</a>
            <ul class="nav-links">
                <li><a href="Homepage.php">Home</a></li>
                <li><a href="Product.php">Products</a></li>
                <li><a href="Cart.php">Cart</a></li>
                <li><a href="Checkout.php">Checkout</a></li>
                <li><a href="FAQ.php">FAQ</a></li>
                <li><a href="Reviews.php">Reviews</a></li>
                <li><a href="Contact.php">Contact Us</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="reviews-section">
            <h3>Customer Reviews</h3>
            <p>We value your feedback! Please take a moment to share your experience.</p>

            <?php if (!empty($success)): ?>
                <div class="message success"><?= htmlspecialchars($success) ?></div>
            <?php elseif (!empty($error)): ?>
                <div class="message error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your name" required>
                </div>

                <div class="form-group">
                    <label for="rating">Rating</label>
                    <select id="rating" name="rating" required>
                        <option value="5">★★★★★ (Excellent)</option>
                        <option value="4">★★★★☆ (Good)</option>
                        <option value="3">★★★☆☆ (Average)</option>
                        <option value="2">★★☆☆☆ (Poor)</option>
                        <option value="1">★☆☆☆☆ (Terrible)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="review">Review</label>
                    <textarea id="review" name="review" rows="4" placeholder="Write your review here" required></textarea>
                </div>

                <div class="buttons">
                    <button type="submit">Submit Review</button>
                    <button type="reset">Clear Reviews</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>