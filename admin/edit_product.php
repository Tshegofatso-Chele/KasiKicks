<?php

include '../includes/auth.php';
include '../includes/db.php';

$id = mysqli_real_escape_string($conn,
      $_GET['id']);

$query = "SELECT * FROM products WHERE id='$id'";

$result = mysqli_query($conn, $query);

$product = mysqli_fetch_assoc($result);

if(isset($_POST['update_product'])) {

    $product_name = $_POST['product_name'];

    $product_price = $_POST['product_price'];

    $product_image = $_POST['product_image'];

    $product_description = $_POST['product_description'];

    $update = "UPDATE products SET

               product_name='$product_name',
               product_price='$product_price',
               product_image='$product_image',
               product_description='$product_description'

               WHERE id='$id'";

    if(mysqli_query($conn, $update)) {

        echo "
        <script>

            alert('Product Updated Successfully!');

            window.location='dashboard.php';

        </script>
        ";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <title>Edit Product</title>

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
            Edit Product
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
                       value="<?php echo $product['product_name']; ?>"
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
                       value="<?php echo $product['product_price']; ?>"
                       required>

            </div>

            <!-- PRODUCT IMAGE -->
            <div class="mb-3">

                <label class="form-label">
                    Product Image
                </label>

                <input type="text"
                       name="product_image"
                       class="form-control"
                       value="<?php echo $product['product_image']; ?>"
                       required>

            </div>

            <!-- DESCRIPTION -->
            <div class="mb-3">

                <label class="form-label">
                    Description
                </label>

                <textarea name="product_description"
                          class="form-control"
                          rows="4"
                          required><?php echo $product['product_description']; ?></textarea>

            </div>

            <button type="submit"
                    name="update_product"
                    class="btn btn-primary">

                Update Product

            </button>

        </form>

    </div>

</div>

</body>

</html>