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
    </style>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Checkout</title>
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
    <main>
        <section class="about-us py-4 px-3 container">
  <h2 class="text-center" style="color: #112f77;">About Us</h2>
  <p>
    Welcome to <strong>BEST</strong> – your one-stop shop for fresh groceries, household essentials, and quality everyday products at unbeatable prices. We are committed to delivering convenience, quality, and affordability to your doorstep.
  </p>

  <h4>Our Story</h4>
  <p>
    Founded in 2025 our mission has always been simple – to make shopping easier, faster, and more reliable for our community. What started as a small local store has now grown into an online platform trusted by hundreds of happy customers.
  </p>

  <h4>What We Offer</h4>
  <ul>
    <li>Fresh fruits and vegetables</li>
    <li>Quality packaged foods and beverages</li>
    <li>Household items and cleaning supplies</li>
    <li>Personal care and health essentials</li>
    <li>Fast and reliable delivery</li>
  </ul>

  <h4>Why Choose Us?</h4>
  <ul>
    <li><strong>Affordable Prices:</strong> We bring you great value every day.</li>
    <li><strong>Convenience:</strong> Shop from the comfort of your home.</li>
    <li><strong>Customer Support:</strong> We're always here to help.</li>
    <li><strong>Freshness Guaranteed:</strong> We prioritize quality in everything we sell.</li>
  </ul>

  <h4>Our Vision</h4>
  <p>
    To become a trusted household name in grocery shopping across Ghana and other countries in Africa, known for excellence, convenience, and customer satisfaction.
  </p>

  <p>
    Thank you for choosing <strong>BEST</strong>. We look forward to serving you!
  </p>
</section>
    </main>
    <?php include 'footer.php'; ?>
</body>
</html>