<?php
include 'db.php';

$username = 'admin';
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if admin exists
$check = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");

if(mysqli_num_rows($check) > 0){
    // Update existing
    $sql = "UPDATE admin SET password='$hashed_password' WHERE username='$username'";
    if(mysqli_query($conn, $sql)){
        echo "<h1>Success!</h1>";
        echo "<p>Password for user <b>$username</b> has been reset to: <b>$password</b></p>";
    } else {
        echo "Error upgrading: " . mysqli_error($conn);
    }
} else {
    // Insert new
    $sql = "INSERT INTO admin (username, password) VALUES ('$username', '$hashed_password')";
    if(mysqli_query($conn, $sql)){
        echo "<h1>Success!</h1>";
        echo "<p>Created new user <b>$username</b> with password: <b>$password</b></p>";
    } else {
        echo "Error creating: " . mysqli_error($conn);
    }
}

echo "<br><a href='login.php'>Go to Login</a>";
?>
