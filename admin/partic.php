<?php
    
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

$uids = $_POST["uids"];
$names = $_POST["names"];
$reg = $_POST["reg"];
$course = $_POST["course"];
$mob = $_POST["mob"];
$programs = $_POST["programs"];

$programs = isset($_POST["programs"]) && is_array($_POST["programs"]) 
    ? implode(',', $_POST["programs"]) 
    : '';

$partids = "INSERT into partids (uids, names, reg, course, mob, programs) VALUES ('$uids', '$names', '$reg', '$course', '$mob', '$programs')";

mysqli_query($conn,$partids);

echo "Saved Successfully";
?>
