<?php
session_start();
include 'Best_database.php';

$data = json_decode(file_get_contents("php://input"), true);
$reference = $data['reference'];
$email = $data['email'];
$cart = $_SESSION['cart'] ?? [];

foreach ($cart as $product_id => $quantity) {
    $stmt = $conn->prepare("INSERT INTO orders (product_id, quantity, email, payment_reference) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $product_id, $quantity, $email, $reference);
    $stmt->execute();
    $stmt->close();
}

// Clear cart after success
unset($_SESSION['cart']);

echo "Order recorded";
