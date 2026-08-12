<?php

session_start();
include '../admin/db.php';

if(!isset($_SESSION['student_id']))
{
    header("Location: login.php");
    exit;
}

$courses =
mysqli_query(
    $conn,
    "SELECT * FROM courses"
);
?>