<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("db_connect.php");
if (!isset($_SESSION['student_id']) || !isset($_SESSION['student_name'])) {
    echo "<script>alert('Session expired. Please log in again.'); window.location.href='login.php';</script>";
    exit();
}
$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];
$success = $error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['apply_leave'])) {
    $leave_type = mysqli_real_escape_string($conn, $_POST['leave_type']);
    $from_date  = mysqli_real_escape_string($conn, $_POST['from_date']);
    $to_date    = mysqli_real_escape_string($conn, $_POST['to_date']);
    $reason     = mysqli_real_escape_string($conn, $_POST['reason']);
    if (strtotime($to_date) < strtotime($from_date)) {
        $error = "❌ 'To Date' cannot be earlier than 'From Date'.";
    } else {
        $sql = "INSERT INTO leave_requests (student_id, leave_type, from_date, to_date, reason)
                VALUES ('$student_id', '$leave_type', '$from_date', '$to_date', '$reason')";
        if (mysqli_query($conn, $sql)) {
            $success = "✅ Leave request submitted successfully.";
        } else {
            $error = "❌ Database error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Apply for Leave</title>
    <link rel="stylesheet" href="style.css">
    </head>
<body>
    <h2>Apply for Leave</h2>
    <p>Welcome, <b><?php echo htmlspecialchars($student_name); ?></b></p>
    <?php
    if (!empty($success)) echo "<p style='color: green;'>$success</p>";
    if (!empty($error)) echo "<p style='color: red;'>$error</p>";
    ?>
    <form method="POST" action="">
        <label><b>Leave Type:</b></label>
        <select name="leave_type" required>
            <option value="">-- Select --</option>
            <option value="Casual Leave">Casual Leave</option>
            <option value="Sick Leave">Sick Leave</option>
            <option value="Paid Leave">Paid Leave</option>
            <option value="Emergency Leave">Emergency Leave</option>
        </select>
        <label><b>From Date:</b></label>
        <input type="date" name="from_date" required>
        <label><b>To Date:</b></label>
        <input type="date" name="to_date" required>
        <label><b>Reason:</b></label>
        <textarea name="reason" rows="4" required></textarea>
        <input type="submit" name="apply_leave" value="Apply Leave">
    </form>
    <br><a href="student_dashboard.php">← Back to Dashboard</a>

</body>
</html>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef5ff;
            text-align: center;
            padding: 40px;
        }
        form {
            display: inline-block;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
        }
        input[type="submit"] {
            background-color: #007BFF;
            color: white;
            border: none;
            cursor: pointer;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            color: #007BFF;
            text-decoration: none;
        }
        h2 {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <h2>Apply for Leave</h2>
    <p>Welcome, <b><?php echo htmlspecialchars($student_name); ?></b></p>

    <?php
    if (!empty($success)) echo "<p style='color: green;'>$success</p>";
    if (!empty($error)) echo "<p style='color: red;'>$error</p>";
    ?>

    <form method="POST" action="">
        <label><b>Leave Type:</b></label>
        <select name="leave_type" required>
            <option value="">-- Select --</option>
            <option value="Casual Leave">Casual Leave</option>
            <option value="Sick Leave">Sick Leave</option>
            <option value="Paid Leave">Paid Leave</option>
            <option value="Emergency Leave">Emergency Leave</option>
        </select>

        <label><b>From Date:</b></label>
        <input type="date" name="from_date" required>

        <label><b>To Date:</b></label>
        <input type="date" name="to_date" required>

        <label><b>Reason:</b></label>
        <textarea name="reason" rows="4" required></textarea>

        <input type="submit" name="apply_leave" value="Apply Leave">
    </form>

    <br><a href="student_dashboard.php">← Back to Dashboard</a>

</body>
</html>
