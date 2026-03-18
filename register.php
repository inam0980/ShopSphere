<?php
session_start();
include "db.php";
if (isset($_POST["f_name"])) {

	$f_name = mysqli_real_escape_string($con, trim($_POST["f_name"]));
	$l_name = mysqli_real_escape_string($con, trim($_POST["l_name"]));
	$email = mysqli_real_escape_string($con, trim($_POST['email']));
	$password = mysqli_real_escape_string($con, trim($_POST['password']));
	$repassword = mysqli_real_escape_string($con, trim($_POST['repassword']));
	$mobile = mysqli_real_escape_string($con, trim($_POST['mobile']));
	$address1 = mysqli_real_escape_string($con, trim($_POST['address1']));
	$address2 = mysqli_real_escape_string($con, trim($_POST['address2']));
	$number = "/^[0-9]+$/";

if(empty($f_name) || empty($l_name) || empty($email) || empty($password) || empty($repassword) ||
	empty($mobile) || empty($address1) || empty($address2)){
		echo "<div class='alert alert-warning'><a href='#' class='close' data-dismiss='alert'>&times;</a><b>Please fill all fields!</b></div>";
		exit();
	}
	
	if(strlen($f_name) < 2){
		echo "<div class='alert alert-warning'><a href='#' class='close' data-dismiss='alert'>&times;</a><b>First name must be at least 2 characters.</b></div>";
		exit();
	}
	if(strlen($l_name) < 2){
		echo "<div class='alert alert-warning'><a href='#' class='close' data-dismiss='alert'>&times;</a><b>Last name must be at least 2 characters.</b></div>";
		exit();
	}
	if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
		echo "<div class='alert alert-warning'><a href='#' class='close' data-dismiss='alert'>&times;</a><b>Invalid email address.</b></div>";
		exit();
	}
	if(strlen($password) < 6 ){
		echo "<div class='alert alert-warning'><a href='#' class='close' data-dismiss='alert'>&times;</a><b>Password must be at least 6 characters.</b></div>";
		exit();
	}
	if($password != $repassword){
		echo "<div class='alert alert-warning'><a href='#' class='close' data-dismiss='alert'>&times;</a><b>Passwords do not match.</b></div>";
		exit();
	}
	if(!preg_match($number,$mobile)){
		echo "<div class='alert alert-warning'><a href='#' class='close' data-dismiss='alert'>&times;</a><b>Mobile number must contain only digits.</b></div>";
		exit();
	}
	if(strlen($mobile) < 10 || strlen($mobile) > 15){
		echo "<div class='alert alert-warning'><a href='#' class='close' data-dismiss='alert'>&times;</a><b>Mobile number must be 10-15 digits.</b></div>";
		exit();
	}
	//existing email address in our database
	$sql = "SELECT user_id FROM user_info WHERE email = '$email' LIMIT 1" ;
	$check_query = mysqli_query($con,$sql);
	if (!$check_query) {
			echo "Database Error: " . mysqli_error($con);
			exit();
		}
	$count_email = mysqli_num_rows($check_query);
	if($count_email > 0){
		echo "
			<div class='alert alert-danger'>
				<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
				<b>Email Address is already available Try Another email address</b>
			</div>
		";
		exit();
	} else {
		
		$sql = "INSERT INTO `user_info` 
		(`first_name`, `last_name`, `email`, 
		`password`, `mobile`, `address1`, `address2`) 
		VALUES ('$f_name', '$l_name', '$email', 
		'$password', '$mobile', '$address1', '$address2')";
		$run_query = mysqli_query($con,$sql);
		if($run_query){
			echo "register_success";
            exit;
		} else {
			$error_msg = "Database Error: " . mysqli_error($con);
			echo "
				<div class='alert alert-danger'>
					<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
					<b>Registration failed: $error_msg</b>
				</div>
			";
			exit();
		}
	}
	}
	
}


























































