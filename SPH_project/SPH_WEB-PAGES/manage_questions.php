<?php
session_start();
include_once 'db_connect.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true ||
    (!in_array($_SESSION['role'], ['Admin', 'Exam Controller']))) {
    header("Location: login.php");
    exit();
}

$message = '';
$questions = [];
$selected_exam_id = $_GET['exam_id'] ?? null;

// ===== ADD Question =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_question'])) {
    $exam_id = $_POST['exam_id'];
    $question_text = $_POST['question_text'];
    $question_type = $_POST['question_type'];
    $correct_answer = $_POST['correct_answer'];

    $stmt = $conn->prepare("INSERT INTO questions (exam_id, question_text, question_type, correct_answer) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $exam_id, $question_text, $question_type, $correct_answer);
    if ($stmt->execute()) {
        $message = "Question added successfully!";
    } else {
        $message = "Error adding question: " . $stmt->error;
    }
    $stmt->close();
}

// ===== DELETE Question =====
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM questions WHERE question_id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $message = "Question deleted successfully.";
    } else {
        $message = "Error deleting question.";
    }
    $stmt->close();
}

// ===== EDIT Question (Form submission) =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_question'])) {
    $q_id = $_POST['question_id'];
    $question_text = $_POST['question_text'];
    $question_type = $_POST['question_type'];
    $correct_answer = $_POST['correct_answer'];

    $stmt = $conn->prepare("UPDATE questions SET question_text = ?, question_type = ?, correct_answer = ? WHERE question_id = ?");
    $stmt->bind_param("sssi", $question_text, $question_type, $correct_answer, $q_id);
    if ($stmt->execute()) {
        $message = "Question updated successfully!";
    } else {
        $message = "Error updating question.";
    }
    $stmt->close();
}

// Fetch Exams
$exams_list = [];
$stmt_exams = $conn->prepare("SELECT exam_id, exam_name FROM exams ORDER BY exam_name ASC");
$stmt_exams->execute();
$result_exams = $stmt_exams->get_result();
while ($row = $result_exams->fetch_assoc()) {
    $exams_list[] = $row;
}
$stmt_exams->close();

// Fetch Questions
$query = "SELECT q.question_id, q.question_text, q.question_type, q.correct_answer, e.exam_name
          FROM questions q JOIN exams e ON q.exam_id = e.exam_id";
if ($selected_exam_id) {
    $query .= " WHERE q.exam_id = ?";
}
$query .= " ORDER BY e.exam_name, q.question_id ASC";

$stmt_questions = $conn->prepare($query);
if ($selected_exam_id) {
    $stmt_questions->bind_param("i", $selected_exam_id);
}
$stmt_questions->execute();
$result_questions = $stmt_questions->get_result();
while ($row = $result_questions->fetch_assoc()) {
    $questions[] = $row;
}
$stmt_questions->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions</title>
    <link rel="stylesheet" href="style.css">                   <link rel="stylesheet" href="manage-questions-style.css"> <script>
        function filterQuestions() {
            var examId = document.getElementById('exam_filter').value;
            if (examId) {
                window.location.href = 'manage_questions.php?exam_id=' + examId;
            } else {
                window.location.href = 'manage_questions.php'; // Show all if "All Exams" selected
            }
        }
    </script>
</head>
<body>
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo htmlspecialchars($_SESSION['role']); ?>)!</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="container">
        <h2>Manage Questions</h2>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

<h3>Add New Question</h3>
<form method="POST" class="add-question-form">
    <label for="exam_id">Exam:</label>
    <select name="exam_id" required>
        <?php foreach ($exams_list as $exam): ?>
            <option value="<?= $exam['exam_id'] ?>"><?= htmlspecialchars($exam['exam_name']) ?></option>
        <?php endforeach; ?>
    </select><br>

    <label>Question Text:</label><br>
    <textarea name="question_text" required></textarea><br>

    <label>Question Type:</label>
    <select name="question_type" required>
        <option value="MCQ">MCQ</option>
        <option value="True/False">True/False</option>
         <option value="Short Answer">Short Answer</option>
    </select><br>

    <label>Correct Answer:</label>
    <input type="text" name="correct_answer" required><br>

    <button type="submit" name="add_question" class="add-btn">Add Question</button>
</form>

<!-- Inside table actions column, replace -->
<td class="actions">
    <form method="POST" style="display:inline;">
        <input type="hidden" name="question_id" value="<?= $question['question_id'] ?>">
        <input type="hidden" name="question_text" value="<?= htmlspecialchars($question['question_text']) ?>">
        <input type="hidden" name="question_type" value="<?= $question['question_type'] ?>">
        <input type="hidden" name="correct_answer" value="<?= htmlspecialchars($question['correct_answer']) ?>">
        
    </form>
    
</td>

</form>

<script>
function prefillEdit(form) {
    document.getElementById('edit_question_id').value = form.question_id.value;
    document.getElementById('edit_question_text').value = form.question_text.value;
    document.getElementById('edit_question_type').value = form.question_type.value;
    document.getElementById('edit_correct_answer').value = form.correct_answer.value;
    document.getElementById('editForm').scrollIntoView({behavior: 'smooth'});
}
</script>


        <hr>

        <h3>Existing Questions</h3>
        <div class="filter-section">
            <label for="exam_filter">Filter by Exam:</label>
            <select id="exam_filter" onchange="filterQuestions()">
                <option value="">All Exams</option>
                <?php foreach ($exams_list as $exam): ?>
                    <option value="<?php echo htmlspecialchars($exam['exam_id']); ?>"
                        <?php echo ($selected_exam_id == $exam['exam_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($exam['exam_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if (empty($questions)): ?>
            <p>No questions available. Add some using the form above!</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Exam</th>
                        <th>Question Text</th>
                        <th>Type</th>
                        <th>Correct Answer</th>
                     
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($questions as $question): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($question['question_id']); ?></td>
                        <td><?php echo htmlspecialchars($question['exam_name']); ?></td>
                        <td><?php echo htmlspecialchars($question['question_text']); ?></td>
                        <td><?php echo htmlspecialchars($question['question_type']); ?></td>
                        <td><?php echo htmlspecialchars($question['correct_answer']); ?></td>
                        
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="back-link">
            <a href="exam_controller_dashboard.php">← Back to Exam Dashboard</a>
        </div>
    </div>
</body>
</html>


