<?php
session_start();
include_once 'db_connect.php'; // Ensure this file establishes your $conn database connection

// Check authentication
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Student') {
    header("Location: login.php");
    exit();
}

// Check if exam_id is provided
if (!isset($_GET['exam_id'])) {
    header("Location: take_exam.php");
    exit();
}

$exam_id = $_GET['exam_id'];
$student_id = $_SESSION['user_id'];
$message = '';
$exam_details = [];
$questions = [];

// Verify student can take this exam
$stmt = $conn->prepare("
    SELECT e.*, s.subject_name
    FROM exams e
    JOIN subjects s ON e.subject_id = s.subject_id
    WHERE e.exam_id = ?
    AND e.exam_date >= CURDATE()
    AND NOT EXISTS (
        SELECT 1 FROM results r
        WHERE r.exam_id = e.exam_id AND r.student_id = ?
    )
");

if ($stmt) {
    $stmt->bind_param("ii", $exam_id, $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $exam_details = $result->fetch_assoc();
    $stmt->close();

    if (!$exam_details) {
        $message = "You cannot take this exam. It may have already been taken or is not available yet.";
        header("Location: take_exam.php?error=" . urlencode($message));
        exit();
    }
} else {
    $message = "Error verifying exam: " . $conn->error;
    header("Location: take_exam.php?error=" . urlencode($message)); // Redirect even on this error for consistency
    exit();
}

// Fetch questions for this exam
// We now fetch questions, and then for each MCQ/True-False question, fetch its options
$stmt_questions = $conn->prepare("
    SELECT question_id, question_text, question_type, marks
    FROM questions
    WHERE exam_id = ?
    ORDER BY RAND() LIMIT 10
");

if ($stmt_questions) {
    $stmt_questions->bind_param("i", $exam_id);
    $stmt_questions->execute();
    $result_questions = $stmt_questions->get_result();

    while ($q_row = $result_questions->fetch_assoc()) {
        $current_question_id = $q_row['question_id'];
        $q_row['options_data'] = []; // Initialize an array to hold options for this question

        // If it's an MCQ or True/False, fetch its options from the 'options' table
        if ($q_row['question_type'] === 'MCQ' || $q_row['question_type'] === 'True/False') {
            $stmt_options = $conn->prepare("SELECT option_id, option_text FROM options WHERE question_id = ? ORDER BY option_id ASC");
            if ($stmt_options) {
                $stmt_options->bind_param("i", $current_question_id);
                $stmt_options->execute();
                $result_options = $stmt_options->get_result();
                while ($opt_row = $result_options->fetch_assoc()) {
                    // Store options as an array of associative arrays
                    $q_row['options_data'][] = $opt_row;
                }
                $stmt_options->close();
            } else {
                error_log("Error fetching options for question " . $current_question_id . ": " . $conn->error);
            }
        }
        $questions[] = $q_row; // Add the question (with its options_data) to the main questions array
    }
    $stmt_questions->close();
} else {
    $message = "Error fetching exam questions: " . $conn->error;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $score = 0;
    $total_marks = 0; // Keeping this for calculation, but not inserting into DB if column doesn't exist

    // Fetch correct answers for all questions in this exam for scoring
    $correct_answers_map = [];
    $stmt_correct = $conn->prepare("
        SELECT q.question_id, q.question_type, q.marks, o.option_text AS correct_option_text
        FROM questions q
        LEFT JOIN options o ON q.question_id = o.question_id AND o.is_correct = 1
        WHERE q.exam_id = ?
    ");
    if ($stmt_correct) {
        $stmt_correct->bind_param("i", $exam_id);
        $stmt_correct->execute();
        $res_correct = $stmt_correct->get_result();
        while ($row_correct = $res_correct->fetch_assoc()) {
            $correct_answers_map[$row_correct['question_id']] = [
                'type' => $row_correct['question_type'],
                'correct_answer_text' => $row_correct['correct_option_text'], // This will be null for short answers if no correct option is explicitly set
                'marks' => $row_correct['marks']
            ];
        }
        $stmt_correct->close();
    } else {
        $message = "Error fetching correct answers for scoring: " . $conn->error;
        // Consider exiting here or preventing further processing if correct answers can't be fetched
    }

    // Calculate score
    foreach ($questions as $question_data) {
        $question_id = $question_data['question_id'];
        $question_type = $question_data['question_type'];
        $marks = $question_data['marks'];

        // Add marks to total_marks for all questions
        $total_marks += $marks;

        $student_answer = $_POST['answer_' . $question_id] ?? ''; // Get student's submitted answer

        if (isset($correct_answers_map[$question_id])) {
            $correct_info = $correct_answers_map[$question_id];

            if ($question_type === 'MCQ' || $question_type === 'True/False') {
                if (strtolower(trim($student_answer)) === strtolower(trim($correct_info['correct_answer_text'] ?? ''))) {
                    $score += $marks;
                }
            }
            // Short Answer questions are not auto-graded here.
        }
    }

    // Calculate grade
    $percentage = ($total_marks > 0) ? ($score / $total_marks) * 100 : 0;
    $grade = 'F';
    $status = 'Fail';

    if ($percentage >= 90) {
        $grade = 'A';
        $status = 'Pass';
    } elseif ($percentage >= 80) {
        $grade = 'B+';
        $status = 'Pass';
    } elseif ($percentage >= 70) {
        $grade = 'B';
        $status = 'Pass';
    } elseif ($percentage >= 60) {
        $grade = 'C+';
        $status = 'Pass';
    } elseif ($percentage >= 50) {
        $grade = 'C';
        $status = 'Pass';
    } elseif ($percentage >= 40) {
        $grade = 'D';
        $status = 'Pass';
    }

    // Save results - MODIFIED TO MATCH YOUR EXISTING `results` TABLE COLUMNS
    $stmt_insert_result = $conn->prepare("
        INSERT INTO results (
            student_id, subject_id, exam_id,
            marks, grade, status, score, submission_date
        ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    if ($stmt_insert_result) {
        $stmt_insert_result->bind_param("iiiissi", // No 'i' for total_marks anymore
            $student_id,
            $exam_details['subject_id'],
            $exam_id,
            $score, // This goes to 'marks' column
            $grade,
            $status,
            $score  // This goes to 'score' column
        );

        if ($stmt_insert_result->execute()) {
            header("Location: exam_result.php?exam_id=" . $exam_id); // UNCOMMENTED THIS LINE
            exit(); // UNCOMMENTED THIS LINE
        } else {
            $message = "Error saving your exam results: " . $stmt_insert_result->error;
        }
        $stmt_insert_result->close();
    } else {
        $message = "Error preparing result insertion statement: " . $conn->error;
    }

}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam: <?php echo htmlspecialchars($exam_details['exam_name']); ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="student-dashboard-style.css">
    <link rel="stylesheet" href="exam-style.css">
    <style>
        /* Your CSS styles here */
        .timer {
            background-color: #e74c3c;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 1.2rem;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 20px;
        }

        .question {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .options {
            margin-left: 20px;
        }

        .option {
            margin-bottom: 10px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .option:hover {
            background-color: #e9ecef;
        }

        .option input {
            margin-right: 10px;
        }

        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            min-height: 100px;
            resize: vertical;
        }

        .submit-btn {
            background: linear-gradient(135deg, #27ae60, #219653);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 20px;
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, #219653, #27ae60);
        }
    </style>
    <script>
        // Timer functionality
        let timeLeft = 60 * 60; // 60 minutes in seconds (you can fetch exam duration from database too)

        function updateTimer() {
            const minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;
            seconds = seconds < 10 ? '0' + seconds : seconds;
            document.getElementById('timer').textContent = `${minutes}:${seconds}`;

            if (timeLeft <= 0) {
                // Auto-submit the form when timer runs out
                document.getElementById('exam-form').submit();
            } else {
                timeLeft--;
                setTimeout(updateTimer, 1000);
            }
        }

        window.onload = function() {
            updateTimer();
        };
    </script>
</head>
<body>
    <div class="header">
        <h1><?php echo htmlspecialchars($exam_details['exam_name']); ?></h1>
        <div class="timer" id="timer"></div>
    </div>

    <div class="container">
        <p>Subject: <?php echo htmlspecialchars($exam_details['subject_name']); ?></p>

        <?php if (!empty($message)): ?>
            <div class="message error"><?php echo $message; ?></div>
        <?php endif; ?>

        <form id="exam-form" method="POST">
            <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">

            <?php foreach ($questions as $index => $question): ?>
            <div class="question">
                <h3>Question <?php echo $index + 1; ?></h3>
                <p><?php echo htmlspecialchars($question['question_text']); ?></p>

                <?php if ($question['question_type'] === 'MCQ'): ?>
                    <div class="options">
                        <?php
                        // Check if options_data exists and is an array before looping
                        // This comes from the JOIN with the 'options' table
                        if (!empty($question['options_data']) && is_array($question['options_data'])):
                            foreach ($question['options_data'] as $option):
                        ?>
                                <div class="option">
                                    <input type="radio"
                                           name="answer_<?php echo $question['question_id']; ?>"
                                           id="q<?php echo $question['question_id'].'_'.$option['option_id']; ?>"
                                           value="<?php echo htmlspecialchars($option['option_text']); ?>" required>
                                    <label for="q<?php echo $question['question_id'].'_'.$option['option_id']; ?>">
                                        <?php echo htmlspecialchars($option['option_text']); ?>
                                    </label>
                                </div>
                        <?php
                            endforeach;
                        else:
                            echo '<p>No options found for this MCQ. Please contact admin to add options or verify database.</p>';
                        endif;
                        ?>
                    </div>
                <?php elseif ($question['question_type'] === 'True/False'): ?>
                    <div class="options">
                        <?php
                        // For True/False, we try to fetch options. If none exist (legacy), hardcode True/False radio buttons.
                        if (!empty($question['options_data']) && is_array($question['options_data'])):
                            foreach ($question['options_data'] as $option):
                        ?>
                                <div class="option">
                                    <input type="radio"
                                           name="answer_<?php echo $question['question_id']; ?>"
                                           id="q<?php echo $question['question_id'].'_'.$option['option_id']; ?>"
                                           value="<?php echo htmlspecialchars($option['option_text']); ?>" required>
                                    <label for="q<?php echo $question['question_id'].'_'.$option['option_id']; ?>">
                                        <?php echo htmlspecialchars($option['option_text']); ?>
                                    </label>
                                </div>
                        <?php
                            endforeach;
                        else:
                            // Fallback: If no options are found in the DB for T/F, provide standard radio buttons.
                            // This ensures True/False questions always have options.
                        ?>
                            <div class="option">
                                <input type="radio"
                                       name="answer_<?php echo $question['question_id']; ?>"
                                       id="q<?php echo $question['question_id'].'_true'; ?>"
                                       value="True" required>
                                <label for="q<?php echo $question['question_id'].'_true'; ?>">True</label>
                            </div>
                            <div class="option">
                                <input type="radio"
                                       name="answer_<?php echo $question['question_id']; ?>"
                                       id="q<?php echo $question['question_id'].'_false'; ?>"
                                       value="False" required>
                                <label for="q<?php echo $question['question_id'].'_false'; ?>">False</label>
                            </div>
                        <?php
                        endif;
                        ?>
                    </div>
                <?php elseif ($question['question_type'] === 'Short Answer'): ?>
                    <textarea name="answer_<?php echo $question['question_id']; ?>"
                              placeholder="Type your answer here..." required></textarea>
                <?php else: // Fallback for any other unexpected question types ?>
                    <p>Unsupported question type: <?php echo htmlspecialchars($question['question_type']); ?></p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>

            <button type="submit" class="submit-btn">Submit Exam</button>
        </form>
    </div>
</body>
</html>
