<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];
$area = $_POST['area'];
$status = $_POST['status'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

if($image){
    move_uploaded_file($tmp, "uploads/".$image);
}

$sql = "INSERT INTO submissions (user_id, area_name, status, image)
VALUES ('$user_id', '$area', '$status', '$image')";

if(mysqli_query($conn, $sql)){
    header("Location: dashboard_user.php");
} else {
    echo "Error";
}
?>