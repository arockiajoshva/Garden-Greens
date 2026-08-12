<?php
include 'admin/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    
    // Validate email
    if (empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Email is required']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address']);
        exit;
    }
    
    // Check if table exists, if not create it
    $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'newsletter_subscribers'");
    if(mysqli_num_rows($table_check) == 0) {
        $create_table = "CREATE TABLE newsletter_subscribers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) UNIQUE NOT NULL,
            subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            status ENUM('active', 'unsubscribed') DEFAULT 'active'
        )";
        mysqli_query($conn, $create_table);
    }
    
    // Check if email already exists
    $check_query = mysqli_prepare($conn, "SELECT id FROM newsletter_subscribers WHERE email = ?");
    mysqli_stmt_bind_param($check_query, "s", $email);
    mysqli_stmt_execute($check_query);
    $result = mysqli_stmt_get_result($check_query);
    
    if (mysqli_num_rows($result) > 0) {
        echo json_encode(['success' => false, 'message' => 'This email is already subscribed']);
        exit;
    }
    
    // Insert new subscriber
    $insert_query = mysqli_prepare($conn, "INSERT INTO newsletter_subscribers (email) VALUES (?)");
    mysqli_stmt_bind_param($insert_query, "s", $email);
    
    if (mysqli_stmt_execute($insert_query)) {
        echo json_encode(['success' => true, 'message' => 'Successfully subscribed to newsletter!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to subscribe. Please try again.']);
    }
    
    mysqli_stmt_close($insert_query);
    mysqli_stmt_close($check_query);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

mysqli_close($conn);
?>
