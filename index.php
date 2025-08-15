<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <style>
    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f6f6f6;
    }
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
        margin-right: -30px;
    }
    .acc a {

        font-weight: bold;
        text-decoration: none;
    }
    .collapse ul li a{
        color: #112f77 !important;
        font-size: 12px;
    }
    .card-text {
        font-size: 18px;
        color: #112f77;
        font-family: "Roboto", sans-serif;
        font-optical-sizing: auto;
        font-weight: bold;
        font-style: normal;
        font-variation-settings:"wdth" 100;
    }
    .best {
        position: absolute;
        top: -10px;
        left: 0;
    }
    .card {
        box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px;
        overflow: hidden;
    }
    .add_cart {
        position: relative;
        top: 8px;
    }
    .product_name {
    width: 100%;
    height: 10px;
    }
    .product_name p {
        color: #000;
    }
    .pricing {
        position: relative;
        top: 18px;
    }
    .cart-badge {
        position: absolute;
        top: -10px;
        right: -10px;
        background-color: #be0e0ef7;
        color: white;
        border-radius: 50%;
        padding: 2px 6px;
        font-size: 12px;
        font-weight: bold;
        display: inline-block;
        min-width: 20px;
        text-align: center;
    }
    .carousel-container {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0;
      width: 100%;
      overflow-x: auto;
      margin-bottom: 32px;
      position: relative;
    }
    .carousel-arrow {
      background: #fff;
      border-radius: 50%;
      width: 44px;
      height: 44px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2rem;
      color: #e41d1a;
      box-shadow: 0 2px 8px rgba(0,0,0,0.07);
      cursor: pointer;
      border: none;
      outline: none;
      z-index: 2;
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
    }
    .carousel-arrow[aria-label="Scroll left"] {
      left: 0;
    }
    .carousel-arrow[aria-label="Scroll right"] {
      right: 0;
    }
    .carousel {
      display: flex;
      gap: 16px;
      overflow-x: auto;
      padding: 8px 32px; /* space for arrows */
      scroll-behavior: smooth;
      width: 100%;
      box-sizing: border-box;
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
     .socials a {
        background-color: #c9c8bb;
        border-radius: 50%;
        color:rgba(72, 70, 67, 0.618);
        font-size: 18px;
        margin-left: 10px;
        padding: 4px;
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
    
    /* Custom Offcanvas Styling */
.offcanvas {
  background-color: #f8f9fa; /* Light gray background */
  width: 250px;
}

.offcanvas-header {
  border-bottom: 1px solid #dee2e6; /* Separator line */
  padding: 1rem;
}

.offcanvas-title {
  font-weight: 600;
  color: #343a40; /* Darker title color */
}

.offcanvas-body {
  padding: 1rem 0;
}

.offcanvas .navbar-nav {
  padding-left: 0;
  list-style: none;
}

.offcanvas .nav-item {
  padding: 0 1rem; /* Add horizontal padding for a spacious feel */
}

.offcanvas .nav-link {
  color: #495057; /* Dark gray link color */
  font-weight: 500;
  padding: 0.75rem 0;
  transition: all 0.3s ease;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.offcanvas .nav-link:hover,
.offcanvas .nav-link:focus {
  color: #112f77; /* Accent color on hover */
  background-color: #e9ecef; /* Light highlight on hover */
  padding-left: 0.5rem; /* Subtle slide-in effect */
}

/* Style for the chevron icons */
.offcanvas .nav-link .bx-chevron-down {
  font-size: 1.25rem;
}
header {
    position: sticky;
        top: 0;
        z-index: 1050;
        background-color: white;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
}
    </style>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Page Title</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alumni+Sans+SC:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel='stylesheet' type='text/css' media='screen' href='main.css'>
    <script src='main.js'></script>
</head>
<body>
    <header>
        <!--First Navbar(mobile-responsive)-->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid d-lg-none">
        <div class="d-flex justify-content-between align-items-center w-100">
            <button class="navbar-toggler btn p-0 border-0 background-transparent" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSecondNavbar" aria-controls="offcanvasSecondNavbar">
                <span class="navbar-toggler"><i class='bx bx-menu'></i></span>
            </button>
            <a class="navbar-brand mx-auto" href="index.php">
                <img src="images/Logo.png" alt="Logo" style="height:40px; width:auto;">
            </a>
            <div class="narbar-cart position-relative mx-3">
                <a href="cart.php" class="text-dark">
                    <i class='bx bx-cart' style="font-size:2rem;"></i>
                    <span id="cart-count-mobile" class="cart-badge text-white">
                    <?php
                    echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
                    ?>
                    </span>
                </a>
            </div>
        </div>
        <div class="mt-3">
            <form action="#">
                <div class="navbar-search d-flex align-items-center w-100">
                    <input type="search" class="form-control shadow-none" placeholder="Search products...">
                    <button type="submit" class="btn btn-primary">
                        <i class='bx bx-search'></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="container d-none d-lg-flex align-items-center justify-content-between">
        <a class="navbar-brand me-3" href="#">
            <img src="images/Logo.png" alt="Logo" style="height:40px; width:auto;">
        </a>
        <form class="flex-grow-1 mx-3" style="max-width: 800px;">
            <div class="input-group">
                <input type="search" class="form-control" placeholder="Search products...">
                <button type="submit" class="btn btn-primary">
                    <i class='bx bx-search'></i>
                </button>
            </div>
        </form>
        <div class="acc d-flex align-items-center ms-3">
            <?php if (isset($_SESSION['user'])): ?>
                <span class="me-3">Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?>!</span>
                <a href="logout.php" class="text-danger">Logout</a>
            <?php else: ?>
                <a href="Login.php" class="text-dark">
                    <i class="bx bx-user" style="font-size:1.5rem;color: #112f77;"></i>
                    <span class="navbar-account">Log in/Sign up</span>
                </a>
            <?php endif; ?>
            <div class="narbar-cart position-relative mx-3">
                <a href="cart.php" class="text-dark">
                    <i class='bx bx-cart' style="font-size:2rem;"></i>
                    <span id="cart-count-desktop" class="cart-badge text-white">
                    <?php
                    echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
                    ?>
                    </span>
                </a>
            </div>
        </div>
    </div>
</nav>

<!--Second Navbar for Desktop-->
<nav class="navbar navbar-expand-lg navbar-second py-0 d-none d-lg-block">
    <div class="container">
        <div class="collapse navbar-collapse" id="secondNavbarDesktop">
            <ul class="navbar-nav me-auto align-items-center gap-2 mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#">EXCLUSIVES</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Food-cupboard.php">FOOD CUPBOARD</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">BEST KITCHEN</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bakery.php">BAKERY</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="dairy&breakfast.php">DIARY & BREAKFAST</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="health&beauty.php">HEALTH & BEAUTY</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="beverages.php">BEVERAGES</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!--Offcanvas Menu for Mobile-->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="offcanvasSecondNavbar" aria-labelledby="offcanvasSecondNavbarLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasSecondNavbarLabel">Menu</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
            <?php if (!isset($_SESSION['user'])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="login.php">Login/signup</a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <span class="nav-link">Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?></span>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php">Logout</a>
                </li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link" href="#">EXCLUSIVES<i class='bx bx-chevron-right'></i></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="Food-cupboard.php">FOOD CUPBOARD<i class='bx bx-chevron-right'></i></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">BEST KITCHEN<i class='bx bx-chevron-right'></i></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="bakery.php">BAKERY<i class='bx bx-chevron-right'></i></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="dairy&breakfast.php">DIARY & BREAKFAST<i class='bx bx-chevron-right'></i></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="health&beauty.php">HEALTH & BEAUTY<i class='bx bx-chevron-right'></i></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="beverages.php">BEVERAGES<i class='bx bx-chevron-right'></i></a>
            </li>
        </ul>
    </div>
</div>

    </header>
    <!--carousel-->
    <section>
        <div class="container my-4">
            <div id="caro" class="carousel slide" data-bs-ride="carousel">
                <!--indicators-->
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#caro" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#caro" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#caro" data-bs-slide-to="2"></button>
                </div>
                <!--the slideshow-->
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="images/Sutas_Slayder_1438x495.webp" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="images/Best background image.webp" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="images/Best_Farm_Slayder_1438x495.webp" class="d-block w-100" alt="...">
                    </div>
                </div>
                <!--controls-->
                <button class="carousel-control-prev" type="button" data-bs-target="#caro" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#caro" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    </section>
    <section>
        <div class="container my-5">
            <h3 class="text-center" style="color: #112f77;">SHOP BY CATEGORY </h3>
            <div class="row justify-content-center">
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">
                    <a href="bakery.php" class="text-decoration-none d-block">
                        <img src="images/bakery.webp" alt="bakery" width="180" height="120" class="img-fluid mx-auto d-block">
                        <h5 class="text-center mt-2" style="color: #000;">BAKERY</h5>
                    </a>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">
                    <a href="beverages.php" class="text-decoration-none d-block">
                        <img src="images/BEVERAGES1.avif" alt="beverages" width="180" height="120" class="img-fluid mx-auto d-block">
                        <h5 class="text-center mt-2" style="color: #000;">BEVERAGES</h5>
                    </a>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">
                    <a href="dairy&breakfast.php" class="text-decoration-none d-block">
                        <img src="images/DAIRY 1.webp" alt="diary" width="180" height="120" class="img-fluid mx-auto d-block">
                        <h5 class="text-center mt-2" style="color: #000;">DIARY & BREAKFAST</h5>
                    </a>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">
                    <a href="health&beauty.php" class="text-decoration-none d-block">
                        <img src="images/Health and beauty.avif" alt="health and beauty" width="180" height="120" class="img-fluid mx-auto d-block">
                        <h5 class="text-center mt-2" style="color: #000;">HEALTH & BEAUTY</h5>
                    </a>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">
                    <a href="Food-cupboard.php" class="text-decoration-none d-block">
                        <img src="images/Food Cupboard.avif" alt="food cupboard" width="180" height="120" class="img-fluid mx-auto d-block">
                        <h5 class="text-center mt-2" style="color: #000;">FOOD CUPBOARD</h5>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <section>
        <?php include 'Best_database.php'; ?>
        <div class="container mt-4">
            <h3 class="text-center" style="color: #112f77;">BEST DEALS</h3>
            <div class="row g-4">
        <?php
        $query = "SELECT * FROM products WHERE category NOT IN ('bakery','beverages','dairy & breakfast','Health & Beauty','food cupboard')"; // ✅ Fetch all products
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <a href="Product_Details.php?id=<?php echo $row['id']; ?>" class="d-block" style="text-decoration: none; color: inherit;">    
                <div class="product-card">
                    <span class="best">BEST</span>
                    <img class="product-image" src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                    <div class="product-name"><?php echo $row['name']; ?></div>
                    <div class="price-row">
                        <span class="price">GHS <?php echo $row['price']; ?></span>
                    </div>
            </a>
                <div class="add_cart-btn text-center btn btn-outline-dark mt-2"
                    onclick="addToCart(<?php echo $row['id']; ?>,1)">Add to cart</div>
                </div>
        
        </div>
        <?php 
            }
        } else {
            echo "<p class='text-center'>No products found.</p>";
        }
        ?>
    </div>
</div>

    </div>
</div>

    </section>
    <!-- Responsive Footer -->
    <?php include 'footer.php'; ?>

</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function addToCart(productId) {
    $.ajax({
        url: 'add_to_cart.php',
        method: 'POST',
        data: { product_id: productId },
        success: function(response) {
            console.log("Server Response:", response); // debug
            let res = JSON.parse(response);
            if (res.status === 'success') {
                $('#cart-count-mobile, #cart-count-desktop').text(res.cart_count);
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