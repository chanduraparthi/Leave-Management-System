<?php
$host = "localhost";
$user = "root";
$password = "";  // Default password is empty in XAMPP
$database = "lms"; // Use your actual database name

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
