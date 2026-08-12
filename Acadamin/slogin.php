<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../admin/db.php';

if (!isset($conn) || !$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection error']);
    exit;
}

// Ensure students table exists with expected schema
$tableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'students'");
if (!$tableCheck || mysqli_num_rows($tableCheck) == 0) {
    $createTable = "CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id VARCHAR(50) NOT NULL UNIQUE,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100),
        mobile VARCHAR(20),
        password VARCHAR(255) NOT NULL,
        status VARCHAR(20) DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $createTable);
}

// If table exists but missing columns (older live DB), add them
$col = mysqli_query($conn, "SHOW COLUMNS FROM students LIKE 'mobile'");
if ($col && mysqli_num_rows($col) == 0) {
    $alter = mysqli_query($conn, "ALTER TABLE students ADD COLUMN mobile VARCHAR(20) DEFAULT NULL");
    if (!$alter) {
        @file_put_contents(__DIR__ . '/../admin/db_error.log', date('Y-m-d H:i:s') . " - ALTER ERROR (add mobile): " . mysqli_error($conn) . PHP_EOL, FILE_APPEND);
    }
}

$col = mysqli_query($conn, "SHOW COLUMNS FROM students LIKE 'status'");
if ($col && mysqli_num_rows($col) == 0) {
    $alter = mysqli_query($conn, "ALTER TABLE students ADD COLUMN status VARCHAR(20) DEFAULT 'active'");
    if (!$alter) {
        @file_put_contents(__DIR__ . '/../admin/db_error.log', date('Y-m-d H:i:s') . " - ALTER ERROR (add status): " . mysqli_error($conn) . PHP_EOL, FILE_APPEND);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['email'] ?? $_POST['username'] ?? $_POST['mobile'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($identifier === '' || $password === '') {
        echo json_encode(['success' => false, 'message' => 'Please enter username/mobile/email and password']);
        exit;
    }

    $idEscaped = mysqli_real_escape_string($conn, $identifier);
    $query = mysqli_query($conn, "SELECT * FROM students WHERE email = '$idEscaped' OR mobile = '$idEscaped' OR student_id = '$idEscaped' LIMIT 1");

    if (!$query) {
        echo json_encode(['success' => false, 'message' => 'Database query failed: ' . mysqli_error($conn)]);
        exit;
    }

    $student = mysqli_fetch_assoc($query);

    if ($student) {
        $storedPassword = $student['password'] ?? '';
        $passwordMatches = false;

        if ($storedPassword !== '') {
            if (password_verify($password, $storedPassword)) {
                $passwordMatches = true;
            } elseif ($password === $storedPassword) {
                $passwordMatches = true;
            } elseif (md5($password) === $storedPassword) {
                $passwordMatches = true;
            }
        }

        if ($passwordMatches) {
            $_SESSION['student_id'] = $student['student_id'] ?? $student['id'];
            $_SESSION['student_name'] = $student['full_name'] ?? $student['name'] ?? '';
            $_SESSION['student_email'] = $student['email'] ?? '';

            echo json_encode([
                'success' => true,
                'message' => 'Login successful',
                'student' => [
                    'id' => $student['student_id'] ?? $student['id'],
                    'name' => $student['full_name'] ?? $student['name'] ?? '',
                    'mobile' => $student['phone'] ?? $student['mobile'] ?? '',
                    'email' => $student['email'] ?? ''
                ]
            ]);
            exit;
        }
    }

    echo json_encode(['success' => false, 'message' => 'Incorrect email/mobile or password']);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
exit;
?>

