<?php
session_start();
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_name'])) {
    header("Location: index.html");
    exit();
}
$admin_name = $_SESSION['admin_name'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #eef2f7;
        }
        header {
            background-color: #007bff;
            color: white;
            padding: 15px 20px;
            font-size: 20px;
        }
        nav {
            background-color: #0056b3;
            padding: 10px;
        }
        nav a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: inline-block;
        }
        nav a:hover {
            background-color: #003f7f;
            border-radius: 5px;
        }
        iframe {
            width: 100%;
            height: calc(100vh - 100px);
            border: none;
            background: white;
        }
    </style>
</head>
<body>

<header>
    Welcome, Admin <?= htmlspecialchars($admin_name) ?> 👋
</header>

<nav>
    <a href="view_leave_requests.php" target="contentFrame">📄 View Leave Requests</a>
    <a href="manage_students.php" target="contentFrame">👨‍🎓 Manage Students</a>
    <a href="leave_limits.php" target="contentFrame">⚙ Leave Limits</a>
    <a href="reports.php" target="contentFrame">📊 Reports</a>
    <a href="logout.php">🚪 Logout</a>
</nav>

<iframe name="contentFrame" src="view_leave_requests.php"></iframe>

</body>
</html>



