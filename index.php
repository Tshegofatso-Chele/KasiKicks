<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <!-- WEBSITE TITLE -->
    <title>KasiKicks</title>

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
<!-- NAVIGATION BAR -->
<!-- ========================= -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand fw-bold" href="#">
            KasiKicks
        </a>

        <!-- MOBILE MENU BUTTON -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- NAVIGATION LINKS -->
        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="catalog.php">
                        Catalog
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="cart.php">
                        Cart
                    </a>
                </li>

                <li class="nav-item">
                  <?php if(isset($_SESSION['user_id'])) { ?>

                      <li class="nav-item">

                          <a class="nav-link text-info fw-bold" href="#">

                              Welcome,
                              <?php echo $_SESSION['user_name']; ?>

                          </a>

                      </li>

                      <li class="nav-item">

                          <a class="nav-link" href="logout.php">
                              Logout
                          </a>

                      </li>

                  <?php } else { ?>

                      <li class="nav-item">

                          <a class="nav-link" href="login.php">
                              Login
                          </a>

                      </li>

                  <?php } ?>
                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- ========================= -->
<!-- HERO SECTION -->
<!-- ========================= -->

<section class="hero-section text-center text-white d-flex align-items-center">

    <div class="container">

        <h1 class="display-3 fw-bold">
            Welcome to KasiKicks
        </h1>

        <p class="lead mt-3">
            Buy and sell authentic sneakers safely in your township.
        </p>

        <button class="btn btn-primary btn-lg mt-3">
            Shop Now
        </button>

    </div>

</section>

<!-- ========================= -->
<!-- FEATURED PRODUCTS -->
<!-- ========================= -->
<div class="container mt-5">

    <div class="row">
<?php

include 'includes/db.php';

$query = "SELECT * FROM products";

$result = mysqli_query($conn, $query);

while($product = mysqli_fetch_assoc($result)) {

?>

<div class="col-md-3 mb-4">

    <div class="card h-100 shadow">

        <img src="<?php echo $product['product_image']; ?>"
             class="card-img-top"
             style="height: 250px; object-fit: cover;">

        <div class="card-body text-center">

            <h5 class="card-title">

                <?php echo $product['product_name']; ?>

            </h5>

            <p class="fw-bold text-primary">

                R<?php echo $product['product_price']; ?>

            </p>
        <?php

        if(isset($_SESSION['role']) &&
           $_SESSION['role'] == 'super_admin') {

        ?>

        <p class="text-success fw-bold">

            Stock:
            <?php echo $product['stock_quantity']; ?>

        </p>

        <?php } ?>

            <p>

                <?php echo $product['product_description']; ?>

            </p>

            <a href="cart.php?id=<?php echo $product['id']; ?>"
               class="btn btn-dark">

                Add To Cart

            </a>

        </div>

    </div>

</div>

<?php } ?>
    </div>

</div>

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