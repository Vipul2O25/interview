<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "interview";

$conn = mysqli_connect($host, $user, $pass);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $dbname");
mysqli_select_db($conn, $dbname);

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    pass VARCHAR(100),
    role ENUM('admin', 'user') DEFAULT 'user'
)");

mysqli_query($conn, "INSERT INTO users (name, email , pass , role) VALUES ('Vipul', 'vipul@example.com' , '1234' , 'user')");
mysqli_query($conn, "INSERT INTO users (name, email , pass , role) VALUES ('Admin', 'admin@gmail.com' , 'admin' , 'admin')");
mysqli_query($conn, "INSERT INTO users (name, email , pass , role) VALUES ('User', 'alpu@gmail.com' , 'alpa' , 'user')");



mysqli_close($conn);
?>
