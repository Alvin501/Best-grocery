<?php
session_start();
include 'Best_database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Login</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
    <?php
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if ($password == $user['password']) {
            $_SESSION['user'] = $user['email'];
            echo "
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Login Successful!',
                        text: 'Redirecting to dashboard...',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'index.php';
                    });
                </script>
            ";
        } else {
            echo "
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Failed',
                        text: 'Incorrect password!'
                    }).then(() => {
                        window.location.href = '../login.php';
                    });
                </script>
            ";
        }
    } else {
        echo "
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Login Failed',
                    text: 'Email not found!'
                }).then(() => {
                    window.location.href = '../login.php';
                });
            </script>
        ";
    }
    ?>
    </body>
    </html>
    <?php
}
?>
