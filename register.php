<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (name, email, password)
            VALUES ('$name', '$email', '$password')";

    if(mysqli_query($conn, $sql)){
        echo "<script>
                alert('Registered Successfully');
                window.location.href='index.html';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>