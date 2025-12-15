<?php
session_start();
include('db_connect.php');

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin.php");
    exit;
}

$orderId = $_GET['id'] ?? null;
if (!$orderId) {
    echo "Invalid order ID.";
    exit;
}

// Fetch order
$orderQuery = $conn->query("SELECT * FROM orders WHERE id = $orderId");
$order = $orderQuery->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    $stmt = $conn->prepare("UPDATE orders SET name=?, address=?, phone=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $address, $phone, $orderId);
    $stmt->execute();

    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Order</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f9; padding:40px; }
        .form-box { max-width:500px; margin:auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
        h2 { text-align:center; margin-bottom:20px; }
        label { display:block; margin-top:15px; font-weight:bold; }
        input { width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:5px; }
        button { margin-top:20px; padding:10px 15px; background:#007bff; color:#fff; border:none; border-radius:5px; cursor:pointer; }
        button:hover { background:#0056b3; }
    </style>
</head>
<body>
<div class="form-box">
    <h2>Edit Order #<?= htmlspecialchars($orderId); ?></h2>
    <form method="post">
        <label>Customer Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($order['name']); ?>" required>

        <label>Address</label>
        <input type="text" name="address" value="<?= htmlspecialchars($order['address']); ?>" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($order['phone']); ?>" required>

        <button type="submit">Update Order</button>
    </form>
</div>
</body>
</html>