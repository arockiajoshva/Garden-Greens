<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../admin/db.php';

if (!isset($conn) || !$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection error']);
    exit;
}

$query = mysqli_query($conn, "SELECT id, student_id, full_name, email, mobile, status, created_at FROM students ORDER BY id DESC");

if (!$query) {
    echo json_encode(['success' => false, 'students' => []]);
    exit;
}

$students = [];
while ($row = mysqli_fetch_assoc($query)) {
    $students[] = [
        'id' => $row['student_id'] ?: ('STD' . $row['id']),
        'name' => $row['full_name'],
        'email' => $row['email'],
        'mobile' => $row['mobile'],
        'status' => $row['status'] ?: 'active',
        'createdAt' => date('d/m/Y', strtotime($row['created_at']))
    ];
}

echo json_encode(['success' => true, 'students' => $students]);
exit;
?>
