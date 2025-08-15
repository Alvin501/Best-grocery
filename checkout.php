<?php
session_start();
include 'Best_database.php';

// Calculate total
$total = 0;
$cart_items = $_SESSION['cart'] ?? [];

if (count($cart_items) === 0) {
    echo "Your cart is empty.";
    exit();
}

$product_ids = implode(',', array_map('intval', array_keys($cart_items)));
$result = $conn->query("SELECT * FROM products WHERE id IN ($product_ids)");
$products = [];
while ($row = $result->fetch_assoc()) {
    $row['quantity'] = $cart_items[$row['id']];
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $products[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <script src="https://js.paystack.co/v1/inline.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Checkout</h2>
    <ul class="list-group mb-3">
        <?php foreach ($products as $item): ?>
            <li class="list-group-item d-flex justify-content-between">
                <span><?php echo $item['name']; ?> x<?php echo $item['quantity']; ?></span>
                <strong>GHS <?php echo $item['subtotal']; ?></strong>
            </li>
        <?php endforeach; ?>
    </ul>
    <h4>Total: GHS <?php echo $total; ?></h4>

    <form id="paymentForm">
        <input type="hidden" id="total" value="<?php echo $total * 100; ?>"> <!-- in pesewas -->
        <div class="mb-3">
            <label>Email</label>
            <input type="email" id="email-address" required class="form-control" />
        </div>
        <button type="submit" class="btn btn-success">Pay Now</button>
    </form>

    <script>
        const paymentForm = document.getElementById('paymentForm');
        paymentForm.addEventListener("submit", payWithPaystack, false);

        function payWithPaystack(e) {
            e.preventDefault();

            let handler = PaystackPop.setup({
                key: 'pk_test_383d579ff92aaa7129386fed5343dfc076c309d9', // Replace with your Paystack public key
                email: document.getElementById("email-address").value,
                amount: document.getElementById("total").value,
                currency: "GHS",
                callback: function(response) {
                    fetch('process_order.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            reference: response.reference,
                            email: document.getElementById("email-address").value
                        })
                    })
                    .then(res => res.text())
                    .then(data => {
                        alert("Payment successful!");
                        window.location.href = 'success.php';
                    });
                },
                onClose: function() {
                    alert("Payment window closed");
                }
            });
            handler.openIframe();
        }
    </script>
</body>
</html>
