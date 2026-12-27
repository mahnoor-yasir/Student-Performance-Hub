<?php
session_start();
include_once 'db_connect.php'; // Include the database connection file

// Database connection details
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "Result_Management_System_SPH";

// Check if user is logged in and is a Student
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Student') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$student_id = $_SESSION['user_id'];
$student_results = [];
$enrolled_subjects = [];
$available_exams = [];

// Fetch student's results
$stmt_results = $conn->prepare("
    SELECT
        s.subject_name,
        e.exam_name,
        r.marks,
        r.grade,
        r.status
    FROM
        results r
    JOIN
        subjects s ON r.subject_id = s.subject_id
    JOIN
        exams e ON r.exam_id = e.exam_id
    WHERE
        r.student_id = ?
    ORDER BY
        e.exam_date DESC, s.subject_name ASC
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
    // Handle error if prepared statement fails
    error_log("Error preparing student results statement: " . $conn->error);
}

// Fetch subjects the student is enrolled in
$stmt_subjects = $conn->prepare("
    SELECT s.subject_id, s.subject_name
    FROM student_classes sc
    JOIN subjects s ON sc.subject_id = s.subject_id
    WHERE sc.student_id = ?
");

if ($stmt_subjects) {
    $stmt_subjects->bind_param("i", $student_id);
    $stmt_subjects->execute();
    $result_subjects = $stmt_subjects->get_result();
    while ($row = $result_subjects->fetch_assoc()) {
        $enrolled_subjects[] = $row;
    }
    $stmt_subjects->close();
} else {
    error_log("Error fetching subjects: " . $conn->error);
}

// Fetch exams for the subjects the student is enrolled in
if (!empty($enrolled_subjects)) {
    $subject_ids = array_map(function($subject) {
        return $subject['subject_id'];
    }, $enrolled_subjects);

    $subject_ids_placeholder = implode(',', array_fill(0, count($subject_ids), '?'));

    $stmt_exams = $conn->prepare("
        SELECT e.exam_id, e.exam_name, e.exam_date, s.subject_name
        FROM exams e
        JOIN subjects s ON e.subject_id = s.subject_id
        WHERE e.subject_id IN ($subject_ids_placeholder)
    ");

    $stmt_exams->bind_param(str_repeat('i', count($subject_ids)), ...$subject_ids);
    $stmt_exams->execute();
    $result_exams = $stmt_exams->get_result();
    while ($row = $result_exams->fetch_assoc()) {
        $available_exams[] = $row;
    }
    $stmt_exams->close();
} else {
    error_log("Error fetching exams: " . $conn->error);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="student-dashboard-style.css">
</head>
<body>
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (Student)!</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="container">
        <h2>Your Results</h2>
        <?php if (empty($student_results)): ?>
            <p>No results available yet. Please check back later or contact your teacher.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Exam</th>
                        <th>Marks</th>
                        <th>Grade</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($student_results as $result): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($result['subject_name']); ?></td>
                        <td><?php echo htmlspecialchars($result['exam_name']); ?></td>
                        <td><?php echo htmlspecialchars($result['marks']); ?></td>
                        <td><?php echo htmlspecialchars($result['grade']); ?></td>
                        <td><?php echo htmlspecialchars($result['status']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>



        <h2>Available Exams</h2>
        <?php if (empty($available_exams)): ?>
            <p>No exams available for your enrolled subjects yet.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Exam Name</th>
                        <th>Subject</th>
                        <th>Exam Date</th>
                        <th>Take Exam</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($available_exams as $exam): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($exam['exam_name']); ?></td>
                        <td><?php echo htmlspecialchars($exam['subject_name']); ?></td>
                        <td><?php echo htmlspecialchars($exam['exam_date']); ?></td>
                        
                        <td><a href="available_exams.php?exam_id=<?php echo $exam['exam_id']; ?>" class="take-exam-btn">Take Exam</a></td>
                        

                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>      

        <h2>Quick Links</h2>
        <div class="links-grid">
            <a href="take_exam.php" class="quick-link">Take an Exam </a>
            <a href="view_student_results.php" class="quick-link">View Detailed Result </a>
            
        </div>
    </div>
</body>
</html>
