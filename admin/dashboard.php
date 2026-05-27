<?php

include '../includes/auth.php';
include '../includes/db.php';

$query = "SELECT * FROM products";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <title>Admin Dashboard - KasiKicks</title>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">

        <h2>Admin Dashboard</h2>

        <div>

            <a href="add_product.php"
               class="btn btn-success">

                Add Product

            </a>

            <a href="orders.php"
               class="btn btn-dark">

                Manage Orders

            </a>

        </div>

    </div>

    <table class="table table-bordered bg-white shadow">

        <thead class="table-dark">

            <tr>

                <th>ID</th>

                <th>Image</th>

                <th>Name</th>

                <th>Price</th>

                <th>Actions</th>

            </tr>

        </thead>

        <tbody>

        <?php while($product = mysqli_fetch_assoc($result)) { ?>

            <tr>

                <td>
                    <?php echo $product['id']; ?>
                </td>

                <td>

                    <img src="../<?php echo $product['product_image']; ?>"
                         width="80">

                </td>

                <td>

                    <?php echo $product['product_name']; ?>

                </td>

                <td>

                    R<?php echo $product['product_price']; ?>

                </td>

                <td>

                    <a href="edit_product.php?id=<?php echo $product['id']; ?>"
                       class="btn btn-primary btn-sm">

                        Edit

                    </a>

                    <a href="delete_product.php?id=<?php echo $product['id']; ?>"
                       class="btn btn-danger btn-sm">

                        Delete

                    </a>

                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>

</html>