<?php

include '../includes/auth.php';
include '../includes/db.php';

if(isset($_GET['id'])) {

    $id = mysqli_real_escape_string($conn,
          $_GET['id']);

    $delete = "DELETE FROM products WHERE id='$id'";

    if(mysqli_query($conn, $delete)) {

        echo "
        <script>

            alert('Product Deleted Successfully!');

            window.location='dashboard.php';

        </script>
        ";

    }

}

?>
