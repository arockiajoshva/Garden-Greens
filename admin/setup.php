<?php
include 'db.php';

// 1. Create table if not exists
$table_sql = "CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)";

if(mysqli_query($conn, $table_sql)){
    echo "<p>Table 'admin' checked/created successfully.</p>";
} else {
    die("Error creating table: " . mysqli_error($conn));
}

// 2. Insert or Reset Admin User
$username = 'admin';
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if user exists
$check_user = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");

if(mysqli_num_rows($check_user) > 0){
    // Update password
    $update_sql = "UPDATE admin SET password='$hashed_password' WHERE username='$username'";
    if(mysqli_query($conn, $update_sql)){
        echo "<p>Password for user '<b>$username</b>' reset successfully.</p>";
    } else {
        echo "<p>Error updating password: " . mysqli_error($conn) . "</p>";
    }
} else {
    // Insert new user
    $insert_sql = "INSERT INTO admin (username, password) VALUES ('$username', '$hashed_password')";
    if(mysqli_query($conn, $insert_sql)){
        echo "<p>User '<b>$username</b>' created successfully.</p>";
    } else {
        echo "<p>Error creating user: " . mysqli_error($conn) . "</p>";
    }
}

echo "<h3>Setup Complete.</h3>";
echo "<a href='login.php'>Go to Login Page</a>";
?>
