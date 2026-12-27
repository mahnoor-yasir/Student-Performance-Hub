<?php
session_start();
include_once 'db_connect.php';

// Check authentication
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Student') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['exam_id'])) {
    header("Location: student_dashboard.php");
    exit();
}

$exam_id = $_GET['exam_id'];
$student_id = $_SESSION['user_id'];
$result_details = [];

// Fetch result details
$stmt = $conn->prepare("
    SELECT r.*, e.exam_name, s.subject_name 
    FROM results r
    JOIN exams e ON r.exam_id = e.exam_id
    JOIN subjects s ON e.subject_id = s.subject_id
    WHERE r.exam_id = ? AND r.student_id = ?
");
$stmt->bind_param("ii", $exam_id, $student_id);
$stmt->execute();
$result = $stmt->get_result();
$result_details = $result->fetch_assoc();
$stmt->close();

if (!$result_details) {
    header("Location: student_dashboard.php");
    exit();
}

// Get total marks for the exam
$total_marks = 0;
$stmt = $conn->prepare("SELECT SUM(marks) AS total_marks FROM questions WHERE exam_id = ?");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$result = $stmt->get_result();
$marks_data = $result->fetch_assoc();
$total_marks = $marks_data['total_marks'] ?? 0;
$stmt->close();

$conn->close();

// Calculate percentage
$percentage = ($total_marks > 0) ? round(($result_details['score'] / $total_marks) * 100, 2) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Result</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="examresult.css">
   <link rel="stylesheet" href="exam-result-style.css">
    <style>
        .result-summary {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .result-grade {
            font-size: 3rem;
            font-weight: bold;
            color:rgb(57, 131, 69);
            margin: 20px 0;
        }
        
        .result-stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            width: 200px;
            box-shadow: 0 3px 5px rgba(0, 0, 0, 0.05);
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: #2c3e50;
            margin: 10px 0;
        }
        
        .stat-label {
            color: #6c757d;
        }
        
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }
        
        .action-btn {
            display: inline-block;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            text-align: center;
            transition: background-color 0.3s;
        }
        
        .action-btn.view-results {
            background: linear-gradient(135deg, #9b59b6, #8e44ad);
        }
        
        .action-btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Exam Result: <?php echo htmlspecialchars($result_details['exam_name']); ?></h1>
        <a href="student_dashboard.php" class="back-btn">Back to Dashboard</a>
    </div>

    <div class="container">
        <div class="result-summary">
            <h2>Subject: <?php echo htmlspecialchars($result_details['subject_name']); ?></h2>
            <div class="result-grade"><?php echo htmlspecialchars($result_details['grade']); ?></div>
            <h3>You scored <?php echo $result_details['score']; ?> out of <?php echo $total_marks; ?></h3>
        </div>
        
        <div class="result-stats">
            <div class="stat-card">
                <div class="stat-value"><?php echo $result_details['score']; ?></div>
                <div class="stat-label">Marks Obtained</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $total_marks; ?></div>
                <div class="stat-label">Total Marks</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $percentage; ?>%</div>
                <div class="stat-label">Percentage</div>
            </div>
        </div>
        
        <div class="result-details">
            <div class="result-item">
                <span class="label">Status:</span>
                <span class="value"><?php echo htmlspecialchars($result_details['status']); ?></span>
            </div>
            <div class="result-item">
                <span class="label">Submission Date:</span>
                <span class="value"><?php echo htmlspecialchars($result_details['submission_date']); ?></span>
            </div>
        </div>
        
        <div class="action-buttons">
            <a href="view_student_results.php" class="action-btn">View All Results</a>
            <a href="take_exam.php" class="action-btn view-results">Take Another Exam</a>
        </div>
    </div>
</body>
</html>
