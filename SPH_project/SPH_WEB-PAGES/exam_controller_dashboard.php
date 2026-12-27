<?php
session_start();
include_once 'db_connect.php'; // Include the database connection file

// Database connection details
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "Result_Management_System_SPH";

// Check if user is logged in and is authorized (Admin, Teacher, or Exam Controller)
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true ||
    (!in_array($_SESSION['role'], ['Admin', 'Teacher', 'Exam Controller']))) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = ''; // For success/error messages

// --- Handle CRUD Operations ---

// Add New Exam
if (isset($_POST['add_exam'])) {
    $exam_name = $_POST['exam_name'] ?? '';
    $exam_date = $_POST['exam_date'] ?? '';

    if (!empty($exam_name) && !empty($exam_date)) {
        $stmt = $conn->prepare("INSERT INTO exams (exam_name, exam_date) VALUES (?, ?)");
        if ($stmt) {
            $stmt->bind_param("ss", $exam_name, $exam_date);
            if ($stmt->execute()) {
                $message = "Exam '" . htmlspecialchars($exam_name) . "' added successfully!";
            } else {
                $message = "Error adding exam: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "Error preparing add statement: " . $conn->error;
        }
    } else {
        $message = "Exam name and date are required to add an exam.";
    }
}

// Edit Existing Exam
if (isset($_POST['update_exam'])) {
    $exam_id = $_POST['exam_id'] ?? '';
    $exam_name = $_POST['exam_name'] ?? '';
    $exam_date = $_POST['exam_date'] ?? '';

    if (!empty($exam_id) && !empty($exam_name) && !empty($exam_date)) {
        $stmt = $conn->prepare("UPDATE exams SET exam_name = ?, exam_date = ? WHERE exam_id = ?");
        if ($stmt) {
            $stmt->bind_param("ssi", $exam_name, $exam_date, $exam_id);
            if ($stmt->execute()) {
                $message = "Exam ID " . htmlspecialchars($exam_id) . " updated successfully!";
            } else {
                $message = "Error updating exam: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "Error preparing update statement: " . $conn->error;
        }
    } else {
        $message = "All fields are required to update an exam.";
    }
}

// Delete Exam
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $exam_id = $_GET['id'];

    // Optional: Add a check if there are any results associated with this exam
    // If so, you might want to prevent deletion or ask for confirmation to delete cascade.
    // For simplicity, we'll proceed with deletion here.

    $stmt = $conn->prepare("DELETE FROM exams WHERE exam_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $exam_id);
        if ($stmt->execute()) {
            $message = "Exam ID " . htmlspecialchars($exam_id) . " deleted successfully!";
        } else {
            $message = "Error deleting exam: " . $stmt->error . " (Perhaps there are associated results or other data preventing deletion)";
        }
        $stmt->close();
        // Redirect to clear the GET parameters after deletion
        header("Location: exam_controller_dashboard.php?msg=" . urlencode($message));
        exit();
    } else {
        $message = "Error preparing delete statement: " . $conn->error;
    }
}

// Check for messages from redirection (e.g., after deletion)
if (isset($_GET['msg'])) {
    $message = htmlspecialchars($_GET['msg']);
}


// --- Fetch All Exams for Display ---
$exams = [];
$stmt_fetch_exams = $conn->prepare("SELECT exam_id, exam_name, exam_date FROM exams ORDER BY exam_date DESC");
if ($stmt_fetch_exams) {
    $stmt_fetch_exams->execute();
    $result_exams = $stmt_fetch_exams->get_result();
    while ($row = $result_exams->fetch_assoc()) {
        $exams[] = $row;
    }
    $stmt_fetch_exams->close();
} else {
    $message = "Error fetching exams: " . $conn->error;
}

// --- Fetch Exam for Editing if 'action=edit' is set ---
$exam_to_edit = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $edit_exam_id = $_GET['id'];
    $stmt_get_exam = $conn->prepare("SELECT exam_id, exam_name, exam_date FROM exams WHERE exam_id = ?");
    if ($stmt_get_exam) {
        $stmt_get_exam->bind_param("i", $edit_exam_id);
        $stmt_get_exam->execute();
        $result_get_exam = $stmt_get_exam->get_result();
        $exam_to_edit = $result_get_exam->fetch_assoc();
        $stmt_get_exam->close();
    } else {
        $message = "Error preparing get exam for edit statement: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Management</title>
     
    <link rel="stylesheet" href="exam-controller-dashboard-style.css">
    <script>
        function confirmDelete(examId) {
            if (confirm("Are you sure you want to delete Exam ID " + examId + "? This action cannot be undone.")) {
                window.location.href = 'exam_controller_dashboard.php?action=delete&id=' + examId;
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
        <h2>Exam Management Dashboard</h2>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <h3><?php echo ($exam_to_edit ? 'Edit Exam' : 'Add New Exam'); ?></h3>
        <form action="exam_controller_dashboard.php" method="POST" class="exam-form">
            <?php if ($exam_to_edit): ?>
                <input type="hidden" name="exam_id" value="<?php echo htmlspecialchars($exam_to_edit['exam_id']); ?>">
            <?php endif; ?>

            <label for="exam_name">Exam Name:</label>
            <input type="text" id="exam_name" name="exam_name" value="<?php echo htmlspecialchars($exam_to_edit['exam_name'] ?? ''); ?>" required>

            <label for="exam_date">Exam Date:</label>
            <input type="date" id="exam_date" name="exam_date" value="<?php echo htmlspecialchars($exam_to_edit['exam_date'] ?? ''); ?>" required>

            <button type="submit" name="<?php echo ($exam_to_edit ? 'update_exam' : 'add_exam'); ?>">
                <?php echo ($exam_to_edit ? 'Update Exam' : 'Add Exam'); ?>
            </button>
            <?php if ($exam_to_edit): ?>
                <a href="exam_controller_dashboard.php" class="cancel-btn">Cancel Edit</a>
            <?php endif; ?>
        </form>



        <h2>Existing Exams</h2>
        <?php if (empty($exams)): ?>
            <p>No exams created yet. Use the form above to add one!</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Exam Name</th>
                        <th>Exam Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($exams as $exam): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($exam['exam_id']); ?></td>
                        <td><?php echo htmlspecialchars($exam['exam_name']); ?></td>
                        <td><?php echo htmlspecialchars($exam['exam_date']); ?></td>
                        <td class="actions">
                            <a href="exam_controller_dashboard.php?action=edit&id=<?php echo htmlspecialchars($exam['exam_id']); ?>" class="edit-btn">Edit</a>
                            <button onclick="confirmDelete(<?php echo htmlspecialchars($exam['exam_id']); ?>)" class="delete-btn">Delete</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <h2>Other Links</h2>
        <div class="links-grid">
            <a href="manage_questions.php" class="other-link">Manage Questions </a>
         <!--  <a href="add_question.php">Add New Question</a>-->
            <a href="view_all_exam_results.php" class="other-link">View All Exam Results </a>
            <a href="approve_results.php" class="other-link">Approve Student Results </a>
           <!-- <a href="view_all_results.php" class="quick-link">View All Student Results</a>-->
        </div>

    </div>
</body>
</html>