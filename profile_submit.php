<?php
session_start();
include("include/contant.php");
include("include/dbconnect.php");
include("include/function.php");



$uid = $_SESSION['USER_ID'];
$type = get_safe($_POST['type']);



if ($type == 'profile') {

	$name = get_safe($_POST['username']);
	$mobile = get_safe($_POST['usermobile']);

	$_SESSION['NAME']=$name;

	mysqli_query($conn, "UPDATE `user` SET `name`='$name' , `mobile`='$mobile'  WHERE id='$uid'");

	$arr = array('status' => 'success', 'msg' => 'Profile has been updated');

	echo json_encode($arr);
}






if ($type == 'pass') {

	$old_pass = get_safe($_POST['old_pass']);
	$new_pass = get_safe($_POST['new_pass']);

	$res = mysqli_query($conn, "select * from user where id='$uid'");
	$check = mysqli_num_rows($res);
	if ($check > 0) {
		$row = mysqli_fetch_assoc($res);
		$dbpass = $row['password'];


		if (password_verify($old_pass, $dbpass)) {
			$encpss = password_hash($new_pass,PASSWORD_BCRYPT);
			mysqli_query($conn, "UPDATE `user` SET `password`='$encpss' WHERE id='$uid'");

			$arr = array('status' => 'success', 'msg' => 'Password has been updated');
		} else {
			$arr = array('status' => 'error', 'msg' => 'Please enter correct password');
		};


		echo json_encode($arr);
	}
}
