<?php
session_start();
include_once 'db_connect.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Teacher') {
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];
$message = "";

// Fetch subjects assigned to the teacher
$subjects = [];
$stmt = $conn->prepare("SELECT s.subject_id, s.subject_name FROM subjects s
                        JOIN teacher_subjects ts ON s.subject_id = ts.subject_id
                        WHERE ts.teacher_id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $subjects[] = $row;
}
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject_id = $_POST['subject_id'];
    $exam_name = $_POST['exam_name'];
    $exam_date = $_POST['exam_date'];

    $stmt = $conn->prepare("INSERT INTO exams (subject_id, exam_name, exam_date) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $subject_id, $exam_name, $exam_date);
    if ($stmt->execute()) {
        $message = "Exam created successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Exam</title>
    <link rel="stylesheet" href="create_exam_style.css">
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">

       <!--  <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="teacher-management-style.css">
    <link rel="stylesheet" href="teacher-dashboard-style.css">-->
    <link rel="stylesheet" href="create_exam_style.css">
</head>
<body>
    <div class="container">
        <h2>Create New Exam</h2>
        <?php if ($message): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Subject:</label>
            <select name="subject_id" required>
                <?php foreach ($subjects as $sub): ?>
                    <option value="<?= $sub['subject_id'] ?>"><?= htmlspecialchars($sub['subject_name']) ?></option>
                <?php endforeach; ?>
            </select><br>

            <label>Exam Name:</label>
            <input type="text" name="exam_name" required><br>

            <label>Exam Date:</label>
            <input type="date" name="exam_date" required><br>

            <input type="submit" value="Create Exam">
        </form>

        <a href="teacher_dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
