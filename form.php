<?php
include 'db.php';
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$pattern = '/^[a-z A-Z]{5,10}$/';
$patternE = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';
$passwordP = '/^[0-9]{5,10}$/';
if (!preg_match($pattern, $name)) {
    echo "Invalid Name";
} else if (!preg_match($patternE, $email)) {
    echo "Invalid Email";
} else if (!preg_match($passwordP, $password)) {
    echo "Invalid Password";
    exit();
} else {
     $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $query = "INSERT INTO STUDENTS (name,email,password) VALUES ('$name','$email','$hashedPassword')";
    $result = mysqli_query($conn, $query);
    header("location:view.php");
}
