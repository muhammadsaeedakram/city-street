<?php
session_start();
include("include/dbconnect.php");
include("include/function.php");


if(isset($_GET['id']) && $_GET['id']!="" && $_GET['id']!=0){
  $oid = $_GET['id'];
  mysqli_query($conn,"UPDATE `order_master` SET `order_status`='2' WHERE id='$oid'");
  redirect("order_history");
}else{
    redirect("index");
}
?>