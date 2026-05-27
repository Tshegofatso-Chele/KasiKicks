<?php

session_start();

// CHECK IF USER LOGGED IN
if(!isset($_SESSION['user_id'])) {

    header("Location: ../login.php");

    exit();

}

// CHECK USER ROLE
if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'super_admin') {

    header("Location: ../index.php");

    exit();

}

?>