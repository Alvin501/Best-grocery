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
    
    .best {
        position: absolute;
        top: -10px;
        left: 0;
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                    <span id="cart-count-mobile" class="cart-badge text-white">0</span>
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
        <a class="navbar-brand me-3" href="index.php">
            <img src="images/Logo.png" alt="Logo" style="height:40px; width:auto;">
        </a>
        <form action="#" class="flex-grow-1 mx-3" style="max-width: 800px;">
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
                    <span id="cart-count-desktop" class="cart-badge text-white">0</span>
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
                    <a class="nav-link" href="#">EXCLUSIVES<i class='bx bx-chevron-down'></i></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Food-cupboard.php">FOOD CUPBOARD<i class='bx bx-chevron-down'></i></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">BEST KITCHEN<i class='bx bx-chevron-down'></i></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bakery.php">BAKERY<i class='bx bx-chevron-down'></i></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="dairy&breakfast.php">DIARY & BREAKFAST<i class='bx bx-chevron-down'></i></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="health&beauty.php">HEALTH & BEAUTY<i class='bx bx-chevron-down'></i></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="beverages.php">BEVERAGES<i class='bx bx-chevron-down'></i></a>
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
                <a class="nav-link" href="#">EXCLUSIVES<i class='bx bx-chevron-down'></i></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="Food-cupboard.php">FOOD CUPBOARD<i class='bx bx-chevron-down'></i></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="bakery.php">BAKERY<i class='bx bx-chevron-down'></i></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="dairy&breakfast.php">DIARY & BREAKFAST<i class='bx bx-chevron-down'></i></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="health&beauty.php">HEALTH & BEAUTY<i class='bx bx-chevron-down'></i></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="beverages.php">BEVERAGES<i class='bx bx-chevron-down'></i></a>
            </li>
        </ul>
    </div>
</div>

    </header>