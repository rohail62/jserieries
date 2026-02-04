<?php
include 'db.php';
$id = $_GET['id'];
$query = "DELETE FROM students where id=$id";
mysqli_query($conn, $query);
header("location:view.php");
?>
