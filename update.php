<?php
include 'db.php';
$id = $_GET['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$hash = password_hash($password, PASSWORD_DEFAULT);
$query = "UPDATE students SET name='$name',email='$email',password='$hash' where id=$id";
mysqli_query($conn, $query);
header("location:view.php");
