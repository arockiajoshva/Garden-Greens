<?php

session_start();

$conn = null;
require_once __DIR__ . '/includes/db.php';
if (!$conn) {
    die('Database connection is not available.');
}

$student_id =
$_SESSION['student_id'];

$course_id =
$_GET['course_id'];

mysqli_query(
    $conn,
    "INSERT INTO enrollments
    (
      student_id,
      course_id
    )
    VALUES
    (
      '$student_id',
      '$course_id'
    )"
);

header("Location: mycourses.php");