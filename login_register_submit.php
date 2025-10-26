<?php
session_start();
include("include/contant.php");
include("include/dbconnect.php");
include("include/function.php");
include('smtp/PHPMailerAutoload.php');


$type = get_safe($_POST['type']);
$added_on = date("Y-m-d h:i:s");

if ($type == 'register') {

	$name = get_safe($_POST['name']);
	$email = get_safe($_POST['email']);
	$mobile = get_safe($_POST['mobile']);
	$password = get_safe($_POST['password']);
	$enpass = password_hash($password,PASSWORD_BCRYPT);
	

	$check = mysqli_num_rows(mysqli_query($conn, "select * from user where email='$email'"));
	if ($check > 0) {
		$arr = array('status' => 'error', 'msg' => 'Email id already registered', 'field' => 'email_error');
	} else {
		mysqli_query($conn, "insert into user(name,email,mobile,password,status,added_on) values('$name','$email','$mobile','$enpass','1','$added_on')");

		$arr = array('status' => 'success', 'msg' => 'Thank you for register. Please login to continue', 'field' => 'form_msg');
	}
	echo json_encode($arr);
}




if ($type == 'login') {

	 $email = get_safe($_POST['user-email']);
	$password = get_safe($_POST['user-password']);

	$res = mysqli_query($conn, "select * from user where email='$email'");
	$check = mysqli_num_rows($res);
	if ($check > 0) {
	  $row = mysqli_fetch_assoc($res);
	  $status = $row['status'];
	  $dbpass = $row['password'];

		if($status == 1){
			if(password_verify($password,$dbpass)){
				$_SESSION['USER_ID']=$row['id'];
				$_SESSION['NAME']=$row['name'];
				$arr = array('status' => 'success', 'msg' => '');

				// Sending data from session to cart
				if(isset($_SESSION['cart']) && count($_SESSION['cart'])>0){
					foreach ($_SESSION['cart'] as $key => $val) {
						manageUserCart($_SESSION['USER_ID'],$key,$val['qty']);
					}
				}

				
			}else{
				$arr = array('status' => 'error', 'msg' => 'Please enter correct password');
			}	
		}else{
			$arr = array('status' => 'error', 'msg' => 'Your Account has been deactivated');
		}
	} else {
		$arr = array('status' => 'error', 'msg' => 'Please Enter Valid email');
	}
	echo json_encode($arr);
}


if ($type == 'forget_pass') {

	$email = get_safe($_POST['email']);
	

	$res = mysqli_query($conn, "select * from user where email='$email'");
	$check = mysqli_num_rows($res);
	if ($check > 0) {
	  $row = mysqli_fetch_assoc($res);
	  $status = $row['status'];
	  

		if($status == 1){
			$token = bin2hex(random_bytes(16));
			$html = "<h3>Click the link below to reset your password.</h3><br>http://localhost/city_street/update_password?token=".$token;

			mysqli_query($conn,"UPDATE `user` SET `token`='$token' WHERE email='$email'");
			send_email($email, $html, 'Reset Password');
			$arr = array('status' => 'success', 'msg' => '');
		}else{
			$arr = array('status' => 'error', 'msg' => 'Your Account has been deactivated');
		}
	} else {
		$arr = array('status' => 'error', 'msg' => 'Please Enter Valid Email');
	}
	echo json_encode($arr);
}