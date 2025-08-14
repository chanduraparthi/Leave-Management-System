<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("db_connect.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Check if email exists
    $result = mysqli_query($conn, "SELECT * FROM students WHERE email='$email'");
    if (mysqli_num_rows($result) > 0) {
        $token = bin2hex(random_bytes(32)); // Secure token
        $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // Store token in DB
        mysqli_query($conn, "UPDATE students SET reset_token='$token', reset_token_expiry='$expiry' WHERE email='$email'");

        $resetLink = "http://localhost/Lms/reset_password_form.php?token=" . $token;

        // For now, just show the link (in real app, send via email)
        $message = "✅ Password reset link: <a href='$resetLink'>$resetLink</a>";
    } else {
        $message = "❌ No account found with that email.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Reset Password</h2>
<?php if ($message) echo "<p>$message</p>"; ?>
<form method="POST">
    <label>Enter your registered email:</label>
    <input type="email" name="email" required>
    <input type="submit" value="Send Reset Link">
</form>
<p><a href="index.html">← Back to Login</a></p>
</body>
</html>
