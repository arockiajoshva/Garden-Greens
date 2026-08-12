<?php

session_start();

include '../admin/db.php';
$conn = null;
require_once __DIR__ . '/includes/db.php';
if (!$conn) {
    die('Database connection is not available.');
}

$student_id =
$_SESSION['student_id'];

$sql = "
SELECT courses.*
FROM courses

INNER JOIN enrollments
ON courses.id =
enrollments.course_id

WHERE enrollments.student_id =
'$student_id'
";

$result =
mysqli_query($conn,$sql);
?>