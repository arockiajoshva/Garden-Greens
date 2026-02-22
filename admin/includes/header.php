<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['admin'])){
  // Check if we are in a subdirectory like 'includes' or the root 'admin'
  // Simplified path handling: assumes files using this are in 'admin/'
  header("Location: login.php");
  exit(); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garden Greens Admin</title>
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Admin Custom CSS -->
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
    
    <!-- Sidebar Import -->
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <header class="main-header">
            <div class="header-title">
                <h2>Overview</h2>
            </div>
            <div class="user-info">
                <span>Admin</span>
                <i class="fas fa-user-circle fa-2x"></i>
            </div>
        </header>
