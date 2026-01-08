<?php 
if(!isset($_SESSION['user']) && !isset($_SESSION['user_id']))
{
    $_SESSION['no-login-message']="<div class='error text-center'>please login</div>";
    header('location:'.SITEURL.'login.php');
}  
?>