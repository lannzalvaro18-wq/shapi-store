<?php
session_start();
include('db_connect.php');

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin.php");
    exit;
}

if (isset($_GET['id'])) {
    $orderId = intval($_GET['id']);

    // Delete items first (foreign key dependency)
    $conn->query("DELETE FROM order_items WHERE order_id = $orderId");

    // Then delete the order
    $conn->query("DELETE FROM orders WHERE id = $orderId");

    header("Location: admin.php");
    exit;
} else {
    echo "Invalid order ID.";
}
?>