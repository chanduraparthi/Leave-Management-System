<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "lms"; // ✅ Make sure this matches your actual database name

$conn = mysqli_connect($host, $user, $password, $database);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
