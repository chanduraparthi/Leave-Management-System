<?php
session_start();
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_name'])) {
    header("Location: index.html");
    exit();
}
include("db_connect.php");

// Table creation if not exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS leave_limits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    leave_type VARCHAR(50) UNIQUE,
    limit_days INT
)");

// Default leave types
$default_limits = [
    'Casual Leave' => 10,
    'Sick Leave' => 8,
    'Paid Leave' => 5,
    'Emergency Leave' => 3
];

// Insert defaults if table is empty
$check = mysqli_query($conn, "SELECT COUNT(*) as count FROM leave_limits");
$count_row = mysqli_fetch_assoc($check);
if ($count_row['count'] == 0) {
    foreach ($default_limits as $type => $limit) {
        mysqli_query($conn, "INSERT INTO leave_limits (leave_type, limit_days) VALUES ('$type', $limit)");
    }
}

// Update limits
if (isset($_POST['update_limits'])) {
    foreach ($_POST['limit'] as $type => $days) {
        $days = intval($days);
        mysqli_query($conn, "UPDATE leave_limits SET limit_days=$days WHERE leave_type='$type'");
    }
    echo "<script>alert('Leave limits updated successfully!'); window.location.href='leave_limits.php';</script>";
    exit();
}

// Fetch limits
$result = mysqli_query($conn, "SELECT * FROM leave_limits ORDER BY leave_type ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Leave Limits</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7fb; padding: 20px; }
        h2 { color: #333; }
        table { border-collapse: collapse; width: 100%; background: white; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        input[type=number] { width: 70px; padding: 5px; text-align: center; }
        input[type=submit] { background-color: #007bff; color: white; border: none; padding: 8px 12px; cursor: pointer; }
    </style>
</head>
<body>

<h2>⚙ Manage Leave Limits</h2>

<form method="POST">
<table>
    <tr>
        <th>Leave Type</th>
        <th>Limit (Days)</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['leave_type'] ?></td>
        <td><input type="number" name="limit[<?= $row['leave_type'] ?>]" value="<?= $row['limit_days'] ?>" min="0"></td>
    </tr>
    <?php } ?>
</table>
<br>
<input type="submit" name="update_limits" value="Update Limits">
</form>

</body>
</html>
