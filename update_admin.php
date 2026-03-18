<?php
require_once 'db.php';

echo "<h2>Updating Admin Credentials...</h2>";
echo "<pre>";

$admin_email = 'vansh@gmail.com';
$admin_password = 'vansh@4545'; // Store as plain text or md5 - check what the system uses

// First, let's check what format the current password is in
$check_sql = "SELECT admin_password FROM admin_info LIMIT 1";
$result = mysqli_query($con, $check_sql);
$row = mysqli_fetch_assoc($result);
echo "Current admin password format: " . $row['admin_password'] . "\n\n";

// Update admin credentials
$update_sql = "UPDATE admin_info SET admin_email = '$admin_email', admin_password = '$admin_password' WHERE admin_id = 1";

echo "Running update query...\n";
echo "Query: $update_sql\n\n";

if (mysqli_query($con, $update_sql)) {
    echo "✓ SUCCESS! Admin credentials updated.\n";
    echo "✓ Email: $admin_email\n";
    echo "✓ Password: $admin_password\n\n";
    
    // Verify the update
    $verify_sql = "SELECT * FROM admin_info WHERE admin_id = 1";
    $verify_result = mysqli_query($con, $verify_sql);
    $admin = mysqli_fetch_assoc($verify_result);
    
    echo "Updated admin info:\n";
    echo "ID: " . $admin['admin_id'] . "\n";
    echo "Name: " . $admin['admin_name'] . "\n";
    echo "Email: " . $admin['admin_email'] . "\n";
    echo "Password: " . $admin['admin_password'] . "\n";
} else {
    echo "✗ ERROR: " . mysqli_error($con) . "\n";
}

echo "</pre>";

echo "<h3>You can now login with:</h3>";
echo "<p><strong>Email:</strong> vansh@gmail.com</p>";
echo "<p><strong>Password:</strong> vansh@4545</p>";
echo "<p><a href='admin/login.php'>Go to Admin Login →</a></p>";

?>
