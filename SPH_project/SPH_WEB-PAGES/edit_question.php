<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['logged_in']) || !in_array($_SESSION['role'], ['Admin', 'Exam Controller'])) {
    header("Location: login.php");
    exit();
}

$question_id = $_GET['id'] ?? null;
$message = '';

if (!$question_id) {
    die("No question ID provided.");
}

// Fetch existing question
$stmt = $conn->prepare("SELECT * FROM questions WHERE question_id = ?");
$stmt->bind_param("i", $question_id);
$stmt->execute();
$result = $stmt->get_result();
$question = $result->fetch_assoc();
$stmt->close();

if (!$question) {
    die("Question not found.");
}

// Update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_question'])) {
    $question_text = $_POST['question_text'];
    $question_type = $_POST['question_type'];
    $options = $_POST['options'];
    $correct_answer = $_POST['correct_answer'];

    $stmt_update = $conn->prepare("UPDATE questions SET question_text = ?, question_type = ?, options = ?, correct_answer = ? WHERE question_id = ?");
    $stmt_update->bind_param("ssssi", $question_text, $question_type, $options, $correct_answer, $question_id);

    if ($stmt_update->execute()) {
        $message = "Question updated successfully!";
    } else {
        $message = "Error updating question: " . $stmt_update->error;
    }
    $stmt_update->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Question</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Question</h2>

        <?php if ($message): ?>
            <p class="message"><?= $message; ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Question Text:</label>
            <textarea name="question_text" required><?= htmlspecialchars($question['question_text']); ?></textarea>

            <label>Question Type:</label>
            <select name="question_type">
                <option value="MCQ" <?= $question['question_type'] == 'MCQ' ? 'selected' : ''; ?>>MCQ</option>
                <option value="Short Answer" <?= $question['question_type'] == 'Short Answer' ? 'selected' : ''; ?>>Short Answer</option>
            </select>

            <label>Options (comma-separated):</label>
            <input type="text" name="options" value="<?= htmlspecialchars($question['options']); ?>">

            <label>Correct Answer:</label>
            <input type="text" name="correct_answer" value="<?= htmlspecialchars($question['correct_answer']); ?>" required>

            <button type="submit" name="update_question">Update Question</button>
        </form>

        <p><a href="manage_questions.php">← Back to Manage Questions</a></p>
    </div>
</body>
</html>
