

<?php
session_start();
include_once 'db_connect.php'; // Include the database connection file

// Database connection details
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "Result_Management_System_SPH";

// Check if user is logged in and is an Admin
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Fetch Data for Admin Dashboard ---
$total_students = 0;
$total_teachers = 0;
$total_exams = 0;

// Count students
$stmt_students = $conn->prepare("SELECT COUNT(user_id) AS total FROM users WHERE role_id = (SELECT role_id FROM roles WHERE role_name = 'Student')");
if ($stmt_students) {
    $stmt_students->execute();
    $result = $stmt_students->get_result();
    $row = $result->fetch_assoc();
    $total_students = $row['total'];
    $stmt_students->close();
}

// Count teachers
$stmt_teachers = $conn->prepare("SELECT COUNT(user_id) AS total FROM users WHERE role_id = (SELECT role_id FROM roles WHERE role_name = 'Teacher')");
if ($stmt_teachers) {
    $stmt_teachers->execute();
    $result = $stmt_teachers->get_result();
    $row = $result->fetch_assoc();
    $total_teachers = $row['total'];
    $stmt_teachers->close();
}

// Count exams
$stmt_exams = $conn->prepare("SELECT COUNT(exam_id) AS total FROM exams");
if ($stmt_exams) {
    $stmt_exams->execute();
    $result = $stmt_exams->get_result();
    $row = $result->fetch_assoc();
    $total_exams = $row['total'];
    $stmt_exams->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
   
    <link rel="stylesheet" href="admin-dashboard-style.css">
</head>
<body>
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (Admin)!</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="container">
        <h2>System Overview</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Students</h3>
                <p><?php echo $total_students; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Teachers</h3>
                <p><?php echo $total_teachers; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Exams</h3>
                <p><?php echo $total_exams; ?></p>
            </div>
        </div>

        <h2>Management Links</h2>
        <div class="management-links">
            <a href="manage_users.php" class="management-link">Manage Users</a>
            <a href="manage_teachers.php" class="management-link">Manage Teachers</a>
            <a href="create_edit_exams.php" class="management-link">Create/Edit Exams</a>
            <a href="manage_exam_results.php" class="management-link">Manage Exam Results</a>
            <a href="system_settings.php" class="management-link">System Settings </a>

           <!-- <a href="view_all_results.php" class="quick-link">View All Student Results</a>-->



        </div>

    </div>
</body>
</html>