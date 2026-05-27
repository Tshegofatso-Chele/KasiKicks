<?php

include '../includes/auth.php';
include '../includes/db.php';

/* COMPLETE ORDER */

if(isset($_GET['complete'])) {

    $order_id = $_GET['complete'];

    $update = "UPDATE orders
               SET order_status='Completed'
               WHERE id='$order_id'";

    mysqli_query($conn, $update);

}

/* FETCH ORDERS */

$query = "SELECT orders.*,
                 users.full_name

          FROM orders

          JOIN users
          ON orders.user_id = users.id

          ORDER BY orders.created_at DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <title>Manage Orders</title>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4 fw-bold">
        Order Management
    </h2>

    <table class="table table-bordered shadow bg-white">

        <thead class="table-dark">

            <tr>

                <th>Order ID</th>

                <th>Customer</th>

                <th>Total</th>

                <th>Status</th>

                <th>Date</th>

                <th>Action</th>

            </tr>

        </thead>

        <tbody>

        <?php while($order = mysqli_fetch_assoc($result)) { ?>

            <tr>

                <td>

                    #<?php echo $order['id']; ?>

                </td>

                <td>

                    <?php echo $order['full_name']; ?>

                </td>

                <td>

                    R<?php echo $order['total_price']; ?>

                </td>

                <td>

                    <?php echo $order['order_status']; ?>

                </td>

                <td>

                    <?php echo $order['created_at']; ?>

                </td>

                <td>

                    <?php if($order['order_status'] == 'Pending') { ?>

                        <a href="orders.php?complete=<?php echo $order['id']; ?>"
                           class="btn btn-success btn-sm">

                            Mark Completed

                        </a>

                    <?php } else { ?>

                        <span class="badge bg-success">

                            Completed

                        </span>

                    <?php } ?>

                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>

</html>