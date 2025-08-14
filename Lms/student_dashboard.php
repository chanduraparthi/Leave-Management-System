<?php
session_start();

// Check if student is logged in
if (!isset($_SESSION['student_id']) || !isset($_SESSION['student_name'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  </head>


</body>
</html>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #74ebd5, #ACB6E5);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .dashboard {
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
      text-align: center;
      width: 400px;
    }

    .dashboard h1 {
      font-size: 24px;
      margin-bottom: 20px;
      color: #333;
    }

    .btn-container {
      display: flex;
      flex-direction: column;
      gap: 15px;
      margin-bottom: 20px;
    }

    .btn {
      background-color: #007bff;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      text-decoration: none;
      transition: background-color 0.3s;
    }

    .btn:hover {
      background-color: #0056b3;
    }

    .footer {
      font-size: 14px;
      color: #666;
    }

    .footer a {
      color: red;
      text-decoration: none;
    }

    .footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="dashboard">
    <h1>🎓 Welcome, <?php echo htmlspecialchars($_SESSION['student_name']); ?></h1>

    <div class="btn-container">
      <a href="apply_leave.php" class="btn">Apply for Leave</a>
      <a href="view_status.php" class="btn">View Leave Status</a>
      <a href="check_balance.php" class="btn">Check Leave Balance</a>
      <a href="view_profile.php" class="btn">View Profile</a>
      <a href="background_details.php" class="btn">Edit Background Details</a>
      <a href="view_leave_history.php" class="btn">View Leave History</a>
      <a href="student_acedemic_details.php" class="btn">Acedemic Details</a>
      <a href="reset_password.php" class="btn">Reset Password</a>
    </div>

    <div class="footer">
      <p><a href="logout.php">Logout</a></p>
    </div>
  </div>

</body>
</html>