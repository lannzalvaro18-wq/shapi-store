<?php
session_start();
include('db_connect.php'); // ensure this connects to your DB

// Handle contact form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);
        $stmt->execute();
        $stmt->close();
        $success = "Your message has been sent!";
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
    <title>Stevian Men's Apparel - Contact Us</title>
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
        .container { width: 90%; max-width: 700px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 8px 24px rgba(0,0,0,0.2); }
        .contact-form h3 { color: #213448; text-align: center; margin-bottom: 10px; }
        .contact-form p { text-align: center; color: #555; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: bold; margin-bottom: 6px; color: #213448; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; transition: border 0.3s; }
        input:focus, textarea:focus { border-color: #007bff; outline: none; }
        button { display: block; width: 100%; padding: 12px; background-color: #007bff; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; transition: background 0.3s; }
        button:hover { background-color: #0056b3; }
        .contact-info { margin-top: 30px; padding-top: 20px; border-top: 1px solid #ccc; text-align: center; }
        .contact-info h4 { color: #213448; margin-bottom: 15px; }
        .contact-info p { color: #555; margin-bottom: 8px; }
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

    <div class="contact-form">
        <h3>Contact Us</h3>
        <p>If you have any questions, feel free to reach out!</p>

        <!-- ✅ Show success/error messages -->
        <?php if (!empty($success)): ?>
            <div class="message success"><?= htmlspecialchars($success) ?></div>
        <?php elseif (!empty($error)): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label>Your Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>

            <div class="form-group">
                <label>Your Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Your Message</label>
                <textarea name="message" rows="4" placeholder="Write your message here" required></textarea>
            </div>

            <button type="submit">Submit</button>
        </form>
    </div>

    <div class="contact-info">
        <h4>Our Contact Information</h4>
        <p>📞 Phone: (63+) 123 456 7890</p>
        <p>📧 Email: Stevianmensapparel@gmail.com</p>
        <p>📍 Address: Binalonan, Pangasinan</p>
    </div>

</div>

</body>
</html>