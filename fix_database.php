<?php
require_once 'db.php';

echo "<h2>Fixing user_info table...</h2>";
echo "<pre>";

// Check current table structure
$check_sql = "DESCRIBE user_info";
$result = mysqli_query($con, $check_sql);

if ($result) {
    echo "Current table structure:\n";
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row['Field'] . " | " . $row['Type'] . " | " . $row['Key'] . "\n";
    }
    echo "\n";
}

// Fix the table - add AUTO_INCREMENT to user_id
$alter_sql = "ALTER TABLE user_info MODIFY user_id INT(10) NOT NULL AUTO_INCREMENT PRIMARY KEY";

echo "Running fix query...\n";
echo "Query: $alter_sql\n\n";

if (mysqli_query($con, $alter_sql)) {
    echo "✓ SUCCESS! Table structure fixed.\n";
    echo "✓ user_id is now AUTO_INCREMENT\n\n";
    
    // Show updated structure
    echo "Updated table structure:\n";
    $result = mysqli_query($con, $check_sql);
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row['Field'] . " | " . $row['Type'] . " | " . $row['Key'] . "\n";
    }
} else {
    echo "✗ ERROR: " . mysqli_error($con) . "\n";
}

echo "</pre>";

echo "<p><a href='new_signup.php'>← Back to Signup</a></p>";

?>
