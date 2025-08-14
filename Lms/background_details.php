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

// Fetch existing details
$sql = "SELECT * FROM background_details WHERE student_id = '$student_id'";
$result = mysqli_query($conn, $sql);
$details = mysqli_fetch_assoc($result);

// Save/Update details
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $contact_no = mysqli_real_escape_string($conn, $_POST['contact_no']);
    $parent_name = mysqli_real_escape_string($conn, $_POST['parent_name']);
    $parent_contact = mysqli_real_escape_string($conn, $_POST['parent_contact']);
    $previous_school = mysqli_real_escape_string($conn, $_POST['previous_school']);
    $hobbies = mysqli_real_escape_string($conn, $_POST['hobbies']);
    $achievements = mysqli_real_escape_string($conn, $_POST['achievements']);

    if ($details) {
        // Update
        $sql = "UPDATE background_details SET dob='$dob', address='$address', contact_no='$contact_no',
                parent_name='$parent_name', parent_contact='$parent_contact', previous_school='$previous_school',
                hobbies='$hobbies', achievements='$achievements' WHERE student_id='$student_id'";
    } else {
        // Insert
        $sql = "INSERT INTO background_details 
                (student_id, dob, address, contact_no, parent_name, parent_contact, previous_school, hobbies, achievements)
                VALUES ('$student_id', '$dob', '$address', '$contact_no', '$parent_name', '$parent_contact', 
                '$previous_school', '$hobbies', '$achievements')";
    }

    if (mysqli_query($conn, $sql)) {
        $success = "✅ Background details saved successfully.";
    } else {
        $error = "❌ Database error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Background Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Background Details</h2>
<p>Welcome, <b><?php echo htmlspecialchars($student_name); ?></b></p>

<?php
if (!empty($success)) echo "<p style='color: green;'>$success</p>";
if (!empty($error)) echo "<p style='color: red;'>$error</p>";
?>

<form method="POST">
    <label>Date of Birth:</label>
    <input type="date" name="dob" value="<?php echo $details['dob'] ?? ''; ?>">

    <label>Address:</label>
    <textarea name="address"><?php echo $details['address'] ?? ''; ?></textarea>

    <label>Contact No:</label>
    <input type="text" name="contact_no" value="<?php echo $details['contact_no'] ?? ''; ?>">

    <label>Parent Name:</label>
    <input type="text" name="parent_name" value="<?php echo $details['parent_name'] ?? ''; ?>">

    <label>Parent Contact No:</label>
    <input type="text" name="parent_contact" value="<?php echo $details['parent_contact'] ?? ''; ?>">

    <label>Previous School:</label>
    <input type="text" name="previous_school" value="<?php echo $details['previous_school'] ?? ''; ?>">

    <label>Hobbies:</label>
    <textarea name="hobbies"><?php echo $details['hobbies'] ?? ''; ?></textarea>

    <label>Achievements:</label>
    <textarea name="achievements"><?php echo $details['achievements'] ?? ''; ?></textarea>

    <input type="submit" value="Save Details">
</form>

<br><a href="student_dashboard.php">← Back to Dashboard</a>
</body>
</html>
