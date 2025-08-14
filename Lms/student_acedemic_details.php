<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("db_connect.php");

// Fallback role detection if role not set
if (!isset($_SESSION['role'])) {
    if (isset($_SESSION['student_id'])) {
        $_SESSION['role'] = 'student';
    } elseif (isset($_SESSION['admin_id'])) {
        $_SESSION['role'] = 'admin';
    } else {
        echo "<script>alert('Please log in first.'); window.location.href='login.php';</script>";
        exit();
    }
}

$role = $_SESSION['role'];
$student_id = $_SESSION['student_id'] ?? null;
$student_name = $_SESSION['student_name'] ?? '';
$msg = "";

/* --- ADMIN: Add or Update Marks --- */
if ($role === 'admin' && $_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id_input = mysqli_real_escape_string($conn, $_POST['student_id']);
    $subject_name = mysqli_real_escape_string($conn, $_POST['subject_name']);
    $mid_marks = mysqli_real_escape_string($conn, $_POST['mid_marks']);
    $semester_marks = mysqli_real_escape_string($conn, $_POST['semester_marks']);

    // Check if record exists
    $check = mysqli_query($conn, "SELECT * FROM student_academic_details 
                                  WHERE student_id='$student_id_input' AND subject_name='$subject_name'");
    if ($check && mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "UPDATE student_academic_details 
                             SET mid_marks='$mid_marks', semester_marks='$semester_marks'
                             WHERE student_id='$student_id_input' AND subject_name='$subject_name'");
        $msg = "✅ Marks updated successfully!";
    } else {
        mysqli_query($conn, "INSERT INTO student_academic_details (student_id, subject_name, mid_marks, semester_marks)
                             VALUES ('$student_id_input', '$subject_name', '$mid_marks', '$semester_marks')");
        $msg = "✅ Marks added successfully!";
    }
}

/* --- Fetch Data --- */
if ($role === 'student') {
    $result = mysqli_query($conn, "SELECT * FROM student_academic_details WHERE student_id='$student_id'");
} else {
    $result = mysqli_query($conn, "SELECT s.fullname, a.* 
                                   FROM student_academic_details a
                                   JOIN students s ON a.student_id = s.id
                                   ORDER BY s.fullname, a.subject_name");
}

// Handle query errors
if (!$result) {
    die("Database query failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Academic Details</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { border-collapse: collapse; width: 90%; margin: auto; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background-color: #007BFF; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .success { color: green; text-align: center; }
        form { width: 60%; margin: auto; background: white; padding: 20px; border-radius: 8px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="number"], input[type="text"] { width: 100%; padding: 8px; }
        input[type="submit"] { background: #007BFF; color: white; padding: 10px 15px; border: none; cursor: pointer; margin-top: 15px; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Student Academic Details</h2>
<?php if (!empty($msg)) echo "<p class='success'>$msg</p>"; ?>

<?php if ($role === 'admin'): ?>
<!-- Admin Form to Add/Update Marks -->
<form method="POST">
    <label>Student ID:</label>
    <input type="number" name="student_id" required>

    <label>Subject Name:</label>
    <input type="text" name="subject_name" required>

    <label>Mid Marks:</label>
    <input type="number" name="mid_marks" min="0" max="50" required>

    <label>Semester Marks:</label>
    <input type="number" name="semester_marks" min="0" max="100" required>

    <input type="submit" value="Save Marks">
</form>
<br>
<?php endif; ?>

<!-- Display Marks -->
<table>
    <tr>
        <?php if ($role === 'admin') echo "<th>Student Name</th>"; ?>
        <th>Subject</th>
        <th>Mid Marks</th>
        <th>Semester Marks</th>
    </tr>
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            if ($role === 'admin') echo "<td>".htmlspecialchars($row['fullname'])."</td>";
            echo "<td>".htmlspecialchars($row['subject_name'])."</td>
                  <td>".htmlspecialchars($row['mid_marks'])."</td>
                  <td>".htmlspecialchars($row['semester_marks'])."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='".($role === 'admin' ? 4 : 3)."'>No records found.</td></tr>";
    }
    ?>
</table>

<br><p style="text-align:center;">
    <a href="<?php echo $role === 'student' ? 'student_dashboard.php' : 'admin_dashboard.php'; ?>">← Back to Dashboard</a>
</p>

</body>
</html>
