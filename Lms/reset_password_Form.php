<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("db_connect.php");

$message = "";

if (!isset($_GET['token'])) {
    die("❌ Invalid token.");
}

$token = mysqli_real_escape_string($conn, $_GET['token']);

// Check if token exists and is not expired
$result = mysqli_query($conn, "SELECT * FROM students WHERE reset_token='$token' AND reset_token_expiry > NOW()");
if (mysqli_num_rows($result) == 0) {
    die("❌ Invalid or expired token.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    mysqli_query($conn, "UPDATE students SET password='$password', reset_token=NULL, reset_token_expiry=NULL WHERE reset_token='$token'");
    $message = "✅ Password has been reset successfully. <a href='index.html'>Login here</a>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Set New Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Set a New Password</h2>
<?php if ($message) echo "<p>$message</p>"; ?>
<form method="POST">
    <label>New Password:</label>
    <input type="password" name="password" required>
    <input type="submit" value="Reset Password">
</form>
</body>
</html>
