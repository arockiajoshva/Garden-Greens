<?php
include 'db.php';

$id = $_GET['id'];

$p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT image FROM products WHERE id=$id"));
unlink("uploads/products/".$p['image']);

mysqli_query($conn,"DELETE FROM products WHERE id=$id");

header("Location: product.php");
?>
