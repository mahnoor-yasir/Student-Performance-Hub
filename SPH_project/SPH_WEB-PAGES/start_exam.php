<?php
session_start();
include_once 'db_connect.php';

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
}

// Fetch questions for this exam
$stmt = $conn->prepare("
    SELECT * FROM questions 
    WHERE exam_id = ? 
    ORDER BY RAND() LIMIT 10
");

if ($stmt) {
    $stmt->bind_param("i", $exam_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        // Decode options for MCQ type questions
        if ($row['question_type'] === 'MCQ') {
            $row['options'] = json_decode($row['options'], true);
        }
        $questions[] = $row;
    }
    $stmt->close();
} else {
    $message = "Error fetching exam questions: " . $conn->error;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $score = 0;
    $total_marks = 0;
    
    // Calculate score
    foreach ($questions as $question) {
        $question_id = $question['question_id'];
        $total_marks += $question['marks'];
        
        if (isset($_POST['answer_'.$question_id]) && 
            $_POST['answer_'.$question_id] === $question['correct_answer']) {
            $score += $question['marks'];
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
    
    // Save results
    $stmt = $conn->prepare("
        INSERT INTO results (
            student_id, subject_id, exam_id, 
            marks, grade, status, score, submission_date
        ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    
    $stmt->bind_param("iiiissi", 
        $student_id, 
        $exam_details['subject_id'], 
        $exam_id,
        $score, 
        $grade, 
        $status, 
        $score
    );
    
    if ($stmt->execute()) {
        header("Location: exam_result.php?exam_id=".$exam_id);
        exit();
    } else {
        $message = "Error saving your exam results: " . $stmt->error;
    }
    $stmt->close();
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
        let timeLeft = 60 * 60; // 60 minutes in seconds
        
        function updateTimer() {
            const minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;
            seconds = seconds < 10 ? '0' + seconds : seconds;
            document.getElementById('timer').textContent = `${minutes}:${seconds}`;
            
            if (timeLeft <= 0) {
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
                    <?php $options = $question['options']; ?>
                    <div class="options">
                        <?php foreach ($options as $key => $value): ?>
                            <div class="option">
                                <input type="radio" 
                                       name="answer_<?php echo $question['question_id']; ?>" 
                                       id="q<?php echo $question['question_id'].'_'.$key; ?>" 
                                       value="<?php echo $key; ?>" required>
                                <label for="q<?php echo $question['question_id'].'_'.$key; ?>">
                                    <?php echo htmlspecialchars($value); ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <textarea name="answer_<?php echo $question['question_id']; ?>" 
                              placeholder="Type your answer here..." required></textarea>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
            
            <button type="submit" class="submit-btn">Submit Exam</button>
        </form>
    </div>
</body>
</html>
