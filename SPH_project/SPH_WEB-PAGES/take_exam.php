<?php
session_start();
include_once 'db_connect.php';

// Check authentication
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$message = '';
$available_exams = [];

// Fetch exams available for the student
$stmt = $conn->prepare("
    SELECT e.exam_id, e.exam_name, s.subject_name, e.exam_date 
    FROM exams e
    JOIN subjects s ON e.subject_id = s.subject_id
    WHERE e.exam_date >= CURDATE() 
    AND e.exam_id NOT IN (
        SELECT exam_id FROM results WHERE student_id = ?
    )
    ORDER BY e.exam_date ASC
");

if ($stmt) {
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $available_exams[] = $row;
    }
    $stmt->close();
} else {
    $message = "Error fetching available exams: " . $conn->error;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take an Exam</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="take-exam-style.css">
    <style>
        /* Add this to your existing CSS or create take-exam-style.css */
        .exam-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .exam-card {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 3px 5px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .exam-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .exam-card h3 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .exam-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            color: #6c757d;
        }
        
        .start-btn {
            display: inline-block;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            text-align: center;
            transition: background-color 0.3s;
        }
        
        .start-btn:hover {
            background: linear-gradient(135deg, #2980b9, #3498db);
        }
        
        .no-exams {
            text-align: center;
            padding: 30px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (Student)!</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="container">
        <h2>Available Exams</h2>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($available_exams)): ?>
            <div class="no-exams">
                <p>There are no exams available for you to take at the moment.</p>
                <p>Please check back later or contact your teacher.</p>
            </div>
        <?php else: ?>
            <div class="exam-grid">
                <?php foreach ($available_exams as $exam): ?>
                <div class="exam-card">
                    <h3><?php echo htmlspecialchars($exam['exam_name']); ?></h3>
                    <div class="exam-meta">
                        <div>Subject: <?php echo htmlspecialchars($exam['subject_name']); ?></div>
                        <div>Date: <?php echo htmlspecialchars($exam['exam_date']); ?></div>
                    </div>
                    <a href="start_exam.php?exam_id=<?php echo $exam['exam_id']; ?>" class="start-btn">Start Exam</a>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="back-link">
            <a href="student_dashboard.php">← Back to Dashboard</a>
        </div>
    </div>
</body>
</html>