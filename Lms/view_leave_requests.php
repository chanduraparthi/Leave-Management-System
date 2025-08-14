<?php
session_start();
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_name'])) {
    header("Location: index.html");
    exit();
}
include("db_connect.php");

// Approve or Reject Leave
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action == "approve") {
        $status = "Approved";
    } elseif ($action == "reject") {
        $status = "Rejected";
    }

    $update = "UPDATE leave_requests SET status='$status' WHERE id=$id";
    mysqli_query($conn, $update);
}

// Fetch all leave requests
$sql = "SELECT lr.id, s.fullname, lr.leave_type, lr.from_date, lr.to_date, lr.reason, lr.status, lr.applied_on 
        FROM leave_requests lr
        JOIN students s ON lr.student_id = s.id
        ORDER BY lr.applied_on DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>View Leave Requests</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fb;
            padding: 20px;
        }
        h2 {
            color: #333;
            margin-bottom: 15px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        a.action-btn {
            padding: 5px 10px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .approve {
            background-color: green;
        }
        .reject {
            background-color: red;
        }
    </style>
</head>
<body>

<h2>📄 Leave Requests</h2>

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
        <th>Actions</th>
    </tr>
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['fullname']}</td>
                    <td>{$row['leave_type']}</td>
                    <td>{$row['from_date']}</td>
                    <td>{$row['to_date']}</td>
                    <td>{$row['reason']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['applied_on']}</td>
                    <td>
                        <a href='?action=approve&id={$row['id']}' class='action-btn approve'>Approve</a>
                        <a href='?action=reject&id={$row['id']}' class='action-btn reject'>Reject</a>
                    </td>
                </tr>";
        }
    } else {
        echo "<tr><td colspan='9'>No leave requests found</td></tr>";
    }
    ?>
</table>

</body>
</html>
