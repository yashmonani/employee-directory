<?php
$servername = "YOUR_RDS_ENDPOINT";
$username = "RDS_NAME";
$password = "YOUR_PASSWORD";
$dbname = "directory_db";

$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
$conn->query($sql);
$conn->select_db($dbname);

$table = "CREATE TABLE IF NOT EXISTS employees (
     id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
     name VARCHAR(30) NOT NULL,
     dept VARCHAR(30) NOT NULL,
     salary INT(10),
     image_url VARCHAR(255)
)";
$conn->query($table);
?>
