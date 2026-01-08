<?php
    include("../config/constants.php"); 
    include('login-check.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Important to make website responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Bite Admin</title>
    <link rel="icon" href="../images/logo.png" type="image/x-icon">

    <!-- Link our CSS file -->
    <link rel="stylesheet" href="../css/style1.css">
</head>
<body>
    <!-- Navbar Section Starts Here -->
    <section class="nav">
        <div class="container ">
            <div class="logo">
                <img src="../images/logo.png" alt="Smart Bite Logo" class="img-responsive">
            </div>
        </div>
        <div class="menu text-center">
            <div class="wrapper">
            <ul>
                <li><a class='btn-nav' href="index.php">Home</a></li>
                <li><a class='btn-nav' href="manage-admin.php">Admins</a></li>
                <li><a class='btn-nav' href="manage-categories.php">Categories</a></li>
                <li><a class='btn-nav' href="manage-orders.php">Orders</a></li>
                <li><a class='btn-nav' href="manage-food.php">Foods</a></li>
                <li><a class='btn-nav' href="manage-events.php">Events</a></li>
                <li><a class='btn-nav' href="logout.php">logout</a></li>
            </ul>
            </div>
        </div>
        <div class="clearfix"></div>
    </section>