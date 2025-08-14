<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('db_connect.php');

// Check login session
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Leave History</title>
    <link rel="stylesheet" href="style.css"> <!-- Optional: style it -->
    <style>
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>📜 Leave History</h2>

    <table>
        <tr>
            <th>Leave Type</th>
            <th>From Date</th>
            <th>To Date</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Applied On</th>
        </tr>

        <?php
        $query = "SELECT * FROM leave_requests WHERE student_id = '$student_id' ORDER BY applied_on DESC";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['leave_type']) . "</td>";
                echo "<td>" . $row['from_date'] . "</td>";
                echo "<td>" . $row['to_date'] . "</td>";
                echo "<td>" . htmlspecialchars($row['reason']) . "</td>";
                echo "<td>" . $row['status'] . "</td>";
                echo "<td>" . $row['applied_on'] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No leave records found.</td></tr>";
        }
        ?>
    </table>

    <div style="text-align: center;">
        <a href="student_dashboard.php">← Back to Dashboard</a>
    </div>

</body>
</html>
