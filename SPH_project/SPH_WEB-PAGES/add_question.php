<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header("Location: login.php");
    exit();
}
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject = $_POST['subject'];
    $question = $_POST['question'];
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $option_d = $_POST['option_d'];
    $correct_option = $_POST['correct_option'];

    $stmt = $conn->prepare("INSERT INTO questions (teacher_id, subject, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssss", $_SESSION['user_id'], $subject, $question, $option_a, $option_b, $option_c, $option_d, $correct_option);
    $stmt->execute();
    $stmt->close();

    header("Location: view_questions.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Question</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        form { max-width: 600px; margin: auto; }
        label { display: block; margin-top: 10px; }
        input[type=text], textarea { width: 100%; padding: 8px; margin-top: 5px; }
        input[type=submit] { margin-top: 15px; padding: 10px 20px; }
    </style>
</head>
<body>
<h2>Add Exam Question</h2>
<form method="post">
    <label>Subject:</label>
    <input type="text" name="subject" required>

    <label>Question:</label>
    <textarea name="question" required></textarea>

    <label>Option A:</label>
    <input type="text" name="option_a" required>

    <label>Option B:</label>
    <input type="text" name="option_b" required>

    <label>Option C:</label>
    <input type="text" name="option_c" required>

    <label>Option D:</label>
    <input type="text" name="option_d" required>

    <label>Correct Option (A/B/C/D):</label>
    <input type="text" name="correct_option" pattern="[ABCD]" required>

    <input type="submit" value="Add Question">
</form>
</body>
</html>
