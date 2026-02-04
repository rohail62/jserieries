<?php
include 'db.php';
$query = "Select * from students";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table</title>
</head>

<body>
    <h1>Successfully</h1>
    <a href="./signup.php"><h2>ADD</h2></a>
    <table border="1">
        <tr>

            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id']  ?> ">Edit</a>
                    <a href="delete.php?id=<?= $row['id'] ?>">Delete</a>
                    <a href=""></a>
                </td>
            </tr>
        <?php } ?>

    </table>
</body>

</html>