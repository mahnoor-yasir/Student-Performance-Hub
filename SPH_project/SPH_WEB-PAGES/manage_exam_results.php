<?php
session_start();
include_once 'db_connect.php'; // Include the database connection file

// Check if user is logged in and is an Admin
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$message = '';
$results = [];

// Handle Result Approval/Status Change (similar to approve_results.php)
if (isset($_POST['update_status'])) {
    $result_id = $_POST['result_id'] ?? '';
    $new_status = $_POST['new_status'] ?? '';

    if (!empty($result_id) && !empty($new_status)) {
        $stmt = $conn->prepare("UPDATE results SET status = ? WHERE result_id = ?");
        if ($stmt) {
            $stmt->bind_param("si", $new_status, $result_id);
            if ($stmt->execute()) {
                $message = "Result ID " . htmlspecialchars($result_id) . " status updated to " . htmlspecialchars($new_status) . " successfully!";
            } else {
                $message = "Error updating status: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "Error preparing update status statement: " . $conn->error;
        }
    } else {
        $message = "Result ID and new status are required to update a result.";
    }
}

// Fetch all results, joining with users (for student name) and exams (for exam name)
$stmt = $conn->prepare("SELECT r.result_id, u.username AS student_name, e.exam_name, r.score, r.status, r.submission_date
                        FROM results r
                        JOIN users u ON r.student_id = u.user_id
                        JOIN exams e ON r.exam_id = e.exam_id
                        ORDER BY r.submission_date DESC");
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }
    $stmt->close();
} else {
    $message = "Error fetching exam results: " . $conn->error;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Exam Results</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin-management-style.css"> </head>
<body>
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo htmlspecialchars($_SESSION['role']); ?>)!</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="container">
        <h2>Manage Exam Results</h2>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($results)): ?>
            <p>No exam results have been submitted yet.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Result ID</th>
                        <th>Student Name</th>
                        <th>Exam Name</th>
                        <th>Score</th>
                        <th>Status</th>
                        <th>Submission Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $res): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($res['result_id']); ?></td>
                        <td><?php echo htmlspecialchars($res['student_name']); ?></td>
                        <td><?php echo htmlspecialchars($res['exam_name']); ?></td>
                        <td><?php echo htmlspecialchars($res['score']); ?></td>
                        <td><?php echo htmlspecialchars($res['status']); ?></td>
                        <td><?php echo htmlspecialchars($res['submission_date']); ?></td>
                        <td class="actions">
                            <form action="manage_exam_results.php" method="POST" style="display:inline;">
                                <input type="hidden" name="result_id" value="<?php echo htmlspecialchars($res['result_id']); ?>">
                                <select name="new_status" required>
                                    <option value="Approved" <?php echo ($res['status'] == 'Approved' ? 'selected' : ''); ?>>Approved</option>
                                    <option value="Pending" <?php echo ($res['status'] == 'Pending' || $res['status'] == 'Awaiting Approval' ? 'selected' : ''); ?>>Pending</option>
                                    <option value="Rejected" <?php echo ($res['status'] == 'Rejected' ? 'selected' : ''); ?>>Rejected</option>
                                </select>
                                <button type="submit" name="update_status" class="edit-btn">Update</button>
                            </form>
                            </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="back-link">
            <a href="admin_dashboard.php">← Back to Admin Dashboard</a>
        </div>
    </div>
</body>
</html>