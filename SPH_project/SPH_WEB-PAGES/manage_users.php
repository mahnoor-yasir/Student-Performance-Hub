<?php
session_start();
include_once 'db_connect.php'; // Include the database connection file

// Check if user is logged in and is an Admin
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$message = '';
$users = [];
$user_to_edit = null;

// --- Handle CRUD Operations ---

// Add New User
if (isset($_POST['add_user'])) {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role_id = $_POST['role_id'] ?? '';

    if (!empty($username) && !empty($email) && !empty($password) && !empty($role_id)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role_id) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssi", $username, $email, $hashed_password, $role_id);
            if ($stmt->execute()) {
                $message = "User '" . htmlspecialchars($username) . "' added successfully!";
            } else {
                $message = "Error adding user: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "Error preparing add user statement: " . $conn->error;
        }
    } else {
        $message = "All fields are required to add a user.";
    }
}

// Update User
if (isset($_POST['update_user'])) {
    $user_id = $_POST['user_id'] ?? '';
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? ''; // Optional password update
    $role_id = $_POST['role_id'] ?? '';

    if (!empty($user_id) && !empty($username) && !empty($email) && !empty($role_id)) {
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, password = ?, role_id = ? WHERE user_id = ?");
            if ($stmt) {
                $stmt->bind_param("sssi", $username, $email, $hashed_password, $role_id, $user_id);
            }
        } else {
            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, role_id = ? WHERE user_id = ?");
            if ($stmt) {
                $stmt->bind_param("ssii", $username, $email, $role_id, $user_id);
            }
        }

        if ($stmt) {
            if ($stmt->execute()) {
                $message = "User ID " . htmlspecialchars($user_id) . " updated successfully!";
            } else {
                $message = "Error updating user: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "Error preparing update user statement: " . $conn->error;
        }
    } else {
        $message = "All required fields must be filled to update a user.";
    }
}

// Delete User
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $user_id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        if ($stmt->execute()) {
            $message = "User ID " . htmlspecialchars($user_id) . " deleted successfully!";
        } else {
            $message = "Error deleting user: " . $stmt->error;
        }
        $stmt->close();
        header("Location: manage_users.php?msg=" . urlencode($message));
        exit();
    } else {
        $message = "Error preparing delete user statement: " . $conn->error;
    }
}

// Fetch user for editing if 'action=edit' is set
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $edit_user_id = $_GET['id'];
    $stmt_get_user = $conn->prepare("SELECT user_id, username, email, role_id FROM users WHERE user_id = ?");
    if ($stmt_get_user) {
        $stmt_get_user->bind_param("i", $edit_user_id);
        $stmt_get_user->execute();
        $result_get_user = $stmt_get_user->get_result();
        $user_to_edit = $result_get_user->fetch_assoc();
        $stmt_get_user->close();
    } else {
        $message = "Error preparing get user for edit statement: " . $conn->error;
    }
}

// Fetch all users for display
$stmt_fetch_users = $conn->prepare("SELECT u.user_id, u.username, u.email, r.role_name
                                    FROM users u
                                    JOIN roles r ON u.role_id = r.role_id
                                    ORDER BY u.user_id ASC");
if ($stmt_fetch_users) {
    $stmt_fetch_users->execute();
    $result_users = $stmt_fetch_users->get_result();
    while ($row = $result_users->fetch_assoc()) {
        $users[] = $row;
    }
    $stmt_fetch_users->close();
} else {
    $message = "Error fetching users: " . $conn->error;
}

// Fetch roles for dropdown
$roles = [];
$stmt_roles = $conn->prepare("SELECT role_id, role_name FROM roles ORDER BY role_name ASC");
if ($stmt_roles) {
    $stmt_roles->execute();
    $result_roles = $stmt_roles->get_result();
    while ($row = $result_roles->fetch_assoc()) {
        $roles[] = $row;
    }
    $stmt_roles->close();
} else {
    $message .= "Error fetching roles: " . $conn->error;
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link rel="stylesheet" href="style.css">                   <link rel="stylesheet" href="admin-management-style.css"> <script>
        function confirmDelete(userId) {
            if (confirm("Are you sure you want to delete User ID " + userId + "? This action cannot be undone.")) {
                window.location.href = 'manage_users.php?action=delete&id=' + userId;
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
        <h2>Manage Users</h2>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <h3><?php echo ($user_to_edit ? 'Edit User' : 'Add New User'); ?></h3>
        <form action="manage_users.php" method="POST" class="user-form">
            <?php if ($user_to_edit): ?>
                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_to_edit['user_id']); ?>">
            <?php endif; ?>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user_to_edit['username'] ?? ''); ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user_to_edit['email'] ?? ''); ?>" required>

            <label for="password">Password: <?php echo ($user_to_edit ? '(Leave blank to keep current)' : ''); ?></label>
            <input type="password" id="password" name="password">

            <label for="role_id">Role:</label>
            <select id="role_id" name="role_id" required>
                <?php foreach ($roles as $role): ?>
                    <option value="<?php echo htmlspecialchars($role['role_id']); ?>"
                        <?php echo ($user_to_edit && $user_to_edit['role_id'] == $role['role_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($role['role_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" name="<?php echo ($user_to_edit ? 'update_user' : 'add_user'); ?>">
                <?php echo ($user_to_edit ? 'Update User' : 'Add User'); ?>
            </button>
            <?php if ($user_to_edit): ?>
                <a href="manage_users.php" class="cancel-btn">Cancel Edit</a>
            <?php endif; ?>
        </form>

        <hr>

        <h3>Existing Users</h3>
        <?php if (empty($users)): ?>
            <p>No users found in the system.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['user_id']); ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['role_name']); ?></td>
                        <td class="actions">
                            <a href="manage_users.php?action=edit&id=<?php echo htmlspecialchars($user['user_id']); ?>" class="edit-btn">Edit</a>
                            <button onclick="confirmDelete(<?php echo htmlspecialchars($user['user_id']); ?>)" class="delete-btn">Delete</button>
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