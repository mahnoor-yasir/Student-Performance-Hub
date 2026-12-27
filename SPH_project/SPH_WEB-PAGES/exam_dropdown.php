<?php
session_start();
include_once 'db_connect.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Teacher') {
 header("Location: login.php");
 exit();
}

$teacher_id = $_SESSION['user_id'];
$exams = [];

$stmt = $conn->prepare("SELECT e.exam_id, e.exam_name, e.exam_date, s.subject_name
 FROM exams e
JOIN subjects s ON e.subject_id = s.subject_id
JOIN teacher_subjects ts ON s.subject_id = ts.subject_id
WHERE ts.teacher_id = ?
 ORDER BY e.exam_date DESC");

if ($stmt) {
 $stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
 while ($row = $result->fetch_assoc()) {
$exams[] = $row;
}
$stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
<title>My Exams</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>My Exams</h2>


        <h3>Select an Exam</h3>
<form action="exam_controller_dashboard.php" method="GET">
    <label for="exam_id">Select Exam:</label>
    <select name="exam_id" id="exam_id" required>
        <option value="">-- Select Exam --</option>
        <?php foreach ($exams as $exam): ?>
            <option value="<?php echo htmlspecialchars($exam['exam_id']); ?>"
                <?php echo (isset($_GET['exam_id']) && $_GET['exam_id'] == $exam['exam_id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($exam['exam_name']) . " (" . htmlspecialchars($exam['exam_date']) . ")"; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">View</button>
</form>


 <?php if (empty($exams)): ?>
 <p>No exams found.</p>
 <?php else: ?>
 <form method="GET" action="manage_teacher_exams.php">
<label for="exam_id">Select an Exam:</label>
<select name="exam_id" id="exam_id" required>
 <?php foreach ($exams as $exam): ?>
 <option value="<?= $exam['exam_id'] ?>">
<?= htmlspecialchars($exam['exam_name']) ?> (<?= $exam['subject_name'] ?> - <?= $exam['exam_date'] ?>)
</option>
<?php endforeach; ?>
</select>
 <button type="submit">Manage This Exam</button>
</form>
 <?php endif; ?>
</body>
</html>
