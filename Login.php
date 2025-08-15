<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            margin-left: 115px;
            margin-right: 115px;
            margin-top: 10px;
            font-family: "Roboto", sans-serif;
            font-optical-sizing: auto;
            font-weight: weight;
            font-style: normal;
            color: black;
            font-size: 20px;
        }
        .header {
            background-color: #112f77;
            padding: 18px;
            position: relative;
            bottom: 10px;
        }
        .form_wrapper label {
            font-size: 13px;
            font-weight: bold;
            position: relative;
        }
        .form_wrapper input[type=text],
        .form_wrapper input[type=password],
        .form_wrapper input[type=submit] {
            width: 100%;
            padding: 16px 12px;
            margin-bottom: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        main{
            max-width: 400px;
            margin: 40px auto 0 auto;
            position: static;
        }
        h2 span {
            color: #112f77;
        }
        .forgot a {
            text-decoration: none;
            font-size: 13px;
        }
        .forgot {
            position: relative;
            top: -35px;
            left: 8px;
        }
        .form_wrapper input[type=submit] {
            width: 100%;
            background-color: #112f77;
            color: #fff;
            padding: 12px 18px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .signup a {
            text-decoration: none; 
            font-size: 15px;
        }
        @media (max-width: 600px) {
            body {
                margin-left: 10px;
                margin-right: 10px;
                font-size: 16px;
            }
        }
        .form_wrapper strong {
            display: relative;
            left: 100px;
        }
        form p {
            text-align: center;
        }
        .google a {
            display: flex;
            align-items: center;
            justify-content: center; /* Center icon and text horizontally */
            border: 2px solid #000;
            border-radius: 8px;
            width: 100%;
            padding: 8px 12px;
            margin-bottom: 8px;
            font-size: 16px;
            text-align: center;
            gap: 8px; /* space between icon and text */
        }
        .google {
            margin-top: 16px;
        }
        .google a i {
            font-size: 20px;
            margin-right: 8px;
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>
    <div class="header">
        <a href="#"><i class='bx bx-cart'></i>Continue Shopping with Best</a>
    </div>
    <main>
        <div class="form_wrapper">
            <h2><span>Best</span> Account</h2>
            <form action="login_process.php" method="POST">
                <label for="email">Email or Phone number</label><br>
                <input type="text" id="email" name="email" placeholder="Enter Email or Phone number"><br><br>
                
                <label for="password">Password</label><br>
                <input type="password" id="password" name="password" placeholder="Your password....."><br><br>
                <div class="forgot">
                    <a href="#">Forgot password?</a>
                </div>
                
                <input type="submit" value="Login">
                <div class="signup">
                    <a href="sign_up.php">Don't have an account? Register here!</a>
                </div>
                
            </form>
                <p>OR</p>
                <!-- Social Media login-->
                 <div class="google">
                    <a href="#" class="btn btn-light">
                        <i class ='bx bxl-google'></i> Sign in with Google
                    </a>
                 </div>
                 
                 <div class="google">
                    <a href="#" class="btn btn-light">
                        <i class='bx bxl-apple' ></i> Sign in with Apple
                    </a>
                 </div>
                 
                 <div class="google">
                    <a href="#" class="btn btn-light">
                        <i class='bx bxl-facebook' ></i> Sign in with Facebook
                    </a>
                 </div>
                
            </form>
            
        </div>   
    </main>
</body>
</html>