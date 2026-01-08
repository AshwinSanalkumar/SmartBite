<?php 
if(!isset($_SESSION['ad_user']))
{
    $_SESSION['no-login-message']="<div class='error text-center'>please kogin to acess admin panel</div>";
    header('location:'.SITEURL.'/admin/login.php');
}  
?>