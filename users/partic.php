<?php
include "db.php";

$names = $_POST["names"];
$reg = $_POST["reg"];
$course = $_POST["course"];
$mob = $_POST["mob"];
$programs = $_POST["programs"];

$partids = "INSERT into partids (names, reg, course, mob, program) VALUES ('$names', '$reg', '$course', '$mob', '$program')";

mysqli_query($conn,$partids);

echo "Saved Successfully";
?>
