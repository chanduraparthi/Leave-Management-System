<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Include database connection
include("db_connect.php");

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    echo "You are not logged in. Redirecting to login...";
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch student details from DB
$query = "SELECT * FROM students WHERE id = '$student_id'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) === 1) {
    $student = mysqli_fetch_assoc($result);
} else {
    die("<p style='color:red;'>❌ Student record not found. Please check login or database.</p>");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Profile</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #e3f2fd;
            font-family: Arial, sans-serif;
        }
        .profile-card {
            width: 400px;
            margin: 40px auto;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        .profile-card h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-card p {
            font-size: 16px;
            margin: 10px 0;
        }
        .profile-card strong {
            display: inline-block;
            width: 120px;
        }
        .back-btn {
            display: block;
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="profile-card">
        <h2>👤 Your Profile</h2>

        <p><strong>Student ID:</strong> <?php echo isset($student['id']) ? $student['id'] : 'N/A'; ?></p>
        <p><strong>Username:</strong> <?php echo isset($student['username']) ? htmlspecialchars($student['username']) : 'N/A'; ?></p>
        <p><strong>Full Name:</strong> <?php echo isset($student['fullname']) ? htmlspecialchars($student['fullname']) : 'N/A'; ?></p>

        <div class="back-btn">
            <a href="student_dashboard.php">← Back to Dashboard</a>
        </div>
    </div>

</body>
</html>
