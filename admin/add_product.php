<?php

include '../includes/auth.php';
include '../includes/db.php';

if(isset($_POST['add_product'])) {

   $product_name = mysqli_real_escape_string($conn,
                    $_POST['product_name']);

   $product_price = mysqli_real_escape_string($conn,
                     $_POST['product_price']);

   $product_image = mysqli_real_escape_string($conn,
                     $_POST['product_image']);

   $product_description = mysqli_real_escape_string($conn,
                           $_POST['product_description']);
    $sql = "INSERT INTO products
            (product_name, product_price, product_image, product_description)

            VALUES
            ('$product_name',
             '$product_price',
             '$product_image',
             '$product_description')";

    if(mysqli_query($conn, $sql)) {

        echo "
        <script>

            alert('Product Added Successfully!');

            window.location='dashboard.php';

        </script>
        ";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <title>Add Product - KasiKicks</title>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="mb-4">
            Add New Product
        </h2>

        <form action="" method="POST">

            <!-- PRODUCT NAME -->
            <div class="mb-3">

                <label class="form-label">
                    Product Name
                </label>

                <input type="text"
                       name="product_name"
                       class="form-control"
                       required>

            </div>

            <!-- PRODUCT PRICE -->
            <div class="mb-3">

                <label class="form-label">
                    Product Price
                </label>

                <input type="number"
                       step="0.01"
                       name="product_price"
                       class="form-control"
                       required>

            </div>

            <!-- PRODUCT IMAGE -->
            <div class="mb-3">

                <label class="form-label">
                    Product Image Path
                </label>

                <input type="text"
                       name="product_image"
                       class="form-control"
                       placeholder="images/shoe.jpg"
                       required>

            </div>

            <!-- PRODUCT DESCRIPTION -->
            <div class="mb-3">

                <label class="form-label">
                    Product Description
                </label>

                <textarea name="product_description"
                          class="form-control"
                          rows="4"
                          required></textarea>

            </div>

            <!-- SUBMIT BUTTON -->
            <button type="submit"
                    name="add_product"
                    class="btn btn-success">

                Add Product

            </button>

        </form>

    </div>

</div>

</body>

</html>