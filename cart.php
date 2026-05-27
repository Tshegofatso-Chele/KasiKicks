<?php

session_start();

include 'includes/db.php';

// CREATE CART SESSION
if(!isset($_SESSION['cart'])) {

    $_SESSION['cart'] = [];

}

// ADD PRODUCT
if(isset($_GET['id'])) {

    $product_id = mysqli_real_escape_string($conn,
                  $_GET['id']);

    // ADD ONLY IF NOT ALREADY IN CART
    if(!in_array($product_id, $_SESSION['cart'])) {

        $_SESSION['cart'][] = $product_id;

    }

}

// REMOVE PRODUCT
if(isset($_GET['remove'])) {

   $remove_id = mysqli_real_escape_string($conn,
                $_GET['remove']);

    if(($key = array_search($remove_id, $_SESSION['cart'])) !== false) {

        unset($_SESSION['cart'][$key]);

    }

}

// RESET ARRAY INDEXES
$_SESSION['cart'] = array_values($_SESSION['cart']);

$total = 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <title>Cart - KasiKicks</title>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="css/style.css">

</head>

<body class="bg-light">

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand fw-bold" href="index.php">
            KasiKicks
        </a>

        <!-- MOBILE BUTTON -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- NAV LINKS -->
        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="catalog.php">
                        Catalog
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="cart.php">
                        Cart
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="login.php">
                        Login
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- CART -->

<section class="container my-5">

    <h1 class="fw-bold mb-4">
        Your Cart
    </h1>

    <div class="row">

        <!-- PRODUCTS -->

        <div class="col-lg-8">

            <?php

            if(empty($_SESSION['cart'])) {

                echo "
                <div class='alert alert-warning'>
                    Your cart is empty.
                </div>
                ";

            }

            foreach($_SESSION['cart'] as $cart_id) {

                $sql = "SELECT * FROM products WHERE id = '$cart_id'";

                $result = mysqli_query($conn, $sql);

                $product = mysqli_fetch_assoc($result);

                if($product) {

                    $total += $product['product_price'];

            ?>

            <div class="card shadow mb-4">

                <div class="row g-0">

                    <!-- IMAGE -->

                    <div class="col-md-4">

                        <img src="<?php echo $product['product_image']; ?>"
                             class="img-fluid rounded-start cart-image">

                    </div>

                    <!-- DETAILS -->

                    <div class="col-md-8">

                        <div class="card-body">

                            <h5 class="fw-bold">

                                <?php echo $product['product_name']; ?>

                            </h5>

                            <p>

                                <?php echo $product['product_description']; ?>

                            </p>

                            <h6 class="fw-bold text-primary">

                                R<?php echo $product['product_price']; ?>

                            </h6>
                        <!-- QUANTITY -->

                        <div class="mt-3">

                            <label class="form-label fw-bold">

                                Quantity

                            </label>

                            <input type="number"
                                   class="form-control w-25"
                                   value="1"
                                   min="1">

                        </div>

                            <!-- REMOVE BUTTON -->

                            <a href="cart.php?remove=<?php echo $product['id']; ?>"
                               class="btn btn-danger mt-3">

                                Remove

                            </a>

                        </div>

                    </div>

                </div>

            </div>

            <?php

                }

            }

            ?>

        </div>

        <!-- SUMMARY -->

        <div class="col-lg-4">

            <div class="card shadow p-4">

                <h4 class="fw-bold mb-4">
                    Order Summary
                </h4>

                <div class="d-flex justify-content-between mb-3">

                    <span>Total</span>

                    <span class="fw-bold">

                        R<?php echo $total; ?>

                    </span>

                </div>

                <a href="checkout.php"
                   class="btn btn-success w-100">

                    Proceed To Checkout

                </a>

            </div>

        </div>

    </div>

</section>
<!-- BOOTSTRAP JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>