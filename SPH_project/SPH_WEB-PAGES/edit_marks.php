<?php
session_start();
include_once 'db_connect.php'; // Make sure this connects with MySQLi

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Teacher') {
    header("Location: login.php");
    exit();
}

$message = '';
$current_marks = '';

if (isset($_GET['exam_id']) && isset($_GET['student_id'])) {
    $exam_id = $_GET['exam_id'];
    $student_id = $_GET['student_id'];

    // Fetch the current marks
    $stmt = $conn->prepare("SELECT marks FROM results WHERE exam_id = ? AND student_id = ?");
    $stmt->bind_param("ii", $exam_id, $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $current_marks = $row ? $row['marks'] : '';
    $stmt->close();

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $new_marks = $_POST['marks'];

        $update_stmt = $conn->prepare("UPDATE results SET marks = ? WHERE exam_id = ? AND student_id = ?");
        $update_stmt->bind_param("dii", $new_marks, $exam_id, $student_id);
        if ($update_stmt->execute()) {
            $message = "Marks updated successfully.";
            $current_marks = $new_marks; // Update the shown value
        } else {
            $message = "Failed to update marks.";
        }
        $update_stmt->close();
    }

} else {
    header("Location: teacher_dashboard.php");
    exit();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Marks</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Marks</h2>

        <?php if (!empty($message)) : ?>
            <div class="alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form action="edit_marks.php?exam_id=<?= $exam_id ?>&student_id=<?= $student_id ?>" method="POST">
            <label for="marks">Marks:</label>
            <input type="number" id="marks" name="marks" value="<?= htmlspecialchars($current_marks) ?>" step="0.01" required>
            <button type="submit">Update Marks</button>
        </form>

        <a href="manage_my_classes.php" class="back-link">Back to Results</a>
    </div>
</body>
</html>
