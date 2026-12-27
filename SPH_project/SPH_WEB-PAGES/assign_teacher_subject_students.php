<?php
session_start();
include_once 'db_connect.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Teacher') {
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];
$teacher_name = $_SESSION['username'];
$message = '';
$assigned_students = [];

// Check if teacher already has a subject
$check = $conn->prepare("SELECT subject_id FROM teacher_subjects WHERE teacher_id = ?");
$check->bind_param("i", $teacher_id);
$check->execute();
$check_result = $check->get_result();

if ($check_result->num_rows > 0) {
    $row = $check_result->fetch_assoc();
    $subject_id = $row['subject_id'];
    $message .= "You already have a subject assigned. Subject ID: $subject_id<br>";
} else {
    // Fetch random unassigned subject
    $subject_query = $conn->query("SELECT subject_id FROM subjects 
                                   WHERE subject_id NOT IN 
                                         (SELECT subject_id FROM teacher_subjects)");

    if ($subject_query->num_rows > 0) {
        $subject_ids = [];
        while ($row = $subject_query->fetch_assoc()) {
            $subject_ids[] = $row['subject_id'];
        }

        $random_subject_id = $subject_ids[array_rand($subject_ids)];

        // Assign subject to teacher
        $assign_stmt = $conn->prepare("INSERT INTO teacher_subjects (teacher_id, subject_id) VALUES (?, ?)");
        $assign_stmt->bind_param("ii", $teacher_id, $random_subject_id);
        $assign_stmt->execute();

        $subject_id = $random_subject_id;
        $message .= "Subject successfully assigned. Subject ID: $subject_id<br>";
    } else {
        $message .= "No subjects available for assignment.<br>";
    }
}

// Assign students from student_classes who are enrolled in the same subject
if (isset($subject_id)) {
    $students_stmt = $conn->prepare("SELECT sc.student_id, u.username FROM student_classes sc 
                                     JOIN users u ON sc.student_id = u.user_id
                                     WHERE sc.subject_id = ?");
    $students_stmt->bind_param("i", $subject_id);
    $students_stmt->execute();
    $students_result = $students_stmt->get_result();

    while ($student = $students_result->fetch_assoc()) {
        $assigned_students[] = $student;
    }

    $message .= count($assigned_students) . " students are linked to Subject ID: $subject_id and can take exams created by you.<br>";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
     <!-- <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="manage_my_classes_style.css">-->
    <title>Assign Subject and Students</title>
    <!--  
      <link rel="stylesheet" href="assign_subject_style.css">-->
         <link rel="stylesheet" href="assign_teacher_suject_std_style.css">
   <!-- <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 20px;
        }
        .container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            padding: 25px;
            max-width: 800px;
            margin: auto;
        }
        h1 {
            color: #333;
        }
        .message {
            padding: 10px;
            background-color: #e0f7e9;
            border: 1px solid #2ecc71;
            color: #2c3e50;
            margin-bottom: 15px;
            border-radius: 8px;
        }
        ul {
            list-style: disc;
            margin-left: 20px;
        }
        a.btn {
            display: inline-block;
            padding: 10px 20px;
            background: #3498db;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 20px;
        }
        a.btn:hover {
            background: #2980b9;
        }
    </style>-->
</head>
<body>
<div class="container">
    <h1>Hello, <?php echo htmlspecialchars($teacher_name); ?> 👩‍🏫</h1>

    <?php if (!empty($message)): ?>
        <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if (!empty($assigned_students)): ?>
        <h2>Assigned Students</h2>
        <ul>
            <?php foreach ($assigned_students as $student): ?>
                <li><?php echo htmlspecialchars($student['username']) . " (ID: " . $student['student_id'] . ")"; ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No students were assigned or found in this subject.</p>
    <?php endif; ?>

    <a href="teacher_dashboard.php" class="btn">Back to Dashboard</a>
</div>
</body>
</html>
