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
$exams = [];
$questions = [];
$selected_exam_id = $_GET['exam_id'] ?? null;
$question_to_edit = null;

$stmt_exams = $conn->prepare("SELECT e.exam_id, e.exam_name, e.exam_date, s.subject_name
    FROM exams e
    JOIN subjects s ON e.subject_id = s.subject_id
    ORDER BY e.exam_date DESC");

if ($stmt_exams) {
    $stmt_exams->execute();
    $result_exams = $stmt_exams->get_result();
    while ($row = $result_exams->fetch_assoc()) {
        $exams[] = $row;
    }
    $stmt_exams->close();
}
else {
    $message .= "Error fetching assigned exams: " . $conn->error;
}

// --- Handle Add/Update Question ---
if (isset($_POST['add_question']) || isset($_POST['update_question'])) {
    $exam_id = $_POST['exam_id'] ?? '';
    $question_text = $_POST['question_text'] ?? '';
    $question_type = $_POST['question_type'] ?? '';
    $options = $_POST['options'] ?? '';
    $correct_answer = $_POST['correct_answer'] ?? '';

    // Validate if the teacher is authorized for this exam's subject
    $is_authorized = false;
    $auth_stmt = $conn->prepare("SELECT 1 FROM teacher_subjects ts JOIN exams e ON ts.subject_id = e.subject_id WHERE ts.teacher_id = ? AND e.exam_id = ?");
    if ($auth_stmt) {
        $auth_stmt->bind_param("ii", $teacher_id, $exam_id);
        $auth_stmt->execute();
        $auth_result = $auth_stmt->get_result();
        if ($auth_result->num_rows > 0) {
            $is_authorized = true;
        }
        $auth_stmt->close();
    }

    if (!$is_authorized) {
        $message = "You are not authorized to manage questions for this exam.";
    } elseif (!empty($exam_id) && !empty($question_text) && !empty($question_type) && !empty($correct_answer)) {
        $options_json = ($question_type == 'MCQ') ? json_encode(array_map('trim', explode(',', $options))) : null;

        if (isset($_POST['add_question'])) {
            $stmt = $conn->prepare("INSERT INTO questions (exam_id, question_text, question_type, options, correct_answer) VALUES (?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("issss", $exam_id, $question_text, $question_type, $options_json, $correct_answer);
                if ($stmt->execute()) {
                    $message = "Question added successfully!";
                    // Redirect to clear form data and prevent re-submission
                    header("Location: manage_teacher_exams.php?exam_id=" . urlencode($exam_id) . "&msg=" . urlencode("Question added successfully!"));
                    exit();
                } else {
                    $message = "Error adding question: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $message = "Error preparing add question statement: " . $conn->error;
            }
        } elseif (isset($_POST['update_question'])) {
            $question_id = $_POST['question_id'] ?? '';
            if (!empty($question_id)) {
                $stmt = $conn->prepare("UPDATE questions SET exam_id = ?, question_text = ?, question_type = ?, options = ?, correct_answer = ? WHERE question_id = ?");
                if ($stmt) {
                    $stmt->bind_param("issssi", $exam_id, $question_text, $question_type, $options_json, $correct_answer, $question_id);
                    if ($stmt->execute()) {
                        $message = "Question ID " . htmlspecialchars($question_id) . " updated successfully!";
                        header("Location: manage_teacher_exams.php?exam_id=" . urlencode($exam_id) . "&msg=" . urlencode("Question updated successfully!"));
                        exit();
                    } else {
                        $message = "Error updating question: " . $stmt->error;
                    }
                    $stmt->close();
                } else {
                    $message = "Error preparing update question statement: " . $conn->error;
                }
            } else {
                $message = "Question ID is required to update a question.";
            }
        }
    } else {
        $message = "All required fields must be filled.";
    }
}

// --- Handle Delete Question ---
if (isset($_GET['action']) && $_GET['action'] == 'delete_question' && isset($_GET['id'])) {
    $question_id = $_GET['id'];
    $exam_id_from_get = $_GET['exam_id'] ?? null; // To redirect back to the correct exam

    // Check if the teacher is authorized to delete this question's exam
    $is_authorized_delete = false;
    $auth_stmt = $conn->prepare("SELECT 1 FROM questions q JOIN exams e ON q.exam_id = e.exam_id JOIN teacher_subjects ts ON e.subject_id = ts.subject_id WHERE q.question_id = ? AND ts.teacher_id = ?");
    if ($auth_stmt) {
        $auth_stmt->bind_param("ii", $question_id, $teacher_id);
        $auth_stmt->execute();
        $auth_result = $auth_stmt->get_result();
        if ($auth_result->num_rows > 0) {
            $is_authorized_delete = true;
        }
        $auth_stmt->close();
    }

    if (!$is_authorized_delete) {
        $message = "You are not authorized to delete this question.";
    } else {
        $stmt = $conn->prepare("DELETE FROM questions WHERE question_id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $question_id);
            if ($stmt->execute()) {
                $message = "Question ID " . htmlspecialchars($question_id) . " deleted successfully!";
            } else {
                $message = "Error deleting question: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "Error preparing delete question statement: " . $conn->error;
        }
    }
    header("Location: manage_teacher_exams.php?exam_id=" . urlencode($exam_id_from_get) . "&msg=" . urlencode($message));
    exit();
}

// Check for messages from redirection
if (isset($_GET['msg'])) {
    $message = htmlspecialchars($_GET['msg']);
}

// --- Fetch Questions for the Selected Exam ---
if ($selected_exam_id) {
    // Verify teacher's authorization for this exam's subject first
    $auth_stmt_check = $conn->prepare("SELECT 1 FROM exams e JOIN subjects s ON e.subject_id = s.subject_id JOIN teacher_subjects ts ON s.subject_id = ts.subject_id WHERE e.exam_id = ? AND ts.teacher_id = ?");
    if ($auth_stmt_check) {
        $auth_stmt_check->bind_param("ii", $selected_exam_id, $teacher_id);
        $auth_stmt_check->execute();
        $auth_result_check = $auth_stmt_check->get_result();
        if ($auth_result_check->num_rows == 0) {
            $message = "You are not authorized to view questions for this exam.";
            $selected_exam_id = null; // Clear selected exam if not authorized
        }
        $auth_stmt_check->close();
    }

    if ($selected_exam_id) {
        $stmt_questions = $conn->prepare("SELECT question_id, question_text, question_type, options, correct_answer FROM questions WHERE exam_id = ? ORDER BY question_id ASC");
        if ($stmt_questions) {
            $stmt_questions->bind_param("i", $selected_exam_id);
            $stmt_questions->execute();
            $result_questions = $stmt_questions->get_result();
            while ($row = $result_questions->fetch_assoc()) {
                $questions[] = $row;
            }
            $stmt_questions->close();
        } else {
            $message .= "Error fetching questions: " . $conn->error;
        }
    }
}

// --- Fetch Question for Editing if 'action=edit_question' is set ---
if (isset($_GET['action']) && $_GET['action'] == 'edit_question' && isset($_GET['id'])) {
    $edit_question_id = $_GET['id'];
    // Re-verify authorization for editing a question
    $auth_stmt_edit = $conn->prepare("SELECT 1 FROM questions q JOIN exams e ON q.exam_id = e.exam_id JOIN teacher_subjects ts ON e.subject_id = ts.subject_id WHERE q.question_id = ? AND ts.teacher_id = ?");
    if ($auth_stmt_edit) {
        $auth_stmt_edit->bind_param("ii", $edit_question_id, $teacher_id);
        $auth_stmt_edit->execute();
        $auth_result_edit = $auth_stmt_edit->get_result();
        if ($auth_result_edit->num_rows == 0) {
            $message = "You are not authorized to edit this question.";
        } else {
            $stmt_get_question = $conn->prepare("SELECT question_id, exam_id, question_text, question_type, options, correct_answer FROM questions WHERE question_id = ?");
            if ($stmt_get_question) {
                $stmt_get_question->bind_param("i", $edit_question_id);
                $stmt_get_question->execute();
                $result_get_question = $stmt_get_question->get_result();
                $question_to_edit = $result_get_question->fetch_assoc();
                $stmt_get_question->close();
                // If options is JSON, decode it for display
                if ($question_to_edit && $question_to_edit['question_type'] == 'MCQ' && $question_to_edit['options']) {
                    $question_to_edit['options'] = implode(', ', json_decode($question_to_edit['options'], true));
                }
            } else {
                $message = "Error preparing get question for edit statement: " . $conn->error;
            }
        }
        $auth_stmt_edit->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Exams (Teacher)</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="teacher-management-style.css">
    <script>
        function filterExams() {
            var examId = document.getElementById('exam_filter').value;
            if (examId) {
                window.location.href = 'manage_teacher_exams.php?exam_id=' + examId;
            } else {
                window.location.href = 'manage_teacher_exams.php'; // Show all if "All Exams" selected
            }
        }

        function toggleOptionsField() {
            var questionType = document.getElementById('question_type').value;
            var optionsGroup = document.getElementById('options_group');
            if (questionType === 'MCQ') {
                optionsGroup.style.display = 'block';
                document.getElementById('options').setAttribute('required', 'required');
            } else {
                optionsGroup.style.display = 'none';
                document.getElementById('options').removeAttribute('required');
            }
        }

        function confirmDeleteQuestion(questionId, examId) {
            if (confirm("Are you sure you want to delete Question ID " + questionId + "? This action cannot be undone.")) {
                window.location.href = 'manage_teacher_exams.php?action=delete_question&id=' + questionId + '&exam_id=' + examId;
            }
        }

        // Call on page load to set initial state of options field
        document.addEventListener('DOMContentLoaded', toggleOptionsField);
    </script>
</head>
<body>
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (Teacher)!</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="container">
        <h2>Manage Exams (Partial Access)</h2>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <h3>Exams in Your Subjects</h3>
        <div class="filter-section">
            <label for="exam_filter">Select Exam to Manage Questions:</label>
            <select id="exam_filter" onchange="filterExams()">
                <option value="">-- Select an Exam --</option>
                <?php foreach ($exams as $exam): ?>
                    <option value="<?php echo htmlspecialchars($exam['exam_id']); ?>"
                        <?php echo ($selected_exam_id == $exam['exam_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($exam['exam_name']); ?> (<?php echo htmlspecialchars($exam['subject_name']); ?>) - <?php echo htmlspecialchars($exam['exam_date']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if ($selected_exam_id): ?>
            <hr>
            <h3><?php echo ($question_to_edit ? 'Edit Question' : 'Add New Question'); ?> for Selected Exam</h3>
            <form action="manage_teacher_exams.php?exam_id=<?php echo htmlspecialchars($selected_exam_id); ?>" method="POST" class="form-group">
                <?php if ($question_to_edit): ?>
                    <input type="hidden" name="question_id" value="<?php echo htmlspecialchars($question_to_edit['question_id']); ?>">
                <?php endif; ?>
                <input type="hidden" name="exam_id" value="<?php echo htmlspecialchars($selected_exam_id); ?>">

                <label for="question_text">Question Text:</label>
                <textarea id="question_text" name="question_text" rows="4" required><?php echo htmlspecialchars($question_to_edit['question_text'] ?? ''); ?></textarea>

                <label for="question_type">Question Type:</label>
                <select id="question_type" name="question_type" onchange="toggleOptionsField()" required>
                    <option value="MCQ" <?php echo (($question_to_edit['question_type'] ?? '') == 'MCQ') ? 'selected' : ''; ?>>Multiple Choice</option>
                    <option value="True/False" <?php echo (($question_to_edit['question_type'] ?? '') == 'True/False') ? 'selected' : ''; ?>>True/False</option>
                    <option value="Short Answer" <?php echo (($question_to_edit['question_type'] ?? '') == 'Short Answer') ? 'selected' : ''; ?>>Short Answer</option>
                </select>

                <div id="options_group" style="<?php echo (($question_to_edit['question_type'] ?? 'MCQ') == 'MCQ') ? 'display: block;' : 'display: none;'; ?>">
                    <label for="options">Options (comma-separated for MCQ):</label>
                    <input type="text" id="options" name="options" value="<?php echo htmlspecialchars($question_to_edit['options'] ?? ''); ?>">
                </div>

                <label for="correct_answer">Correct Answer:</label>
                <input type="text" id="correct_answer" name="correct_answer" value="<?php echo htmlspecialchars($question_to_edit['correct_answer'] ?? ''); ?>" required>

                <div class="form-actions">
                    <button type="submit" name="<?php echo ($question_to_edit ? 'update_question' : 'add_question'); ?>">
                        <?php echo ($question_to_edit ? 'Update Question' : 'Add Question'); ?>
                    </button>
                    <?php if ($question_to_edit): ?>
                        <a href="manage_teacher_exams.php?exam_id=<?php echo htmlspecialchars($selected_exam_id); ?>" class="cancel-btn">Cancel Edit</a>
                    <?php endif; ?>
                </div>
            </form>

            <hr>
            <h3>Questions for this Exam</h3>
            <?php if (empty($questions)): ?>
                <p>No questions added to this exam yet. Use the form above to add one!</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Question Text</th>
                            <th>Type</th>
                            <th>Options</th>
                            <th>Correct Answer</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($questions as $question): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($question['question_id']); ?></td>
                            <td><?php echo htmlspecialchars($question['question_text']); ?></td>
                            <td><?php echo htmlspecialchars($question['question_type']); ?></td>
                            <td><?php echo htmlspecialchars($question['options'] ? (is_string($question['options']) ? htmlspecialchars($question['options']) : 'N/A') : 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($question['correct_answer']); ?></td>
                            <td class="actions">
                                <a href="manage_teacher_exams.php?action=edit_question&id=<?php echo htmlspecialchars($question['question_id']); ?>&exam_id=<?php echo htmlspecialchars($selected_exam_id); ?>" class="edit-btn">Edit</a>
                                <button onclick="confirmDeleteQuestion(<?php echo htmlspecialchars($question['question_id']); ?>, <?php echo htmlspecialchars($selected_exam_id); ?>)" class="delete-btn">Delete</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

        <?php else: ?>
            <p>Please select an exam from the dropdown above to manage its questions.</p>
        <?php endif; ?>

        <div class="back-link">
            <a href="teacher_dashboard.php">← Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
