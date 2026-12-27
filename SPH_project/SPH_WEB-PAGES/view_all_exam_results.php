<?php
session_start();
include_once 'db_connect.php'; // Include the database connection file

// Check if user is logged in and is authorized (Admin or Exam Controller)
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true ||
    (!in_array($_SESSION['role'], ['Admin', 'Exam Controller']))) {
    header("Location: login.php");
    exit();
}

$message = '';
$all_results = [];

// Fetch all results, joining with users (for student name) and exams (for exam name)
$stmt = $conn->prepare(" SELECT r.result_id, u.username AS student_name, e.exam_name, r.marks, r.status, r.grade
                        FROM results r
                        JOIN users u ON r.student_id = u.user_id
                        JOIN exams e ON r.exam_id = e.exam_id
                        ORDER BY r.grade DESC");
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $all_results[] = $row;
    }
    $stmt->close();
} else {
    $message = "Error fetching all exam results: " . $conn->error;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Exam Results</title>
    <link rel="stylesheet" href="style.css">                         <link rel="stylesheet" href="view-all-exam-results-style.css"> </head>
<body>
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo htmlspecialchars($_SESSION['role']); ?>)!</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="container">
        <h2>All Exam Results</h2>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($all_results)): ?>
            <p>No exam results have been submitted yet.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Result ID</th>
                        <th>Student Name</th>
                        <th>Exam Name</th>
                        <th>Marks</th>
                        <th>Status</th>
                        <th>Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_results as $res): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($res['result_id']); ?></td>
                        <td><?php echo htmlspecialchars($res['student_name']); ?></td>
                        <td><?php echo htmlspecialchars($res['exam_name']); ?></td>
                        <td><?php echo htmlspecialchars($res['marks']); ?></td>
                        <td><?php echo htmlspecialchars($res['status']); ?></td>
                        <td><?php echo htmlspecialchars($res['grade']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="back-link">
            <a href="exam_controller_dashboard.php">← Back to Exam Dashboard</a>
        </div>
    </div>
</body>
</html>