<?php
include "admin/db.php";

// SQL query
$sql = "SELECT * FROM events";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2><?= $row['title']; ?></h2> <br>
    <h2><?= $row['title']; ?></h2> <br>
    
</body>
</html>