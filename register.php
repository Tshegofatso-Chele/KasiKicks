<?php

include 'includes/db.php';

if(isset($_POST['register'])) {

   $full_name = mysqli_real_escape_string($conn,
                $_POST['full_name']);

   $email = mysqli_real_escape_string($conn,
            $_POST['email']);

   $password = mysqli_real_escape_string($conn,
               $_POST['password']);

    $confirm_password = $_POST['confirm_password'];

    // CHECK IF EMAIL EXISTS
    $check_email = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn, $check_email);

    // CHECK PASSWORD MATCH
    if($password != $confirm_password) {

        echo "
        <script>
            alert('Passwords do not match!');
        </script>
        ";

    }

    // CHECK IF EMAIL EXISTS
    elseif(mysqli_num_rows($result) > 0) {

        echo "
        <script>
            alert('Email already exists!');
        </script>
        ";

    }

    // REGISTER USER
    else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(full_name, email, password)

                VALUES('$full_name', '$email', '$hashed_password')";

        if(mysqli_query($conn, $sql)) {

            echo "
            <script>

                alert('Registration Successful!');

                window.location='login.php';

            </script>
            ";

        }

    }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <!-- PAGE TITLE -->
    <title>Register - KasiKicks</title>

    <!-- CHARACTER SET -->
    <meta charset="UTF-8">

    <!-- MOBILE RESPONSIVENESS -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- BOOTSTRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CUSTOM CSS -->
    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- ========================= -->
<!-- NAVBAR -->
<!-- ========================= -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand fw-bold" href="index.php">
            KasiKicks
        </a>

    </div>

</nav>

<!-- ========================= -->
<!-- REGISTER SECTION -->
<!-- ========================= -->

<section class="login-section d-flex align-items-center">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <!-- REGISTER CARD -->
                <div class="card shadow p-4">

                    <h2 class="text-center mb-4 fw-bold">
                        Create Account
                    </h2>

                    <!-- REGISTER FORM -->
                    <form action="" method="POST">

                        <!-- FULL NAME -->
                        <div class="mb-3">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input type="text"
                                   name="full_name"
                                   class="form-control"
                                   placeholder="Enter your full name"
                                   required>

                        </div>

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
                                   placeholder="Create a password"
                                   required>

                        </div>

                        <!-- CONFIRM PASSWORD -->
                        <div class="mb-4">

                            <label class="form-label">
                                Confirm Password
                            </label>

                            <input type="password"
                                   name="confirm_password"
                                   class="form-control"
                                   placeholder="Confirm your password"
                                   required>
                        </div>

                        <!-- REGISTER BUTTON -->
                        <button type="submit"
                                name="register"
                                class="btn btn-primary w-100">

                            Register

                        </button>

                    </form>

                    <!-- LOGIN LINK -->
                    <p class="text-center mt-3">

                        Already have an account?

                        <a href="login.php">
                            Login Here
                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>