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
        <section class="contact-us py-4 px-3 container">
            <h2 class="text-center" style="color: #112f77;">Contact Us</h2>
            <p class="text-center">We’d love to hear from you! Whether you have a question, feedback, or just want to say hello — feel free to reach out.</p>
            <div class="row mt-4"><!-- Contact Info -->
                <div class="col-md-5">
                    <h5 style="color: #112f77;">Get In Touch</h5>
                    <p><strong>Phone:</strong> +233 54 922 3501</p>
                    <p><strong>Email:</strong> alvinyeboah581@gmail.com</p>
                    <p><strong>Address:</strong> Accra, Ghana</p>
                    <h6>Follow Us</h6>
                    <a href="#">Facebook</a> |
                    <a href="#">Instagram</a> |
                    <a href="#">Twitter</a>
                </div>
                <!-- Contact Form -->
                <div class="col-md-7">
                    <form>
                        <div class="mb-3">
                            <label for="name" class="form-label">Your Name</label>
                            <input type="text" class="form-control" id="name" placeholder="Enter your name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Your Email</label>
                            <input type="email" class="form-control" id="email" placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Your Message</label>
                            <textarea class="form-control" id="message" rows="5" placeholder="Write your message here..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
  
        </section>

    </main>
    <?php include 'footer.php'; ?>
</body>
</html>