<?php
session_start();
include('db_connect.php');

// --- Simple Admin Authentication ---
$adminPassword = "admin123"; // Change this securely in production
if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['password']) && $_POST['password'] === $adminPassword) {
            $_SESSION['admin_logged_in'] = true;
            header("Location: admin.php");
            exit;
        } else {
            $error = "Incorrect password!";
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Stevian Admin Login</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
        <style>
            body {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .login-box {
                background: #fff;
                padding: 40px;
                border-radius: 12px;
                box-shadow: 0 8px 20px rgba(0,0,0,0.2);
                width: 100%;
                max-width: 400px;
                text-align: center;
            }
            h2 { margin-bottom: 20px; color: #2c5364; }
            input {
                width: 100%;
                padding: 12px;
                margin: 10px 0;
                border: 1px solid #ccc;
                border-radius: 8px;
            }
            button {
                width: 100%;
                padding: 12px;
                background: #2c5364;
                color: #fff;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                transition: background 0.3s ease;
            }
            button:hover { background: #203a43; }
            .error { color: red; margin-bottom: 15px; }
        </style>
    </head>
    <body>
        <div class="login-box">
            <h2>Admin Login</h2>
            <?php if(isset($error)) echo "<div class='error'>" . htmlspecialchars($error) . "</div>"; ?>
            <form method="post">
                <input type="password" name="password" placeholder="Enter Admin Password" required>
                <button type="submit">Login</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// --- Logout ---
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// --- Handle Delete Actions ---
if (isset($_GET['delete_order'])) {
    $orderId = (int)$_GET['delete_order'];

    // Delete order items
    if ($stmtItems = $conn->prepare("DELETE FROM order_items WHERE order_id = ?")) {
        $stmtItems->bind_param("i", $orderId);
        $stmtItems->execute();
        $stmtItems->close();
    }

    // Delete order
    if ($stmtOrder = $conn->prepare("DELETE FROM orders WHERE id = ?")) {
        $stmtOrder->bind_param("i", $orderId);
        $stmtOrder->execute();
        $stmtOrder->close();
    }

    // Optional: you can show a message if you want (UI block is currently removed)
    $_SESSION['message'] = "Order #$orderId deleted successfully!";
    header("Location: admin.php");
    exit;
}

if (isset($_GET['delete_review'])) {
    $reviewId = (int)$_GET['delete_review'];

    if ($stmtReview = $conn->prepare("DELETE FROM reviews WHERE id = ?")) {
        $stmtReview->bind_param("i", $reviewId);
        $stmtReview->execute();
        $stmtReview->close();
    }

    $_SESSION['message'] = "Review deleted successfully!";
    header("Location: admin.php");
    exit;
}

// --- Handle Delete Contact Message ---
if (isset($_GET['delete_message'])) {
    $msgId = (int)$_GET['delete_message'];
    if ($stmtMsg = $conn->prepare("DELETE FROM contact_messages WHERE id = ?")) {
        $stmtMsg->bind_param("i", $msgId);
        $stmtMsg->execute();
        $stmtMsg->close();
    }
    $_SESSION['message'] = "Message deleted successfully!";
    header("Location: admin.php");
    exit;
}

// --- Fetch Orders ---
$orderQuery = $conn->query("SELECT * FROM orders ORDER BY id DESC");
$orders = $orderQuery ? $orderQuery->fetch_all(MYSQLI_ASSOC) : [];

// --- Fetch Reviews ---
$reviewQuery = $conn->query("SELECT * FROM reviews ORDER BY created_at DESC");
$reviews = $reviewQuery ? $reviewQuery->fetch_all(MYSQLI_ASSOC) : [];

// --- Fetch Contact Messages ---
$contactQuery = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$contacts = $contactQuery ? $contactQuery->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Stevian Admin Panel</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
    body { margin: 0; font-family: 'Poppins', sans-serif; background: linear-gradient(to right, #213448, #2c5364); }
    .header { background: #2c5364; color: #fff; padding: 20px; text-align: center; font-size: 24px; font-weight: 600; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .container { max-width: 1100px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.2); }
    h1 { text-align: center; margin-bottom: 30px; color: #333; }
    .logout { float: right; background: #dc3545; color: #fff; padding: 8px 14px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; margin-bottom: 20px; }
    .logout:hover { background: #bd2130; }
    .card { background:#fff; border:1px solid #ddd; border-radius:10px; padding:20px; margin-bottom:30px; box-shadow:0 4px 12px rgba(0,0,0,0.05); }
    .table { width:100%; border-collapse:collapse; margin-top:15px; font-size:14px; }
    .table thead tr { background:#f1f1f1; }
    .table th, .table td { padding:8px; text-align:left; }
    .badge { display:inline-block; padding:4px 8px; border-radius:6px; font-size:12px; background:#eef; color:#213448; }
    .btn { padding:6px 12px; border-radius:5px; text-decoration:none; display:inline-block; margin-right:5px; }
    .btn-edit { background:#ffc107; color:#000; }
    .btn-delete { background:#dc3545; color:#fff; }
    .btn-delete:hover { background:#c82333; }
    .section-title { display:flex; align-items:center; gap:10px; margin-bottom:15px; }
    /* .message UI intentionally omitted based on your preference */
</style>
</head>
<body>

<div class="header">Stevian Admin Panel</div>

<div class="container">
    <form method="post" style="text-align:right;">
        <button name="logout" class="logout">Logout</button>
    </form>

    <!-- Orders Section -->
    <h1>Customer Orders</h1>
    <?php if (!empty($orders)): ?>
        <?php foreach ($orders as $order): ?>
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <h3 style="margin:0;">Order #<?= htmlspecialchars($order['id']); ?></h3>
                <div>
                    <a class="btn btn-edit" href="edit_order.php?id=<?= urlencode($order['id']); ?>">Edit</a>
                    <a class="btn btn-delete" href="admin.php?delete_order=<?= urlencode($order['id']); ?>"
                       onclick="return confirm('Are you sure you want to delete this order?');">Delete</a>
                </div>
            </div>

            <p><strong>Customer:</strong> <?= htmlspecialchars($order['name'] ?? ''); ?> <span class="badge"><?= htmlspecialchars($order['created_at'] ?? ''); ?></span></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($order['address'] ?? ''); ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone'] ?? ''); ?></p>

            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Size</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $orderId = (int)$order['id'];
                    $itemsQuery = $conn->query("SELECT * FROM order_items WHERE order_id={$orderId}");
                    $items = $itemsQuery ? $itemsQuery->fetch_all(MYSQLI_ASSOC) : [];
                    foreach ($items as $item) {
                        $qty = isset($item['quantity']) ? (int)$item['quantity'] : 1;
                        $price = isset($item['price']) ? (float)$item['price'] : 0;
                        $subtotal = $qty * $price;
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($item['product_name'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($item['size'] ?? ''); ?></td>
                            <td><?= $qty; ?></td>
                            <td>₱<?= number_format($price, 2); ?></td>
                            <td>₱<?= number_format($subtotal, 2); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <p style="margin-top:15px; font-weight:bold; font-size:16px;">Total Price: ₱<?= number_format((float)($order['total_price'] ?? 0), 2); ?></p>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="card"><p>No orders found.</p></div>
    <?php endif; ?>

    <!-- Reviews Section -->
    <h1>Customer Reviews</h1>
    <?php if (!empty($reviews)): ?>
        <?php foreach ($reviews as $review): ?>
        <div class="card">
            <div class="section-title">
                <h3 style="margin:0;"><?= htmlspecialchars($review['name'] ?? 'Anonymous'); ?></h3>
                <span class="badge"><?= htmlspecialchars($review['created_at'] ?? ''); ?></span>
            </div>
            <p><strong>Rating:</strong> <?= htmlspecialchars($review['rating'] ?? ''); ?>/5</p>
            <p><strong>Review:</strong><br><?= nl2br(htmlspecialchars($review['comment'] ?? '')); ?></p>
            <div style="margin-top:10px;">
                <a class="btn btn-delete" href="admin.php?delete_review=<?= urlencode($review['id']); ?>"
                   onclick="return confirm('Delete this review?');">Delete</a>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="card"><p>No reviews yet.</p></div>
    <?php endif; ?>

    <!-- Customer Questions Section -->
<h1>Customer Questions</h1>
<?php if (!empty($contacts)): ?>
    <?php foreach ($contacts as $msg): ?>
    <div class="card">
        <div class="section-title">
            <h3 style="margin:0;"><?= htmlspecialchars($msg['name'] ?? 'Anonymous'); ?></h3>
            <span class="badge"><?= htmlspecialchars($msg['created_at'] ?? ''); ?></span>
        </div>
        <p><strong>Email:</strong> <?= htmlspecialchars($msg['email'] ?? ''); ?></p>
        <p><strong>Message:</strong><br><?= nl2br(htmlspecialchars($msg['message'] ?? '')); ?></p>
        <div style="margin-top:10px;">
            <a class="btn btn-delete" href="admin.php?delete_message=<?= urlencode($msg['id']); ?>"
               onclick="return confirm('Delete this message?');">Delete</a>
        </div>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="card"><p>No messages received yet.</p></div>
<?php endif; ?>
</div>

</body>
</html>