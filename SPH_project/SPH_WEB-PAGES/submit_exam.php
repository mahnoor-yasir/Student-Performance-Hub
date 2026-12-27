<?php
session_start();
include_once 'db_connect.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'Student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$exam_id = $_POST['exam_id'];
$answers = $_POST['answers'];
$score = 0;
$total = 0;

foreach ($answers as $question_id => $selected_option) {
    $stmt = $conn->prepare("SELECT correct_option FROM questions WHERE question_id = ?");
    $stmt->bind_param("i", $question_id);
    $stmt->execute();
    $stmt->bind_result($correct_option);
    $stmt->fetch();
    $stmt->close();

    $is_correct = ($selected_option == $correct_option);
    if ($is_correct) {
        $score += 1;
    }
    $total += 1;

    // Save student answer
    $stmt = $conn->prepare("INSERT INTO student_answers (student_id, exam_id, question_id, selected_option) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $student_id, $exam_id, $question_id, $selected_option);
    $stmt->execute();
    $stmt->close();
}

// Optional: Store result in `results` table
$percentage = ($total > 0) ? ($score / $total) * 100 : 0;
$grade = 'F';
$status = 'Fail';

if ($percentage >= 90) $grade = 'A';
elseif ($percentage >= 80) $grade = 'A-';
elseif ($percentage >= 70) $grade = 'B+';
elseif ($percentage >= 60) $grade = 'B';
elseif ($percentage >= 50) $grade = 'C';
elseif ($percentage >= 40) $grade = 'D';
else $grade = 'F';

if ($grade != 'F') $status = 'Pass';

$stmt = $conn->prepare("INSERT INTO results (student_id, subject_id, exam_id, marks, grade, status) 
                        VALUES (?, (SELECT subject_id FROM exams WHERE exam_id = ? LIMIT 1), ?, ?, ?, ?)");
$marks = round($percentage, 2);
$stmt->bind_param("iiidss", $student_id, $exam_id, $exam_id, $marks, $grade, $status);
$stmt->execute();
$stmt->close();

header("Location: student_dashboard.php");
exit();
