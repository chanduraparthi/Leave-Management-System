<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

include("db_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);
    $role     = $_POST["role"];

    if ($role === "student") {
        $query = "SELECT * FROM students WHERE username='$username' AND password='$password'";
        $redirect = "student_dashboard.php";
    } elseif ($role === "admin") {
        $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
        $redirect = "admin_dashboard.php";
    } else {
        echo "<script>alert('Invalid role selected'); window.location.href='index.html';</script>";
        exit();
    }

    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Database query failed: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if ($role == "student") {
            $_SESSION['student_id'] = $row['id'];
            $_SESSION['student_name'] = $row['fullname'];
            $_SESSION['role'] = 'student';
        } elseif ($role == "admin") {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_name'] = $row['fullname'];
            $_SESSION['role'] = 'admin';
        }

        header("Location: $redirect");
        exit();
    } else {
        echo "<script>alert('Invalid credentials'); window.location.href='index.html';</script>";
    }
}
?>

