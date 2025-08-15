<?php
session_start();
include 'Best_database.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css'>
    <div class='container mt-5'>
        <h4 class='text-center'>Your cart is empty.</h4>
        <div class='text-center mt-3'>
            <a href='index.php' class='btn btn-primary'>Continue Shopping</a>
        </div>
    </div>";
    exit;
}

$product_ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($product_ids), '?'));
$types = str_repeat('i', count($product_ids));

$sql = "SELECT * FROM products WHERE id IN ($placeholders)";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$product_ids);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .cart-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        .cart-item {
            border-bottom: 1px solid #ccc;
            padding: 15px 0;
        }
        .qty-box {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .qty-box form {
            display: inline;
        }
        .btn-qty {
            padding: 0 8px;
            font-size: 14px;
        }
        .cart-total {
            font-size: 1.2rem;
            font-weight: bold;
        }
        .btn-checkout {
            background-color: #28a745;
            color: white;
        }
        .btn-checkout:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>  
<div class="container mt-5">
    <h3 class="mb-4">Shopping Cart</h3>

    <?php
    $total = 0;
    while ($product = $result->fetch_assoc()):
        $product_id = $product['id'];
        $quantity = $_SESSION['cart'][$product_id];
        $subtotal = $product['price'] * $quantity;
        $total += $subtotal;
    ?>
    <div class="row align-items-center cart-item">
        <div class="col-2">
            <img src="images/<?php echo $product['image']; ?>" class="cart-image" alt="<?php echo $product['name']; ?>">
        </div>
        <div class="col-4">
            <h5><?php echo $product['name']; ?></h5>
            <p class="text-muted">GHS <?php echo number_format($product['price'], 2); ?></p>
        </div>
        <div class="col-2 qty-box">
            <form method="post" action="update_cart.php" style="display:inline;">
                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                <input type="hidden" name="action" value="decrease">
                <button type="submit" class="btn btn-sm btn-secondary btn-qty">−</button>
            </form>

            <span><?php echo $quantity; ?></span>

            <form method="post" action="update_cart.php" style="display:inline;">
                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                <input type="hidden" name="action" value="increase">
                <button type="submit" class="btn btn-sm btn-secondary btn-qty">+</button>
            </form>
        </div>
        <div class="col-2">
            <strong>Subtotal:</strong><br>
            GHS <?php echo number_format($subtotal, 2); ?>
        </div>
        <div class="col-2 text-end">
            <form method="post" action="remove_from_cart.php">
                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                <button class="btn btn-sm btn-danger" type="submit">Remove</button>
            </form>
        </div>
    </div>
    <?php endwhile; ?>

    <div class="row mt-4">
        <div class="col-md-6">
            <a href="index.php" class="btn btn-secondary">Continue Shopping</a>
        </div>
        <div class="col-md-6 text-end cart-total">
            Total: GHS <?php echo number_format($total, 2); ?>
            <a href="checkout.php" class="btn btn-checkout ms-3">Proceed to Checkout</a>
        </div>
    </div>
</div>
</body>
</html>
