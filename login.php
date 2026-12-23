<?php

session_start();

include 'includes/db.php';

if(isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn,
             $_POST['email']);

    $password = mysqli_real_escape_string($conn,
                $_POST['password']);

    // CHECK USER
    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn, $sql);

    // IF USER EXISTS
    if(mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        // VERIFY PASSWORD
        if(password_verify($password, $user['password'])) {

            // CREATE SESSIONS
            $_SESSION['user_id'] = $user['id'];

            $_SESSION['user_name'] = $user['full_name'];

            $_SESSION['role'] = $user['role'];

            // REDIRECT BASED ON ROLE
            if($user['role'] == 'super_admin') {

                header("Location: admin/dashboard.php");

            }

            elseif($user['role'] == 'admin') {

                header("Location: admin/dashboard.php");

            }

            else {

                header("Location: index.php");

            }

        }

        else {

            echo "
            <script>
                alert('Incorrect Password!');
            </script>
            ";

        }

    }

    else {

        echo "
        <script>
            alert('User not found!');
        </script>
        ";

    }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <title>Login - KasiKicks</title>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="css/style.css">

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand fw-bold"
           href="index.php">

            KasiKicks

        </a>

    </div>

</nav>

<!-- LOGIN SECTION -->

<section class="login-section d-flex align-items-center">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-md-5">

                <div class="card shadow p-4">

                    <h2 class="text-center mb-4 fw-bold">
                        Login
                    </h2>

                    <!-- LOGIN FORM -->

                    <form method="POST">

                        <!-- EMAIL -->

                        <div class="mb-3">

                            <label class="form-label">
                                Email Address
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   placeholder="Enter your email"
                                   required>

                        </div>

                        <!-- PASSWORD -->

                        <div class="mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Enter your password"
                                   required>

                        </div>

                        <!-- LOGIN BUTTON -->

                        <button type="submit"
                                name="login"
                                class="btn btn-primary w-100">

                            Login

                        </button>

                    </form>

                    <p class="text-center mt-3">

                        Don't have an account?

                        <a href="register.php">
                            Register Here
                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>"