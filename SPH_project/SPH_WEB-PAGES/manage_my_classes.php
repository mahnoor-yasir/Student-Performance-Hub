<?php
session_start();
include_once 'db_connect.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Teacher') {
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];
$message = '';
$assigned_subjects = [];

// Fetch all subjects assigned to this teacher
$sql_subjects = "
    SELECT s.subject_id, s.subject_name
    FROM teacher_subjects ts
    JOIN subjects s ON ts.subject_id = s.subject_id
    WHERE ts.teacher_id = ?
";
$stmt = $conn->prepare($sql_subjects);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $assigned_subjects[] = $row;
}
$stmt->close();

// Handle form submission for updating marks
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['exam_id'], $_POST['student_id'], $_POST['marks'])) {
    $exam_id = $_POST['exam_id'];
    $student_id = $_POST['student_id'];
    $marks = $_POST['marks'];

    $sql_update_marks = "
        INSERT INTO results (exam_id, student_id, marks)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE marks = ?
    ";
    $stmt = $conn->prepare($sql_update_marks);
    $stmt->bind_param("iiii", $exam_id, $student_id, $marks, $marks);
    if ($stmt->execute()) {
        $message = "Marks updated successfully!";
    } else {
        $message = "Error updating marks!";
    }
    $stmt->close();
}

// Fetch full exam + student result details
$subject_exam_data = [];

foreach ($assigned_subjects as $subject) {
    $subject_id = $subject['subject_id'];

    // Get all exams for this subject
    $stmt = $conn->prepare("SELECT exam_id, exam_name FROM exams WHERE subject_id = ?");
    $stmt->bind_param("i", $subject_id);
    $stmt->execute();
    $exams = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // For each exam, get students + their marks
    $exam_results = [];
    foreach ($exams as $exam) {
        $exam_id = $exam['exam_id'];
        $sql = "
            SELECT u.user_id, u.username, r.marks
            FROM users u
            JOIN student_classes sc ON u.user_id = sc.student_id
            LEFT JOIN results r ON r.exam_id = ? AND r.student_id = u.user_id
            WHERE sc.subject_id = ?
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $exam_id, $subject_id);
        $stmt->execute();
        $students = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        $exam_results[] = [
            'exam_id' => $exam_id,
            'exam_name' => $exam['exam_name'],
            'students' => $students
        ];
    }

    $subject_exam_data[] = [
        'subject_id' => $subject_id,
        'subject_name' => $subject['subject_name'],
        'exams' => $exam_results
    ];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage My Classes</title>
  
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="teacher-management-style.css">
    <link rel="stylesheet" href="manage_my_classes_style.css">
    <link rel="stylesheet" href="manage_my_classes_style.css">
  
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            background-color: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2, h3, h4 {
            color: #333;
        }
        .message {
            background-color: #27ae60;
            color: white;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }
        table {
            width: 100%;
            margin-bottom: 25px;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
        }
        th {
            background-color: #f2f2f2;
        }
        input[type='number'], select {
            padding: 5px;
            width: 120px;
        }
        input[type='submit'] {
            background-color: #2980b9;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .create-exam-link, .back-link {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 4px;
            color: #fff;
        }
        .create-exam-link {
            background-color: #2ecc71;
        }
        .back-link {
            background-color: #3498db;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Create Exam </h2>

    <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php foreach ($subject_exam_data as $subject): ?>
        <h3><?= htmlspecialchars($subject['subject_name']) ?></h3>
<!---
        <?php foreach ($subject['exams'] as $exam): ?>
            <h4>Exam: <?= htmlspecialchars($exam['exam_name']) ?></h4>
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Current Marks</th>
                        <th>Update Marks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($exam['students'] as $student): ?>
                        <tr>
                            <td><?= htmlspecialchars($student['username']) ?></td>
                            <td><?= is_null($student['marks']) ? 'Not Submitted' : htmlspecialchars($student['marks']) ?></td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="exam_id" value="<?= $exam['exam_id'] ?>">
                                    <input type="hidden" name="student_id" value="<?= $student['user_id'] ?>">
                                    <input type="number" name="marks" min="0" max="100" required>
                                    <input type="submit" value="Update">
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endforeach; ?>-->

        <a class="create-exam-link" href="create_exam.php?subject_id=<?= $subject['subject_id'] ?>">
            Create New Exam for <?= htmlspecialchars($subject['subject_name']) ?>
        </a>
    <?php endforeach; ?>

    <br><br>
    <a class="back-link" href="teacher_dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>