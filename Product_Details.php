<!DOCTYPE html>
<html>
<head>
    <style>
        .navbar-brand {
            color: #112f77 !important;
            font-size: 32px;
            font-weight: bold;   
        }
        .navbar-toggler {
            border-color: #112f77;
        }
        form input[type="search"] {
            border: 1px solid #112f77;
            border-radius: 10px;
            width: 300px;
            margin-right: -20px;
        }
        form input[type="search0"] {
            width: 100px;
            border-radius: 12px;
            margin-right: -20px;
        }
        .acc a {
            font-weight: bold;
            text-decoration: none;
        }
        .collapse ul li a{
            color: #112f77 !important;
            font-size: 12px;
        }
        header{
            position: sticky;
            top: 0;
            z-index: 1020; /* Make sure it stays above other content */
            background: #fff; /* Optional: ensures background covers content behind */
        } 
        .product_image img {
            width: 85%;
            height: auto;
            border-radius: 10px;
        }
        .socials a {
            background-color: #c9c8bb;
            border-radius: 50%;
            color:rgba(72, 70, 67, 0.618);
            font-size: 18px;
            margin-left: 10px;
            padding: 4px;
        }
        .cart-badge {
            position: absolute;
            top: -10px;
            right: -10px;
            background-color: #be0e0ef7;
            color: white !important;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            min-width: 22px;
            text-align: center;
        }
    </style>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Page Title</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='main.css'>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src='main.js'></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <header>
        <?php include 'navbar.php'; ?>
    </header>
        <?php
        include 'Best_database.php'; // database connection

        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $result = $conn->query("SELECT * FROM products WHERE id = $id");

            if ($result->num_rows > 0) {
                $product = $result->fetch_assoc();
            } else {
                echo "Product not found.";
                exit;
            }
        } else {
            echo "No product selected.";
            exit;
        }
        ?>
    <main>
    <div class="container my-5">
        <div class="row g-4 align-items-start">
            <!-- Product Image -->
            <div class="col-lg-6 col-md-5 text-center">
                <img src="images/<?php echo $product['image']; ?>" class="img-fluid" alt="<?php echo $product['name']; ?>">
            </div>

            <!-- Product Details -->
            <div class="col-lg-6 col-md-7">
                <h4 class="text-success fw-bold">
                    <?php echo $product['name']; ?>
                </h4>

                <div class="mb-2">
                    <span class="text-warning">★★★★☆</span>
                    <span class="ms-2 text-muted">2 Reviews</span>
                </div>

                <h5 class="fw-bold mb-3">GHS <?php echo $product['price']; ?></h5>

                <!-- Quantity Control -->
                <div class="quantity-add d-flex gap-2">
                    <div class="d-flex align-items-center mb-3">
                        <label class="me-3 fw-semibold">Quantity</label>
                        <div class="input-group" style="width: 140px;">
                            <button class="btn btn-outline-secondary btn-decrease" type="button">-</button>
                            <input type="text" class="form-control text-center quantity-input" value="1" min="1">
                            <button class="btn btn-outline-secondary btn-increase" type="button">+</button>
                        </div>
                    </div>
                    <!-- Add to Cart Button -->
                    <div class="mb-4" style="margin-left: 8px;">
                        <button 
                            class="btn btn-success px-4 py-2 fw-bold" 
                            onclick="addToCart(<?php echo $product['id']; ?>, document.querySelector('.quantity-input').value)">
                            ADD TO CART
                        </button>
                    </div>
                </div>

                <!-- Share Icons -->
                <div class="mb-4">
                    <label class="fw-semibold me-2">Share this:</label>
                    <a href="#" class="me-2 text-primary"><i class='bx bx-envelope'></i></a>
                    <a href="#" class="me-2 text-info"><i class='bx bxl-whatsapp'></i></a>
                    <a href="#" class="me-2 text-danger"><i class='bx bxl-pinterest'></i></a>
                    <a href="#" class="me-2 text-success"><i class='bx bxl-instagram'></i></a>
                    <a href="#" class="me-2 text-secondary"><i class='bx bxl-twitter'></i></a>
                </div>

                <!-- Description -->
                <p>
                    <?php echo $product['description']; ?>
                </p>
            </div>
        </div>
    </div>
</main>

    <?php include 'footer.php'; ?>
</body>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const decreaseBtn = document.querySelector(".btn-decrease");
    const increaseBtn = document.querySelector(".btn-increase");
    const qtyInput = document.querySelector(".quantity-input");

    decreaseBtn.addEventListener("click", function () {
        let value = parseInt(qtyInput.value);
        if (value > 1) {
            qtyInput.value = value - 1;
        }
    });

    increaseBtn.addEventListener("click", function () {
        let value = parseInt(qtyInput.value);
        qtyInput.value = value + 1;
    });
});
 
 function addToCart(productId, quantity = 1) {
    $.ajax({
        url: 'add_to_cart.php',
        method: 'POST',
        data: { 
            product_id: productId,
            quantity: quantity
        },
        success: function(response) {
            console.log("Server Response:", response); // debug
            let res = JSON.parse(response);
            if (res.status === 'success') {
                $('#cart-count-mobile, #cart-count-desktop').text(res.cart_count); // update badge instantly
            } else {
                alert("Something went wrong!");
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", error);
        }
    });
}
</script>
</html>