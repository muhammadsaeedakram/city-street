<?php
session_start();
include("include/dbconnect.php");
include("include/function.php");

if(!isset($_SESSION['is_login'])){
  redirect("login.php");
}

include("include/top.php");
include("include/footer.php");
?>


          
          
 