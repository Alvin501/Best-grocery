<?php
session_start();

// Get product ID and quantity from POST
$productId = $_POST['product_id'];
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add or increase quantity
if (isset($_SESSION['cart'][$productId])) {
    $_SESSION['cart'][$productId] += $quantity;
} else {
    $_SESSION['cart'][$productId] = $quantity;
}

// Return JSON with total items in cart
$response = [
    'status' => 'success',
    'cart_count' => array_sum($_SESSION['cart'])
];

echo json_encode($response);
?>
