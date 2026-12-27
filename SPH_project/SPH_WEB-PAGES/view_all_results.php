<?php
session_start();
include_once 'db_connect.php'; // Ensure this has $conn

// Only allow access if user is Admin or Exam Controller
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || 
    ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'Exam_Controller')) {
    header("Location: login.php");
    exit();
}

$message = '';
$all_results = [];

$sql = "SELECT 
            r.result_id, 
            r.score, 
            r.status, 
            r.submission_date, 
            e.exam_name, 
            e.exam_date, 
            s.username AS student_name
        FROM results r
        JOIN exams e ON r.exam_id = e.exam_id
        JOIN users s ON r.student_id = s.user_id
        ORDER BY r.submission_date DESC";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $all_results[] = $row;
    }
} else {
    $message = "No results available or query failed.";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Exam Results</title>
    <link rel="stylesheet" href="view-student-results-style.css">
</head>
<body>
    <div class="header">
        <h1>All Student Results (<?php echo htmlspecialchars($_SESSION['role']); ?>)</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="container">
        <h2>Exam Results Overview</h2>

        <?php if (!empty($message)): ?>
            <div class="message error"><?php echo $message; ?></div>
        <?php elseif (empty($all_results)): ?>
            <p>No results found.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Exam Name</th>
                        <th>Exam Date</th>
                        <th>Score</th>
                        <th>Status</th>
                        <th>Submission Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_results as $result): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($result['student_name']); ?></td>
                        <td><?php echo htmlspecialchars($result['exam_name']); ?></td>
                        <td><?php echo htmlspecialchars($result['exam_date']); ?></td>
                        <td><?php echo htmlspecialchars($result['score']); ?></td>
                        <td><?php echo htmlspecialchars($result['status']); ?></td>
                        <td><?php echo htmlspecialchars($result['submission_date']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="back-link">
            <a href="<?php echo $_SESSION['role'] === 'Admin' ? 'admin_dashboard.php' : 'exam_controller_dashboard.php'; ?>">
                ← Back to Dashboard
            </a>
        </div>
    </div>
</body>
</html>
