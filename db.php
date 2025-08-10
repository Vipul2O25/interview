<?php

$localhost = "localhost";
$username = "root";
$password = "";

if(!@mysqli_connect($localhost, $username, $password)) {
    die("Connection failed: " . mysqli_connect_error());
    echo"your database is not connected";
}


?>