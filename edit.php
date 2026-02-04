<?php
include 'db.php';
$id = $_GET['id'];
$query = "SELECT * FROM students where id=$id";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Form</title>
</head>

<body>
    <h2>Edit</h2>
    <form action="update.php?id=<?= $id ?>" method="post" onsubmit="return signUp();">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required value="<?= $data['name'] ?>">
        <br>
        <br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required value="<?= $data['email'] ?>">
        <br>
        <br>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <br>
        <br>
        <input type="submit" value="Update">
    </form>


    <script src="./signup.js"></script>
</body>

</html>