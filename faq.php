<?php
session_start();
include('db_connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stevian Men's Apparel - FAQ</title>
    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            margin: 0;
            padding: 0;
            /* ✅ Gradient background */
            background: linear-gradient(to right, #213448, #2c5364);
        }

        nav {
            background-color: rgba(33,52,72,0.95);
            padding: 15px 0;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #ffffff;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-links li {
            margin-left: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: #ffffff;
            font-weight: 500;
            transition: color 0.3s;
            padding: 5px 0;
            position: relative;
        }

        .nav-links a:hover {
            color: #f0f0f0;
        }

        .nav-links a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: #ffffff;
            bottom: 0;
            left: 0;
            transition: width 0.3s;
        }

        .nav-links a:hover:after {
            width: 100%;
        }

        .container {
            width: 90%;
            max-width: 700px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
        }

        .faq-section h3 {
            color: #213448;
            text-align: center;
            margin-bottom: 10px;
        }

        .faq-section p {
            text-align: center;
            color: #555;
            margin-bottom: 25px;
        }

        .faq-item {
            margin-bottom: 15px;
        }

        .question {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            background-color: #007bff;
            color: #fff;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        .question:hover {
            background-color: #0056b3;
        }

        .answer {
            display: none;
            padding: 12px 15px;
            background-color: #f9f9f9;
            border-radius: 6px;
            border: 1px solid #ddd;
            margin-top: 5px;
            color: #555;
            line-height: 1.5;
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-container">
        <a href="homepage.php" class="logo">STEVIANREX MEN'S APPAREL</a>
        <ul class="nav-links">
            <li><a href="homepage.php">Home</a></li>
            <li><a href="product.php">Products</a></lREXi>
            <li><a href="cart.php">Cart</a></li>
            <li><a href="checkout.php">Checkout</a></li>
            <li><a href="faq.php">FAQ</a></li>
            <li><a href="reviews.php">Reviews</a></li>
            <li><a href="contact.php">Contact Us</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <div class="faq-section">
        <h3>Frequently Asked Questions</h3>
        <p>Find answers to the most common questions below:</p>

        <div class="faq-item">
            <div class="question" onclick="toggleAnswer(this)">
                <span>How long does shipping take?</span>
                <span class="arrow">▼</span>
            </div>
            <div class="answer">
                Shipping usually takes 3-7 days. You'll get a tracking link once your order ships.
            </div>
        </div>

        <div class="faq-item">
            <div class="question" onclick="toggleAnswer(this)">
                <span>What is your return policy?</span>
                <span class="arrow">▼</span>
            </div>
            <div class="answer">
                You can return items within 30 days if they are unworn and in original condition.
            </div>
        </div>

        <div class="faq-item">
            <div class="question" onclick="toggleAnswer(this)">
                <span>How do I find the right size?</span>
                <span class="arrow">▼</span>
            </div>
            <div class="answer">
                Use our size guide on each product page to find your best fit.
            </div>
        </div>

        <div class="faq-item">
            <div class="question" onclick="toggleAnswer(this)">
                <span>Can I change or cancel my order?</span>
                <span class="arrow">▼</span>
            </div>
            <div class="answer">
                Contact us within a few hours of placing your order — we'll do our best to help!
            </div>
        </div>

        <div class="faq-item">
            <div class="question" onclick="toggleAnswer(this)">
                <span>What if I receive a damaged item?</span>
                <span class="arrow">▼</span>
            </div>
            <div class="answer">
                Please email us a photo within 7 days, and we'll send a replacement or refund you.
            </div>
        </div>
    </div>
</div>

<script>
function toggleAnswer(element) {
    const answer = element.nextElementSibling;
    const arrow = element.querySelector('.arrow');

    if (answer.style.display === "block") {
        answer.style.display = "none";
        arrow.textContent = "▼";
    } else {
        answer.style.display = "block";
        arrow.textContent = "▲";
    }
}
</script>

</body>
</html>