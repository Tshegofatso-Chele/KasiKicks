<?php

session_start();

if(!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}

include 'includes/db.php';

if(isset($_POST['pay'])) {

    $order_id = $_POST['order_id'];

    $sql = "UPDATE orders
            SET order_status='Completed'
            WHERE id='$order_id'";

    mysqli_query($conn, $sql);

    echo "
    <script>
        alert('Payment Successful!');
        window.location='order_success.php?id=$order_id';
    </script>
    ";

}

$order_id = $_GET['order_id'];

?>

<!DOCTYPE html>
<html>
<head>

    <title>Payment Gateway</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="mb-4">
            Secure Payment Gateway
        </h2>

        <form method="POST">

            <input type="hidden"
                   name="order_id"
                   value="<?php echo $order_id; ?>">

            <div class="mb-3">

                <label>Card Holder Name</label>

                <input type="text"
                       class="form-control"
                       pattern="[A-Za-z ]+"
                       title="Only letters and spaces allowed"
                       required>

            </div>

            <div class="mb-3">

                <label>Card Number</label>

                <input type="text"
                       class="form-control"
                       maxlength="16"
                       pattern="[0-9]{16}"
                       title="Enter a valid 16-digit card number"
                       required>

            </div>

            <div class="row">

                <div class="col-md-6">

                    <label>Expiry Date</label>

                   <input type="text"
                          class="form-control"
                          placeholder="MM/YY"
                          pattern="(0[1-9]|1[0-2])\/[0-9]{2}"
                          title="Format must be MM/YY"
                          required>

                </div>

                <div class="col-md-6">

                    <label>CVV</label>

                   <input type="password"
                          class="form-control"
                          maxlength="3"
                          pattern="[0-9]{3}"
                          title="Enter a valid 3-digit CVV"
                          required>

                </div>

            </div>

            <button type="submit"
                    name="pay"
                    class="btn btn-success mt-4 w-100">

               Complete Secure Payment
            </button>

        </form>

    </div>

</div>

</body>
</html>