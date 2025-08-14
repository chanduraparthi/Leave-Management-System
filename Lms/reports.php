<?php
session_start();
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_name'])) {
    header("Location: index.html");
    exit();
}
include("db_connect.php");

// Total leaves by student
$total_leaves_sql = "
    SELECT s.fullname, lr.leave_type, COUNT(*) as total
    FROM leave_requests lr
    JOIN students s ON lr.student_id = s.id
    WHERE lr.status = 'Approved'
    GROUP BY s.fullname, lr.leave_type
    ORDER BY s.fullname ASC
";
$total_leaves_result = mysqli_query($conn, $total_leaves_sql);

// Full leave history
$history_sql = "
    SELECT lr.id, s.fullname, lr.leave_type, lr.from_date, lr.to_date, lr.reason, lr.status, lr.applied_on
    FROM leave_requests lr
    JOIN students s ON lr.student_id = s.id
    ORDER BY lr.applied_on DESC
";
$history_result = mysqli_query($conn, $history_sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Leave Reports</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7fb; padding: 20px; }
        h2 { color: #333; margin-top: 30px; }
        table { border-collapse: collapse; width: 100%; background: white; margin-top: 10px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>

<h2>📊 Leave Statistics</h2>
<table>
    <tr>
        <th>Student Name</th>
        <th>Leave Type</th>
        <th>Total Approved Leaves</th>
    </tr>
    <?php if (mysqli_num_rows($total_leaves_result) > 0) {
        while ($row = mysqli_fetch_assoc($total_leaves_result)) {
            echo "<tr>
                    <td>{$row['fullname']}</td>
                    <td>{$row['leave_type']}</td>
                    <td>{$row['total']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No approved leaves found</td></tr>";
    } ?>
</table>

<h2>📄 Full Leave History</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Student Name</th>
        <th>Leave Type</th>
        <th>From</th>
        <th>To</th>
        <th>Reason</th>
        <th>Status</th>
        <th>Applied On</th>
    </tr>
    <?php if (mysqli_num_rows($history_result) > 0) {
        while ($row = mysqli_fetch_assoc($history_result)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['fullname']}</td>
                    <td>{$row['leave_type']}</td>
                    <td>{$row['from_date']}</td>
                    <td>{$row['to_date']}</td>
                    <td>{$row['reason']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['applied_on']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='8'>No leave requests found</td></tr>";
    } ?>
</table>

</body>
</html>
