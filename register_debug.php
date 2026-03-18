<?php
// Error logging at the very start
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Log file for debugging
$log_file = __DIR__ . '/signup_debug.log';

function log_error($message) {
    global $log_file;
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($log_file, "[$timestamp] $message\n", FILE_APPEND);
}

try {
    log_error("=== New signup attempt ===");
    
    // Start session
    session_start();
    log_error("Session started");
    
    // Check if POST data exists
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        log_error("Not a POST request");
        die("POST request required");
    }
    
    log_error("POST data received");
    
    // Include database connection
    if (!file_exists(__DIR__ . '/db.php')) {
        log_error("db.php not found");
        die("Configuration error");
    }
    
    require_once 'db.php';
    log_error("db.php included");
    
    // Verify connection
    if (!isset($con)) {
        log_error("Database connection variable not set");
        die("DB connection error");
    }
    
    if (!$con) {
        log_error("Database connection is null/false");
        die("DB connection failed");
    }
    
    log_error("Database connection OK");
    
    // Get POST data
    $f_name = isset($_POST["f_name"]) ? trim($_POST["f_name"]) : '';
    $l_name = isset($_POST["l_name"]) ? trim($_POST["l_name"]) : '';
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : '';
    $password = isset($_POST["password"]) ? trim($_POST["password"]) : '';
    $repassword = isset($_POST["repassword"]) ? trim($_POST["repassword"]) : '';
    $mobile = isset($_POST["mobile"]) ? trim($_POST["mobile"]) : '';
    $address1 = isset($_POST["address1"]) ? trim($_POST["address1"]) : '';
    $address2 = isset($_POST["address2"]) ? trim($_POST["address2"]) : '';
    
    log_error("POST data: f_name=$f_name, l_name=$l_name, email=$email, mobile=$mobile");
    
    // Validation
    if (empty($f_name) || empty($l_name) || empty($email) || empty($password) || empty($repassword) || empty($mobile) || empty($address1) || empty($address2)) {
        log_error("Validation: Empty fields");
        echo "<div class='alert alert-warning'>Please fill all fields!</div>";
        exit();
    }
    
    if (strlen($f_name) < 2) {
        log_error("Validation: First name too short");
        echo "<div class='alert alert-warning'>First name must be at least 2 characters.</div>";
        exit();
    }
    
    if (strlen($l_name) < 2) {
        log_error("Validation: Last name too short");
        echo "<div class='alert alert-warning'>Last name must be at least 2 characters.</div>";
        exit();
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        log_error("Validation: Invalid email format");
        echo "<div class='alert alert-warning'>Invalid email address.</div>";
        exit();
    }
    
    if (strlen($password) < 6) {
        log_error("Validation: Password too short");
        echo "<div class='alert alert-warning'>Password must be at least 6 characters.</div>";
        exit();
    }
    
    if ($password !== $repassword) {
        log_error("Validation: Passwords don't match");
        echo "<div class='alert alert-warning'>Passwords do not match.</div>";
        exit();
    }
    
    if (!preg_match("/^[0-9]+$/", $mobile)) {
        log_error("Validation: Mobile has non-digits");
        echo "<div class='alert alert-warning'>Mobile number must contain only digits.</div>";
        exit();
    }
    
    if (strlen($mobile) < 10 || strlen($mobile) > 15) {
        log_error("Validation: Mobile length invalid");
        echo "<div class='alert alert-warning'>Mobile number must be 10-15 digits.</div>";
        exit();
    }
    
    log_error("All validations passed");
    
    // Escape strings for database
    $f_name = mysqli_real_escape_string($con, $f_name);
    $l_name = mysqli_real_escape_string($con, $l_name);
    $email = mysqli_real_escape_string($con, $email);
    $password = mysqli_real_escape_string($con, $password);
    $mobile = mysqli_real_escape_string($con, $mobile);
    $address1 = mysqli_real_escape_string($con, $address1);
    $address2 = mysqli_real_escape_string($con, $address2);
    
    log_error("Data escaped for database");
    
    // Check if email exists
    $check_sql = "SELECT user_id FROM user_info WHERE email = '" . $email . "' LIMIT 1";
    log_error("Query: $check_sql");
    
    $check_result = mysqli_query($con, $check_sql);
    
    if ($check_result === false) {
        log_error("Check query error: " . mysqli_error($con));
        echo "<div class='alert alert-danger'>Database error checking email: " . htmlspecialchars(mysqli_error($con)) . "</div>";
        exit();
    }
    
    if (mysqli_num_rows($check_result) > 0) {
        log_error("Email already exists");
        echo "<div class='alert alert-danger'>Email already registered.</div>";
        exit();
    }
    
    log_error("Email check OK - proceeding with insert");
    
    // Insert user (excluding user_id - let it auto-increment)
    $insert_sql = "INSERT INTO user_info (first_name, last_name, email, password, mobile, address1, address2) 
                   VALUES ('" . $f_name . "', '" . $l_name . "', '" . $email . "', '" . $password . "', '" . $mobile . "', '" . $address1 . "', '" . $address2 . "')";
    
    log_error("Insert SQL: $insert_sql");
    
    $insert_result = mysqli_query($con, $insert_sql);
    
    if ($insert_result === false) {
        log_error("Insert query error: " . mysqli_error($con));
        echo "<div class='alert alert-danger'>Registration error: " . htmlspecialchars(mysqli_error($con)) . "</div>";
        exit();
    }
    
    log_error("Insert successful - user registered");
    echo "register_success";
    exit();

} catch (Exception $e) {
    log_error("Exception: " . $e->getMessage());
    echo "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
    exit();
} catch (Throwable $t) {
    log_error("Throwable: " . $t->getMessage());
    echo "<div class='alert alert-danger'>Fatal error: " . htmlspecialchars($t->getMessage()) . "</div>";
    exit();
}

?>
