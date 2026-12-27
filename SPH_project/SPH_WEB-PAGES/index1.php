<?php
session_start();
include_once 'db_connect.php'; // Ensure this path is correct

// If user is not logged in, redirect to login page
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// User is logged in, redirect based on their role
$user_role = $_SESSION['role'] ?? '';

switch ($user_role) {
    case 'Admin':
        header("Location: admin_dashboard.php");
        exit();
    case 'Teacher':
        header("Location: teacher_dashboard.php");
        exit();
    case 'Student':
        header("Location: student_dashboard.php");
        exit();
    case 'Exam Controller':
        header("Location: exam_controller_dashboard.php");
        exit();
    default:
        // If role is not recognized or missing, log out and redirect to login
        session_unset();
        session_destroy();
        header("Location: login.php?error=unknown_role");
        exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Redirecting...</title>
    <link rel="stylesheet" href="dashboard_styles.css">
</head>
<body>
    <div class="loading-container">
        <p>Redirecting to your dashboard...</p>
        <div class="spinner"></div>
    </div>
</body>
</html>