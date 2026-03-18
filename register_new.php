<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: text/html; charset=utf-8');

session_start();

// Include database connection
if (!file_exists('db.php')) {
    die("Database configuration file not found");
}

include "db.php";

// Check if database connection exists
if (!isset($con) || !$con) {
    die("Database connection failed");
}

// Check if form was submitted
if (!isset($_POST["f_name"])) {
    die("No form data received");
}

// Get and sanitize POST data
$f_name = isset($_POST["f_name"]) ? mysqli_real_escape_string($con, trim($_POST["f_name"])) : '';
$l_name = isset($_POST["l_name"]) ? mysqli_real_escape_string($con, trim($_POST["l_name"])) : '';
$email = isset($_POST["email"]) ? mysqli_real_escape_string($con, trim($_POST["email"])) : '';
$password = isset($_POST["password"]) ? mysqli_real_escape_string($con, trim($_POST["password"])) : '';
$repassword = isset($_POST["repassword"]) ? mysqli_real_escape_string($con, trim($_POST["repassword"])) : '';
$mobile = isset($_POST["mobile"]) ? mysqli_real_escape_string($con, trim($_POST["mobile"])) : '';
$address1 = isset($_POST["address1"]) ? mysqli_real_escape_string($con, trim($_POST["address1"])) : '';
$address2 = isset($_POST["address2"]) ? mysqli_real_escape_string($con, trim($_POST["address2"])) : '';

// Validation regex
$number_regex = "/^[0-9]+$/";

// Validation checks
if (empty($f_name) || empty($l_name) || empty($email) || empty($password) || empty($repassword) || empty($mobile) || empty($address1) || empty($address2)) {
    echo "<div class='alert alert-warning'><b>Please fill all fields!</b></div>";
    exit();
}

if (strlen($f_name) < 2) {
    echo "<div class='alert alert-warning'><b>First name must be at least 2 characters.</b></div>";
    exit();
}

if (strlen($l_name) < 2) {
    echo "<div class='alert alert-warning'><b>Last name must be at least 2 characters.</b></div>";
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<div class='alert alert-warning'><b>Invalid email address.</b></div>";
    exit();
}

if (strlen($password) < 6) {
    echo "<div class='alert alert-warning'><b>Password must be at least 6 characters.</b></div>";
    exit();
}

if ($password != $repassword) {
    echo "<div class='alert alert-warning'><b>Passwords do not match.</b></div>";
    exit();
}

if (!preg_match($number_regex, $mobile)) {
    echo "<div class='alert alert-warning'><b>Mobile number must contain only digits.</b></div>";
    exit();
}

if (strlen($mobile) < 10 || strlen($mobile) > 15) {
    echo "<div class='alert alert-warning'><b>Mobile number must be 10-15 digits.</b></div>";
    exit();
}

// Check if email already exists
$check_email_sql = "SELECT user_id FROM user_info WHERE email = '" . $email . "' LIMIT 1";
$check_email_query = mysqli_query($con, $check_email_sql);

if (!$check_email_query) {
    echo "<div class='alert alert-danger'><b>Database error: " . htmlspecialchars(mysqli_error($con)) . "</b></div>";
    exit();
}

if (mysqli_num_rows($check_email_query) > 0) {
    echo "<div class='alert alert-danger'><b>Email address already registered. Please use a different email.</b></div>";
    exit();
}

// Insert new user (excluding user_id - let it auto-increment)
$insert_sql = "INSERT INTO user_info (first_name, last_name, email, password, mobile, address1, address2) 
               VALUES ('" . $f_name . "', '" . $l_name . "', '" . $email . "', '" . $password . "', '" . $mobile . "', '" . $address1 . "', '" . $address2 . "')";

$insert_query = mysqli_query($con, $insert_sql);

if ($insert_query) {
    echo "register_success";
    exit();
} else {
    echo "<div class='alert alert-danger'><b>Registration failed: " . htmlspecialchars(mysqli_error($con)) . "</b></div>";
    exit();
}

?>
