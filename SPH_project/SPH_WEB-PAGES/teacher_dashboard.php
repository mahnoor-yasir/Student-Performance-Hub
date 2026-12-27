<?php
session_start();
include_once 'db_connect.php'; // Include the database connection file

// Check if user is logged in and is a Teacher
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Teacher') {
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];
$message = '';
$assigned_subjects = [];
$student_results_in_subjects = [];

// --- Fetch Assigned Subjects ---
$stmt_subjects = $conn->prepare("SELECT s.subject_id, s.subject_name
                                 FROM subjects s
                                 JOIN teacher_subjects ts ON s.subject_id = ts.subject_id
                                 WHERE ts.teacher_id = ?
                                 ORDER BY s.subject_name ASC");
if ($stmt_subjects) {
    $stmt_subjects->bind_param("i", $teacher_id);
    $stmt_subjects->execute();
    $result_subjects = $stmt_subjects->get_result();
    while ($row = $result_subjects->fetch_assoc()) {
        $assigned_subjects[] = $row;
    }
    $stmt_subjects->close();
} else {
    $message .= "Error fetching assigned subjects: " . $conn->error;
}

// --- Fetch Student Results in Teacher's Subjects ---
// This query gets results for students who are in a subject assigned to this teacher
// It links: results -> exams -> subjects -> teacher_subjects -> users (for teacher)
// AND results -> users (for student)
$stmt_results = $conn->prepare("SELECT r.result_id, u.username AS student_name, e.exam_name, e.exam_date, r.marks, r.status, r.grade, s.subject_name
                                FROM results r
                                JOIN users u ON r.student_id = u.user_id
                                JOIN exams e ON r.exam_id = e.exam_id
                                JOIN subjects s ON e.subject_id = s.subject_id -- Assuming exams are linked to subjects
                                JOIN teacher_subjects ts ON s.subject_id = ts.subject_id
                                WHERE ts.teacher_id = ?
                                ORDER BY s.subject_name, r.grade DESC");

if ($stmt_results) {
    $stmt_results->bind_param("i", $teacher_id);
    $stmt_results->execute();
    $result_data = $stmt_results->get_result();
    while ($row = $result_data->fetch_assoc()) {
        $student_results_in_subjects[] = $row;
    }
    $stmt_results->close();
} else {
    $message .= "Error fetching student results in your subjects: " . $conn->error;
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="style.css">
   <!-- <link rel="stylesheet" href="manage_my_classes_style.css">-->
    <link rel="stylesheet" href="teacher-dashboard-style.css">
</head>
<body>
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (Teacher)!</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="container">
        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="dashboard-section">
            <h2>Your Assigned Subjects</h2>
            <?php if (empty($assigned_subjects)): ?>
                <p>No subjects are currently assigned to you. Please contact the administrator.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($assigned_subjects as $subject): ?>
                        <li><?php echo htmlspecialchars($subject['subject_name']); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="dashboard-section">
            <h2>Student Results in Your Subjects</h2>
            <?php if (empty($student_results_in_subjects)): ?>
                <p>No student results available for your subjects yet.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Subject</th>
                            <th>Exam Name</th>
                            <th>Exam Date</th>
                          <th>Marks</th>
                            <th>Status</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($student_results_in_subjects as $result): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($result['student_name']); ?></td>
                            <td><?php echo htmlspecialchars($result['subject_name']); ?></td>
                            <td><?php echo htmlspecialchars($result['exam_name']); ?></td>
                         <td><?php echo htmlspecialchars($result['exam_date']); ?></td>
                          <td><?php echo htmlspecialchars($result['marks']); ?></td>
                            <td><?php echo htmlspecialchars($result['status']); ?></td>
                            <td><?php echo htmlspecialchars($result['grade']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div class="dashboard-section">
            <h2>Quick Links</h2>
            <div class="quick-links-grid">
                  <a href="assign_teacher_subject_students.php" class="quick-link">Assign Subject & Students</a>
               <a href="manage_my_classes.php" class="quick-link">Create Exam for assigned Subject</a>
                <a href="view_student_progress.php" class="quick-link">View Student Progress</a>
                <a href="manage_teacher_exams.php" class="quick-link">Manage Exams (Partial Access)</a>
                
               <!-- <a href="exam_dropdown.php" class="quick-link">View Exams Dropdown</a>-->
            </div>
        </div>
    </div>
</body>
</html>

 