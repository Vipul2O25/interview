<?php 

include 'db.php';

$email = $_POST['email'];
$pass = $_POST['password'];
$confpass = $_POST['cnfpassword'];
$role = $_POST['role'];



if ($pass === $confpass) {
    if($email == "admin@gmail.com" && $pass == "admin" && $role == "admin") {
        header("Location: admin.php");

        exit();
    } else {
        header("Location: userdashboard.php");
        exit();
    }
} else {
    echo"Passwords do not match.";
}


?>