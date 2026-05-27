<?php

include 'includes/db.php';

// FETCH PRODUCTS
$sql = "SELECT * FROM products";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <!-- PAGE TITLE -->
    <title>Catalog - KasiKicks</title>

    <!-- CHARACTER SET -->
    <meta charset="UTF-8">

    <!-- MOBILE RESPONSIVENESS -->
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <!-- BOOTSTRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- CUSTOM CSS -->
    <link rel="stylesheet"
          href="css/style.css">

</head>

<body>

<!-- ========================= -->
<!-- NAVBAR -->
<!-- ========================= -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand fw-bold"
           href="index.php">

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
        <div class="collapse navbar-collapse"
             id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">

                    <a class="nav-link"
                       href="index.php">

                        Home

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link active"
                       href="catalog.php">

                        Catalog

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="cart.php">

                        Cart

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="login.php">

                        Login

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- ========================= -->
<!-- PAGE HEADER -->
<!-- ========================= -->

<section class="catalog-header text-center text-white">

    <div class="container">

        <h1 class="fw-bold">
            Sneaker Catalog
        </h1>

        <p>
            Browse the latest sneaker heat 🔥
        </p>

    </div>

</section>

<!-- ========================= -->
<!-- PRODUCT SECTION -->
<!-- ========================= -->

<section class="container my-5">

    <div class="row">

        <?php

        // LOOP THROUGH PRODUCTS
        while($product = mysqli_fetch_assoc($result)) {

        ?>

        <div class="col-lg-3 col-md-6 mb-4">

            <div class="card shadow h-100">

                <!-- PRODUCT IMAGE -->
                <img src="<?php echo $product['product_image']; ?>"
                     class="card-img-top"
                     alt="Sneaker">

                <div class="card-body d-flex flex-column">

                    <!-- PRODUCT NAME -->
                    <h5 class="card-title">

                        <?php echo $product['product_name']; ?>

                    </h5>

                    <!-- DESCRIPTION -->
                    <p class="card-text">

                        <?php echo $product['product_description']; ?>

                    </p>

                    <!-- PRICE -->
                    <h6 class="fw-bold mb-3">

                        R<?php echo $product['product_price']; ?>

                    </h6>

                    <!-- STOCK -->
                    <p>

                        Stock:
                        <?php echo $product['stock_quantity']; ?>

                    </p>

                    <!-- BUTTON -->
                    <a href="cart.php?id=<?php echo $product['id']; ?>"
                       class="btn btn-primary mt-auto">

                        Add to Cart

                    </a>

                </div>

            </div>

        </div>

        <?php

        }

        ?>

    </div>

</section>

<!-- ========================= -->
<!-- FOOTER -->
<!-- ========================= -->

<footer class="bg-dark text-white text-center p-4">

    <p class="mb-0">
        © 2026 KasiKicks. All Rights Reserved.
    </p>

</footer>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>