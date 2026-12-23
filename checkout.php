<?php

session_start();

include 'includes/db.php';

/* USER MUST BE LOGGED IN */

if(!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}

/* CART MUST NOT BE EMPTY */

if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {

    echo "
    <script>

        alert('Cart is Empty!');

        window.location='cart.php';

    </script>
    ";

    exit();

}

$user_id = $_SESSION['user_id'];

$total_price = 0;

/* CALCULATE TOTAL */

foreach($_SESSION['cart'] as $cart_id) {

    $sql = "SELECT * FROM products WHERE id='$cart_id'";

    $result = mysqli_query($conn, $sql);

    $product = mysqli_fetch_assoc($result);

    if($product) {

        $total_price += $product['product_price'];

    }

}

/* CREATE ORDER */

$order_query = "INSERT INTO orders(user_id, total_price)

                VALUES('$user_id', '$total_price')";

if(mysqli_query($conn, $order_query)) {

    $order_id = mysqli_insert_id($conn);
    header("Location: payment.php?order_id=$order_id");
    exit();

    /* SAVE ORDER ITEMS */

    foreach($_SESSION['cart'] as $cart_id) {

        $sql = "SELECT * FROM products WHERE id='$cart_id'";

        $result = mysqli_query($conn, $sql);

        $product = mysqli_fetch_assoc($result);

        if($product) {

            $product_id = $product['id'];

            $price = $product['product_price'];

            $quantity = 1;

            $item_query = "INSERT INTO order_items
                          (order_id, product_id, quantity, price)

                          VALUES
                          ('$order_id',
                           '$product_id',
                           '$quantity',
                           '$price')";

            mysqli_query($conn, $item_query);
          $update_stock = "UPDATE products

                           SET stock_quantity = stock_quantity - 1

                           WHERE id='$product_id'";

          mysqli_query($conn, $update_stock);

        }

    }

    /* CLEAR CART */

    unset($_SESSION['cart']);

    echo "
    <script>

        alert('Order Placed Successfully!');

        window.location='index.php';

    </script>
    ";

}

?>