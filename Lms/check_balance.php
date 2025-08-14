<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('db_connect.php');

// Ensure student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Define leave limits
$leave_limits = [
    'Casual Leave' => 10,
    'Sick Leave' => 8,
    'Paid Leave' => 5,
    'Emergency Leave' => 3
];

// Initialize used leave count
$used_leaves = [
    'Casual Leave' => 0,
    'Sick Leave' => 0,
    'Paid Leave' => 0,
    'Emergency Leave' => 0
];

// Fetch approved leave records for this student
$query = "SELECT leave_type, DATEDIFF(to_date, from_date) + 1 AS days
          FROM leave_requests
          WHERE student_id = '$student_id' AND status = 'Approved'";

$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $type = $row['leave_type'];
    $days = (int)$row['days'];
    if (isset($used_leaves[$type])) {
        $used_leaves[$type] += $days;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Check Leave Balance</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table {
            width: 60%;
            margin: 30px auto;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
            text-align: center;
        }
        th {
            background-color: #eee;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

<h2>🧮 Leave Balance</h2>

<table>
    <tr>
        <th>Leave Type</th>
        <th>Total Allowed</th>
        <th>Used</th>
        <th>Remaining</th>
    </tr>

    <?php
    foreach ($leave_limits as $type => $limit) {
        $used = $used_leaves[$type];
        $remaining = max(0, $limit - $used);
        echo "<tr>
                <td>$type</td>
                <td>$limit</td>
                <td>$used</td>
                <td>$remaining</td>
              </tr>";
    }
    ?>
</table>

<div style="text-align: center;">
    <a href="student_dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>
