<?php
session_start();
include_once 'db_connect.php'; // Include the database connection file

// Check if user is logged in and is authorized (Admin or Exam Controller)
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true ||
    (!in_array($_SESSION['role'], ['Admin', 'Exam Controller']))) {
    header("Location: login.php");
    exit();
}

$message = '';

// Handle Result Approval/Status Change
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


// Fetch results pending approval (or all results for review)
$results_to_approve = [];
$stmt = $conn->prepare("SELECT r.result_id, u.username AS student_name, e.exam_name, r.score, r.status, r.submission_date
                        FROM results r
                        JOIN users u ON r.student_id = u.user_id
                        JOIN exams e ON r.exam_id = e.exam_id
                        WHERE r.status = 'Pending' OR r.status = 'Awaiting Approval' -- Adjust status names as per your DB
                        ORDER BY r.submission_date ASC");
// If you want to show ALL results and allow status change, remove the WHERE clause
// and modify the query and form accordingly.
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $results_to_approve[] = $row;
    }
    $stmt->close();
} else {
    $message = "Error fetching results for approval: " . $conn->error;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approve Student Results</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="approve-results-style.css">     </head>
<body>
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo htmlspecialchars($_SESSION['role']); ?>)!</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="container">
        <h2>Approve Student Results</h2>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($results_to_approve)): ?>
            <p>No results currently awaiting approval.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Result ID</th>
                        <th>Student Name</th>
                        <th>Exam Name</th>
                        <th>Score</th>
                        <th>Current Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results_to_approve as $res): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($res['result_id']); ?></td>
                        <td><?php echo htmlspecialchars($res['student_name']); ?></td>
                        <td><?php echo htmlspecialchars($res['exam_name']); ?></td>
                        <td><?php echo htmlspecialchars($res['score']); ?></td>
                        <td><?php echo htmlspecialchars($res['status']); ?></td>
                        <td class="actions">
                            <form action="approve_results.php" method="POST" style="display:inline;">
                                <input type="hidden" name="result_id" value="<?php echo htmlspecialchars($res['result_id']); ?>">
                                <select name="new_status" required>
                                    <option value="Approved" <?php echo ($res['status'] == 'Approved' ? 'selected' : ''); ?>>Approve</option>
                                    <option value="Pending" <?php echo ($res['status'] == 'Pending' ? 'selected' : ''); ?>>Set Pending</option>
                                    <option value="Rejected" <?php echo ($res['status'] == 'Rejected' ? 'selected' : ''); ?>>Reject</option>
                                    </select>
                                <button type="submit" name="update_status" class="approve-btn">Update</button>
                            </form>
                        </td>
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