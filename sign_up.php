<?php
// Start script
include 'Best_database.php';

$alert = ''; // For SweetAlert output

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $fname = trim($_POST["fname"]);
    $lname = trim($_POST["lname"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $number = trim($_POST["number"]);

    // Password match check
    if ($password !== $confirm_password) {
        $alert = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Password Mismatch',
                text: 'Passwords do not match!'
            });
        </script>";
    } else {
        // Email already exists check
        $check_email = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check_email->bind_param("s", $email);
        $check_email->execute();
        $check_email->store_result();

        if ($check_email->num_rows > 0) {
            $alert = "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Email Exists',
                    text: 'This email is already registered.'
                });
            </script>";
        } else {
            // Hash the password
            $hashed_password = $password;

            // Insert user
            $stmt = $conn->prepare("INSERT INTO users (fname, lname, email, password, number) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $fname, $lname, $email, $hashed_password, $number);

            if ($stmt->execute()) {
                $alert = "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Registration Successful!',
                        text: 'Redirecting to login...',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'login.php';
                    });
                </script>";
            } else {
                $alert = "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Could not register user. Please try again.'
                    });
                </script>";
            }
            $stmt->close();
        }

        $check_email->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        header {
            background-color: #112f77;
            padding: 18px;
        }
        main {
            max-width: 400px;
            margin: 40px auto 0;
        }
        button {
            background-color: #112f77;
            border: 1px solid #112f77;
        }
    </style>
</head>
<body>
    <header>
        <div class="container-fluid">
            <a href="#"><i class='bx bx-cart'></i> Continue Shopping with Best</a>
        </div>
    </header>

    <main>
        <div class="container mt-1">
            <h4>Create Your Best Account</h4>
            <form method="post" action="">
                <div class="d-flex mb-3 mt-3">
                    <div class="fname">
                        <label for="fname" class="form-label">First Name*</label>
                        <input type="text" class="form-control" id="fname" name="fname" placeholder="Enter First Name" required>
                    </div>
                    <div class="lname ms-3">
                        <label for="lname" class="form-label">Last Name*</label>
                        <input type="text" class="form-control" id="lname" name="lname" placeholder="Enter Last Name" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address*</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email" required>
                </div>
                <div class="mb-3">
                    <label for="number" class="form-label">Phone Number*</label>
                    <input type="tel" class="form-control" id="number" name="number" placeholder="Enter Phone Number" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password*</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password" required>
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm Password*</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="terms" required>
                    <label class="form-check-label" for="terms">
                        I agree to the <a href="#">Terms and Conditions</a> and <a href="#">Privacy Policy</a>
                    </label>
                </div>
                <button type="submit" class="btn w-100 btn-primary">Create Account</button>
            </form>
        </div>
    </main>

    <!-- Display SweetAlert if needed -->
    <?= $alert ?>
</body>
</html>
