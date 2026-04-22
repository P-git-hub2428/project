<?php
session_start();
include 'db.php';

$role = $_POST['role'];
$email = $_POST['email'];
$password = $_POST['password'];

if($role == "user"){
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
    
    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $row['id'];
        header("Location: dashboard_user.php");
    } else {
        echo "Invalid user login";
    }

} else {
    $result = mysqli_query($conn, "SELECT * FROM admin WHERE username='$email' AND password='$password'");
    
    if(mysqli_num_rows($result) > 0){
        header("Location: dashboard_admin.php");
    } else {
        echo "Invalid admin login";
    }
}
?>