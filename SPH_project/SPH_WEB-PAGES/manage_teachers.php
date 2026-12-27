<?php
session_start();
include_once 'db_connect.php'; // Include the database connection file

// Check if user is logged in and is an Admin
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$message = '';
$teachers = [];
$teacher_to_edit = null;

// --- Handle CRUD Operations (Similar to manage_users, but specifically for Teachers) ---

// Add New Teacher (Essentially adding a user with role 'Teacher')
if (isset($_POST['add_teacher'])) {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $teacher_role_id = null;

    // Get the role_id for 'Teacher'
    $stmt_role = $conn->prepare("SELECT role_id FROM roles WHERE role_name = 'Teacher'");
    if ($stmt_role) {
        $stmt_role->execute();
        $result_role = $stmt_role->get_result();
        if ($row = $result_role->fetch_assoc()) {
            $teacher_role_id = $row['role_id'];
        }
        $stmt_role->close();
    }

    if (!empty($username) && !empty($email) && !empty($password) && $teacher_role_id !== null) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role_id) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssi", $username, $email, $hashed_password, $teacher_role_id);
            if ($stmt->execute()) {
                $message = "Teacher '" . htmlspecialchars($username) . "' added successfully!";
            } else {
                $message = "Error adding teacher: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "Error preparing add teacher statement: " . $conn->error;
        }
    } else {
        $message = "All fields are required to add a teacher, and 'Teacher' role must exist.";
    }
}

// Update Teacher (Update user with role 'Teacher')
if (isset($_POST['update_teacher'])) {
    $user_id = $_POST['user_id'] ?? '';
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? ''; // Optional password update

    if (!empty($user_id) && !empty($username) && !empty($email)) {
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, password = ? WHERE user_id = ? AND role_id = (SELECT role_id FROM roles WHERE role_name = 'Teacher')");
            if ($stmt) {
                $stmt->bind_param("sssi", $username, $email, $hashed_password, $user_id);
            }
        } else {
            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE user_id = ? AND role_id = (SELECT role_id FROM roles WHERE role_name = 'Teacher')");
            if ($stmt) {
                $stmt->bind_param("ssi", $username, $email, $user_id);
            }
        }

        if ($stmt) {
            if ($stmt->execute()) {
                $message = "Teacher ID " . htmlspecialchars($user_id) . " updated successfully!";
            } else {
                $message = "Error updating teacher: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "Error preparing update teacher statement: " . $conn->error;
        }
    } else {
        $message = "All required fields must be filled to update a teacher.";
    }
}

// Delete Teacher
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $user_id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ? AND role_id = (SELECT role_id FROM roles WHERE role_name = 'Teacher')");
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        if ($stmt->execute()) {
            $message = "Teacher ID " . htmlspecialchars($user_id) . " deleted successfully!";
        } else {
            $message = "Error deleting teacher: " . $stmt->error;
        }
        $stmt->close();
        header("Location: manage_teachers.php?msg=" . urlencode($message));
        exit();
    } else {
        $message = "Error preparing delete teacher statement: " . $conn->error;
    }
}

// Fetch teacher for editing
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $edit_teacher_id = $_GET['id'];
    $stmt_get_teacher = $conn->prepare("SELECT user_id, username, email FROM users WHERE user_id = ? AND role_id = (SELECT role_id FROM roles WHERE role_name = 'Teacher')");
    if ($stmt_get_teacher) {
        $stmt_get_teacher->bind_param("i", $edit_teacher_id);
        $stmt_get_teacher->execute();
        $result_get_teacher = $stmt_get_teacher->get_result();
        $teacher_to_edit = $result_get_teacher->fetch_assoc();
        $stmt_get_teacher->close();
    } else {
        $message = "Error preparing get teacher for edit statement: " . $conn->error;
    }
}

// Fetch all teachers for display
$stmt_fetch_teachers = $conn->prepare("SELECT u.user_id, u.username, u.email
                                        FROM users u
                                        JOIN roles r ON u.role_id = r.role_id
                                        WHERE r.role_name = 'Teacher'
                                        ORDER BY u.user_id ASC");
if ($stmt_fetch_teachers) {
    $stmt_fetch_teachers->execute();
    $result_teachers = $stmt_fetch_teachers->get_result();
    while ($row = $result_teachers->fetch_assoc()) {
        $teachers[] = $row;
    }
    $stmt_fetch_teachers->close();
} else {
    $message = "Error fetching teachers: " . $conn->error;
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Teachers</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin-management-style.css">
    <script>
        function confirmDelete(userId) {
            if (confirm("Are you sure you want to delete Teacher ID " + userId + "? This action cannot be undone.")) {
                window.location.href = 'manage_teachers.php?action=delete&id=' + userId;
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
        <h2>Manage Teachers</h2>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <h3><?php echo ($teacher_to_edit ? 'Edit Teacher' : 'Add New Teacher'); ?></h3>
        <form action="manage_teachers.php" method="POST" class="teacher-form">
            <?php if ($teacher_to_edit): ?>
                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($teacher_to_edit['user_id']); ?>">
            <?php endif; ?>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($teacher_to_edit['username'] ?? ''); ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($teacher_to_edit['email'] ?? ''); ?>" required>

            <label for="password">Password: <?php echo ($teacher_to_edit ? '(Leave blank to keep current)' : ''); ?></label>
            <input type="password" id="password" name="password">

            <button type="submit" name="<?php echo ($teacher_to_edit ? 'update_teacher' : 'add_teacher'); ?>">
                <?php echo ($teacher_to_edit ? 'Update Teacher' : 'Add Teacher'); ?>
            </button>
            <?php if ($teacher_to_edit): ?>
                <a href="manage_teachers.php" class="cancel-btn">Cancel Edit</a>
            <?php endif; ?>
        </form>

        <hr>

        <h3>Existing Teachers</h3>
        <?php if (empty($teachers)): ?>
            <p>No teachers found in the system.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($teachers as $teacher): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($teacher['user_id']); ?></td>
                        <td><?php echo htmlspecialchars($teacher['username']); ?></td>
                        <td><?php echo htmlspecialchars($teacher['email']); ?></td>
                        <td class="actions">
                            <a href="manage_teachers.php?action=edit&id=<?php echo htmlspecialchars($teacher['user_id']); ?>" class="edit-btn">Edit</a>
                            <button onclick="confirmDelete(<?php echo htmlspecialchars($teacher['user_id']); ?>)" class="delete-btn">Delete</button>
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