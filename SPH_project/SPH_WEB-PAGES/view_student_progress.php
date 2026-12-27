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
$student_progress = []; // Will store student_id => [student_info, subjects => [subject_info, results => []]]

// Fetch students and their results in subjects assigned to this teacher
$stmt = $conn->prepare("SELECT u.user_id AS student_id, u.username AS student_name, u.email,
                               s.subject_id, s.subject_name,
                               e.exam_id, e.exam_name, e.exam_date,
                               r.marks, r.status, r.grade
                        FROM users u
                        JOIN student_classes sc ON u.user_id = sc.student_id
                        JOIN subjects s ON sc.subject_id = s.subject_id
                        JOIN teacher_subjects ts ON s.subject_id = ts.subject_id
                        LEFT JOIN exams e ON s.subject_id = e.subject_id -- Link exams to subjects
                        LEFT JOIN results r ON u.user_id = r.student_id AND e.exam_id = r.exam_id
                        WHERE ts.teacher_id = ? AND u.role_id = (SELECT role_id FROM roles WHERE role_name = 'Student')
                        ORDER BY u.username ASC, s.subject_name ASC, e.exam_date DESC");

if ($stmt) {
    $stmt->bind_param("i", $teacher_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $student_id = $row['student_id'];
        $subject_id = $row['subject_id'];

        if (!isset($student_progress[$student_id])) {
            $student_progress[$student_id] = [
                'id' => $student_id,
                'name' => $row['student_name'],
                'email' => $row['email'],
                'subjects' => []
            ];
        }

        if (!isset($student_progress[$student_id]['subjects'][$subject_id])) {
            $student_progress[$student_id]['subjects'][$subject_id] = [
                'subject_name' => $row['subject_name'],
                'results' => []
            ];
        }

        // Add exam results if they exist for this student in this subject/exam
        if ($row['exam_id']) {
            $student_progress[$student_id]['subjects'][$subject_id]['results'][] = [
                'exam_id' => $row['exam_id'],
                'exam_name' => $row['exam_name'],
                'exam_date' => $row['exam_date'],
                'marks' => $row['marks'],
                'status' => $row['status'],
                'grade' => $row['grade']
            ];
        }
    }
    $stmt->close();
} else {
    $message = "Error fetching student progress: " . $conn->error;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student Progress</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="teacher-management-style.css">
    <style>
        .student-card {
            background-color: #FFF8E1;
            border: 1px solid #FFD54F;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .student-card h3 {
            color: #E65100;
            margin-top: 0;
            border-bottom: 1px dashed #FFD54F;
            padding-bottom: 10px;
        }
        .student-card h4 {
            color: #FFA000;
            margin-top: 15px;
            margin-bottom: 10px;
        }
        .student-card ul {
            list-style: disc;
            margin-left: 20px;
            padding: 0;
        }
        .student-card ul li {
            background-color: transparent; /* Override table-row li styling */
            border-left: none;
            padding: 5px 0;
            margin-bottom: 5px;
        }
        .student-card table {
            margin-top: 10px;
            margin-bottom: 10px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (Teacher)!</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="container">
        <h2>View Student Progress</h2>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($student_progress)): ?>
            <p>No student progress data available for your assigned subjects. Ensure students are assigned to your classes and have taken exams.</p>
        <?php else: ?>
            <?php foreach ($student_progress as $student): ?>
                <div class="student-card">
                    <h3><?php echo htmlspecialchars($student['name']); ?> (ID: <?php echo htmlspecialchars($student['id']); ?>)</h3>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>

                    <?php if (empty($student['subjects'])): ?>
                        <p>No subjects assigned or exams taken by this student in your classes.</p>
                    <?php else: ?>
                        <?php foreach ($student['subjects'] as $subject): ?>
                            <h4>Subject: <?php echo htmlspecialchars($subject['subject_name']); ?></h4>
                            <?php if (empty($subject['results'])): ?>
                                <p>No exam results available for this student in this subject yet.</p>
                            <?php else: ?>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Exam Name</th>
                                            <th>Exam Date</th>
                                            <th>Marks</th>
                                            <th>Status</th>
                                            <th>Grade</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($subject['results'] as $result): ?>
                                            <tr>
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
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="back-link">
            <a href="teacher_dashboard.php">← Back to Dashboard</a>
        </div>
    </div>
</body>
</html>