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
            z-index: 1020;
            background: #fff; 
        } 
        .best {
            border-radius: 10px;
            position: absolute;
            top: -10px;
            left: 0;
        }
        .product-image {
            width: 140px;
            height: 140px;
            object-fit: contain;
            margin-bottom: 18px;
            margin-top: 18px;
        }
        .product-card {
            width: 210px;
            padding: 18px 10px 14px 10px;
        }
        .product-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        padding: 16px;
        text-align: center;
        padding: 24px 18px 18px 18px;
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
    }
    .product-card:hover {
        box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }
    .product-card img {
        width: 100%;
        height: 180px;
        border-radius: 12px;
    }
    .product-card .best {
        position: absolute;
        top: 16px;
        left: 16px;
        background: #112577;
        color: #fff;
        padding: 4px 8px;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: bold;
    }
    .product-name {
        font-size: 1.125rem;
        font-weight: 500;
        margin-top: 12px;
        color: #333;
        height: 48px;
        overflow: hidden ;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }
    .price-row {
        display: flex;
        align-items: center;
        margin-top: 8px;
    }
    .price {
        font-size: 1.25rem;
        font-weight: bold;
        color: #112577;
    }
    .add_cart-btn {
        background: #112577;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 1rem;
        font-weight: bold;
        cursor: pointer;
        margin-top: 12px;
        transition: background-color 0.3s ease;
    }
    .product-card a {
        text-decoration: none;
        color: inherit;
        display: block;
    }
    </style>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title></title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='main.css'>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src='main.js'></script>
</head>
<body>
    <header>
        <?php include 'navbar.php'; ?>
    </header>
    <main class="container my-5">
        <div class="category my-4 text-success">
            <h5>SHOP BAKERY PRODUCTS</h5>
        </div>
        <div class="bakery-description">
            <p>Welcome to our bakery section! Here, you'll find a delightful selection of freshly baked goods, including artisanal breads, pastries, cakes, and more. Our products are made with the finest ingredients and crafted with care to ensure the highest quality and taste. Whether you're looking for a morning treat or a special dessert, our bakery has something for everyone. Enjoy browsing through our offerings and indulge in the delicious flavors of our baked goods!</p>
        </div>
        <?php include 'Best_database.php'; ?>
            <div class="container mt-4">
                <h3 class="text-center" style="color: #112f77;">BEST DEALS</h3>
                <div class="row g-4">
        <?php
        // Correct query assignment and execution
        $query = "SELECT * FROM products WHERE category = 'bakery'";
        $result = $conn->query($query); // Execute the query properly

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <a href="Product_Details.php?id=<?php echo $row['id']; ?>" style="text-decoration: none; color: inherit;">    
                <div class="product-card">
                    <span class="best">BEST</span>
                    <img class="product-image" src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                    <div class="product-name"><?php echo $row['name']; ?></div>
                    <div class="price-row">
                        <span class="price">GHS <?php echo $row['price']; ?></span>
                    </div>
                    <div class="add_cart-btn text-center">Add to cart</div>
                </div>
            </a>
        </div>
        <?php 
            }
        } else {
            echo "<p class='text-center'>No bakery products found.</p>";
        }
        ?>
                </div>
            </div>
    </div>
    </main>
    <?php include 'footer.php'; ?>
</body>
</html>