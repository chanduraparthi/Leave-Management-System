<?php
session_start();
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_name'])) {
    header("Location: index.html");
    exit();
}
include("db_connect.php");

// Delete student
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM students WHERE id=$id");
    header("Location: manage_students.php");
    exit();
}

// Add student
if (isset($_POST['add_student'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    mysqli_query($conn, "INSERT INTO students (fullname, username, password) VALUES ('$fullname', '$username', '$password')");
    header("Location: manage_students.php");
    exit();
}

// Edit student
if (isset($_POST['edit_student'])) {
    $id = intval($_POST['id']);
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    mysqli_query($conn, "UPDATE students SET fullname='$fullname', username='$username', password='$password' WHERE id=$id");
    header("Location: manage_students.php");
    exit();
}

// Fetch all students
$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Students</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7fb; padding: 20px; }
        h2 { color: #333; }
        table { border-collapse: collapse; width: 100%; background: white; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        form { margin-top: 20px; background: white; padding: 15px; border-radius: 8px; }
        input[type=text], input[type=password] { width: 100%; padding: 8px; margin: 5px 0; }
        input[type=submit] { background-color: #007bff; color: white; border: none; padding: 8px 12px; cursor: pointer; }
        a.action-btn { padding: 5px 10px; color: white; text-decoration: none; border-radius: 4px; }
        .edit { background-color: orange; }
        .delete { background-color: red; }
    </style>
</head>
<body>

<h2>👨‍🎓 Manage Students</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Username</th>
        <th>Password</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['fullname'] ?></td>
        <td><?= $row['username'] ?></td>
        <td><?= $row['password'] ?></td>
        <td>
            <a href="?edit=<?= $row['id'] ?>" class="action-btn edit">Edit</a>
            <a href="?delete=<?= $row['id'] ?>" class="action-btn delete" onclick="return confirm('Delete this student?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

<!-- Add Student Form -->
<h3>Add New Student</h3>
<form method="POST">
    <input type="text" name="fullname" placeholder="Full Name" required>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="submit" name="add_student" value="Add Student">
</form>

<!-- Edit Student Form -->
<?php
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $edit_result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
    $student = mysqli_fetch_assoc($edit_result);
?>
<h3>Edit Student</h3>
<form method="POST">
    <input type="hidden" name="id" value="<?= $student['id'] ?>">
    <input type="text" name="fullname" value="<?= $student['fullname'] ?>" required>
    <input type="text" name="username" value="<?= $student['username'] ?>" required>
    <input type="password" name="password" value="<?= $student['password'] ?>" required>
    <input type="submit" name="edit_student" value="Update Student">
</form>
<?php } ?>

</body>
</html>
