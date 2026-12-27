<?php
session_start();
include_once 'db_connect.php';

// Authentication
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$exam_id = $_GET['exam_id'] ?? null;
$message = '';
$questions = [];

if (!$exam_id) {
    echo "Invalid exam.";
    exit();
}

// Check if student is allowed to take this exam (assigned subject & not already taken)
$stmt = $conn->prepare("
    SELECT e.*, s.subject_name 
    FROM exams e
    JOIN subjects s ON e.subject_id = s.subject_id
    WHERE e.exam_id = ? 
    AND e.subject_id IN (
        SELECT subject_id FROM student_classes WHERE student_id = ?
    )
    AND e.exam_date >= CURDATE()
    AND NOT EXISTS (
        SELECT 1 FROM results r 
        WHERE r.exam_id = e.exam_id AND r.student_id = ?
    )
");
$stmt->bind_param("iii", $exam_id, $student_id, $student_id);
$stmt->execute();
$result = $stmt->get_result();
$exam_details = $result->fetch_assoc();
$stmt->close();

if (!$exam_details) {
    echo '<div class="exam-error"> This exam has already been attempted.</div>';
    exit();
}

// Fetch questions
$stmt = $conn->prepare("SELECT * FROM questions WHERE exam_id = ? ORDER BY RAND() LIMIT 10");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    if ($row['question_type'] === 'MCQ') {
        $row['options'] = json_decode($row['options'], true);
    }
    $questions[] = $row;
}
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $score = 0;
    $total_marks = 0;

    foreach ($questions as $question) {
        $qid = $question['question_id'];
        $total_marks += $question['marks'];
        $student_answer = $_POST['answer_' . $qid] ?? '';

        if ($student_answer === $question['correct_answer']) {
            $score += $question['marks'];
        }
    }

    $percentage = ($total_marks > 0) ? ($score / $total_marks) * 100 : 0;
    $grade = 'F';
    $status = 'Fail';

    if ($percentage >= 90) { $grade = 'A'; $status = 'Pass'; }
    elseif ($percentage >= 80) { $grade = 'B+'; $status = 'Pass'; }
    elseif ($percentage >= 70) { $grade = 'B'; $status = 'Pass'; }
    elseif ($percentage >= 60) { $grade = 'C+'; $status = 'Pass'; }
    elseif ($percentage >= 50) { $grade = 'C'; $status = 'Pass'; }
    elseif ($percentage >= 40) { $grade = 'D'; $status = 'Pass'; }

    // Save result
    $stmt = $conn->prepare("INSERT INTO results (student_id, subject_id, exam_id, marks, grade, status, score, submission_date)
                            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("iiiissi", $student_id, $exam_details['subject_id'], $exam_id, $score, $grade, $status, $score);
    
    if ($stmt->execute()) {
        header("Location: exam_result.php?exam_id=$exam_id");
        exit();
    } else {
        $message = "Error saving results: " . $stmt->error;
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($exam_details['exam_name']); ?> - Exam</title>

    <link rel="stylesheet" href="start_exam1.css">

    <style>
        .question { margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #ccc; }
        .option { margin: 5px 0; }
        textarea { width: 100%; min-height: 80px; }
        .submit-btn { margin-top: 20px; padding: 10px 20px; background-color: #27ae60; color: white; border: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h2><?php echo htmlspecialchars($exam_details['exam_name']); ?></h2>
        <p><strong>Subject:</strong> <?php echo htmlspecialchars($exam_details['subject_name']); ?></p>

        <?php if ($message): ?>
            <p style="color: red;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="post">
            <?php foreach ($questions as $index => $question): ?>
                <div class="question">
                    <h3>Q<?php echo $index + 1; ?>: <?php echo htmlspecialchars($question['question_text']); ?></h3>
                    <?php if ($question['question_type'] === 'MCQ'): ?>
                        <?php foreach ($question['options'] as $key => $val): ?>
                            <div class="option">
                                <label>
                                    <input type="radio" name="answer_<?php echo $question['question_id']; ?>" value="<?php echo $key; ?>" required>
                                    <?php echo htmlspecialchars($val); ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <textarea name="answer_<?php echo $question['question_id']; ?>" required></textarea>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <button type="submit" class="submit-btn">Submit Exam</button>
        </form>
    </div>
</body>
</html>
