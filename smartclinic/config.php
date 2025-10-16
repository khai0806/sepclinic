<?php
$host = "localhost";
$user = "root";
$password = ""; // No password by default in XAMPP
$database = "smartclinic";

// Create connection
$connect = mysqli_connect($host, $user, $password, $database);

// Check connection
if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
