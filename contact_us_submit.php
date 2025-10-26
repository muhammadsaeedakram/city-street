<?php
include("include/contant.php");
include("include/dbconnect.php");
include("include/function.php");

$name = get_safe ($_POST['name']);
$email = get_safe ($_POST['email']);
$mobile = get_safe ($_POST['mobile']);
$subject = get_safe ($_POST['subject']);
$message = get_safe ($_POST['message']);
$added_on = date("Y-m-d h:i:s");

mysqli_query($conn,"INSERT INTO `contact_us`( `name`, `mobile`, `email`, `subject`, `message`, `added_on`) VALUES ('$name ','$mobile ','$email','$subject','$message ','$added_on ')");
echo"Thank you for contacting us, we'll get back to you shorlty";


?>