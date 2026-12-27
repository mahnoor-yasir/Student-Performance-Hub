<?php
session_start();
include_once 'db_connect.php';

// Check if the user is logged in and is a Student
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id']; // Using user_id from session for students

// Get all exams linked to the student's assigned subjects
$query = "SELECT e.exam_id, e.exam_name, e.exam_date, s.subject_name
          FROM exams e
          JOIN subjects s ON e.subject_id = s.subject_id
          WHERE e.subject_id IN (
              SELECT subject_id FROM student_classes WHERE student_id = ?
          )";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>
       
       <link rel="stylesheet" href="available_exams.css">
    
   
    <title>Available Exams</title>
</head>
<body>
    <h2>Available Exams</h2>
    <?php if ($result->num_rows > 0): ?>
        <ul>
            <?php while ($row = $result->fetch_assoc()): ?>
                <li>
                    <strong><?php echo htmlspecialchars($row['exam_name']); ?></strong>
                    (<?php echo htmlspecialchars($row['subject_name']); ?>) - 
                    Date: <?php echo htmlspecialchars($row['exam_date']); ?><br>
                    <a href="start_exam1.php?exam_id=<?php echo $row['exam_id']; ?>">Take Exam</a>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>No available exams. Please check back later.</p>
    <?php endif; ?>
</body>
</html>
