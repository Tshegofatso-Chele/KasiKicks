<?php

$order_id = $_GET['id'];

?>

<!DOCTYPE html>
<html>
<head>

    <title>Order Successful</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-5 text-center">

        <h1 class="text-success">

            Payment Successful

        </h1>

        <h4>

            Order Number:
            <?php echo $order_id; ?>

        </h4>

        <p>

            Thank you for shopping with KasiKicks.

        </p>

        <a href="index.php"
           class="btn btn-primary">

            Continue Shopping

        </a>

    </div>

</div>

</body>
</html>