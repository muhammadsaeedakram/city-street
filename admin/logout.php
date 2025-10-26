<?php
session_start();
include("include/dbconnect.php");
include("include/function.php");
unset($_SESSION['is_login']);
redirect("login.php");
?>