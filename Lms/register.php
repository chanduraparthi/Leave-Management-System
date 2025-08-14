<?php
// Enable errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
session_start();

// Database connection
include('db_connect.php'); // make sure this file connects to your DB correctly

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll_no    = $_POST['student_id']; // Use as roll_no in DB
    $fullname   = $_POST['name'];
    $email      = $_POST['email'];
    $password   = $_POST['password'];
    $course     = $_POST['course'];
    $year       = $_POST['year'];
    $section    = $_POST['section'];
    $username   = $_POST['username'];

    // Simple validation
    if (!empty($roll_no) && !empty($username) && !empty($password)) {
        $query = "INSERT INTO students (roll_no, fullname, email, password, course, year, section, username)
                  VALUES ('$roll_no', '$fullname', '$email', '$password', '$course', '$year', '$section', '$username')";

        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Registered successfully! Please login.'); window.location.href='login.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Student ID, Username, and Password are required.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
        body { font-family: Arial; background: #f1f1f1; padding: 40px; }
        form { background: #fff; padding: 20px; max-width: 500px; margin: auto; box-shadow: 0 0 10px #ccc; border-radius: 10px; }
        input, select { width: 100%; padding: 10px; margin: 8px 0; }
        input[type="submit"] { background: #4CAF50; color: white; border: none; cursor: pointer; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <form method="POST">
        <h2>Student Registration</h2>
        <input type="text" name="student_id" placeholder="Student ID" required>
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="course" placeholder="Course" required>
        <input type="text" name="year" placeholder="Year" required>
        <input type="text" name="section" placeholder="Section" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" value="Register">
    </form>
</body>
</html>
