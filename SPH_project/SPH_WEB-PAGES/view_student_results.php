<?php
session_start();
include_once 'db_connect.php';

// Check if user is logged in and is a Student
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$student_results = [];
$message = '';

// Fetch student's results with available information
$stmt_results = $conn->prepare("
    SELECT
        r.result_id,
        r.marks,
        r.grade,
        r.status,
        r.score,
        r.submission_date,
        e.exam_name,
        s.subject_name
    FROM
        results r
    JOIN
        exams e ON r.exam_id = e.exam_id
    JOIN
        subjects s ON r.subject_id = s.subject_id
    WHERE
        r.student_id = ?
    ORDER BY
        r.submission_date DESC
");

if ($stmt_results) {
    $stmt_results->bind_param("i", $student_id);
    $stmt_results->execute();
    $result = $stmt_results->get_result();
    while ($row = $result->fetch_assoc()) {
        $student_results[] = $row;
    }
    $stmt_results->close();
} else {
    $message = "Error fetching your results: " . $conn->error;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Exam Results</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="view-student-results-style.css">
</head>
<body>
<div class="header">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (Student)!</h1>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="container">
    <h2>Your Exam Results</h2>

    <?php if (!empty($message)): ?>
        <div class="message <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <?php if (empty($student_results)): ?>
        <p>No results available for you yet. Please check back later or contact your teacher.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Exam</th>
                    <th>Marks</th>
                    <th>Grade</th>
                    <th>Score</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($student_results as $result): ?>
                <tr>
                    <td><?php echo htmlspecialchars($result['subject_name'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($result['exam_name'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($result['marks'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($result['grade'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($result['score'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($result['status'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($result['submission_date'] ?? 'N/A'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="back-link">
        <a href="student_dashboard.php">← Back to Dashboard</a>
    </div>
</div>
</body>
</html>