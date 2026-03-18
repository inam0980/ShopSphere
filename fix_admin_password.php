<?php
require_once 'db.php';

echo "<h2>Updating Admin Credentials with Proper Hashing...</h2>";
echo "<pre>";

$admin_email = 'vansh@gmail.com';
$admin_password = 'vansh@4545';
$admin_password_hashed = md5($admin_password); // Hash the password

echo "Admin Email: $admin_email\n";
echo "Plain Password: $admin_password\n";
echo "Hashed Password (MD5): $admin_password_hashed\n\n";

// Update admin credentials with hashed password
$update_sql = "UPDATE admin_info SET admin_email = '$admin_email', admin_password = '$admin_password_hashed' WHERE admin_id = 1";

echo "Running update query...\n";
echo "Query: UPDATE admin_info SET admin_email = '$admin_email', admin_password = '***hashed***' WHERE admin_id = 1\n\n";

if (mysqli_query($con, $update_sql)) {
    echo "✓ SUCCESS! Admin credentials updated with proper MD5 hashing.\n\n";
    
    // Verify the update
    $verify_sql = "SELECT * FROM admin_info WHERE admin_id = 1";
    $verify_result = mysqli_query($con, $verify_sql);
    $admin = mysqli_fetch_assoc($verify_result);
    
    echo "Updated admin info:\n";
    echo "ID: " . $admin['admin_id'] . "\n";
    echo "Name: " . $admin['admin_name'] . "\n";
    echo "Email: " . $admin['admin_email'] . "\n";
    echo "Password Hash: " . $admin['admin_password'] . "\n";
} else {
    echo "✗ ERROR: " . mysqli_error($con) . "\n";
}

echo "</pre>";

echo "<h3>✓ Admin credentials updated!</h3>";
echo "<p><strong>Email:</strong> vansh@gmail.com</p>";
echo "<p><strong>Password:</strong> vansh@4545</p>";
echo "<p><a href='admin/login.php'>Go to Admin Login →</a></p>";

?>
