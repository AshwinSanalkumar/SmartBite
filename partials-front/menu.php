<?php 
    include('config/constants.php');
    include('login-check.php');
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Important to make website responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Bite</title>
    
    <link rel="icon" href="images/logo.png" type="image/x-icon">

    <!-- Linking font --> 
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Macondo&display=swap" rel="stylesheet">
    
    <!-- Link our CSS file -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navbar Section Starts Here -->
    <section class="nav">
        <div class="container ">
            <div class="logo">
                <img src="images/logo.png" alt="Smart Bite Logo" class="img-responsive">
            </div>
        </div>

        <div class="menu text-center">
            <div class="wrapper">
            <ul class='t'>
                <li><a class='btn-nav' href="<?php echo SITEURL; ?>">Home</a></li>
                <li><a class='btn-nav' href="<?php echo SITEURL; ?>categories.php">Categories</a></li>
                <li><a class='btn-nav' href="<?php echo SITEURL; ?>order.php">Orders</a></li>
                <li><a class='btn-nav' href="<?php echo SITEURL; ?>event-food-menu.php">Events</a></li>
                
            </ul>
            </div>
        </div>
        <div class="clearfix"></div>
    </section>