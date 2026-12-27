<?php
session_start();
include_once 'db_connect.php'; // Include the database connection file

// Check if user is logged in and is an Admin
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$message = '';
$site_name = '';
$email_contact = '';

// Fetch existing settings
$query = "SELECT * FROM settings LIMIT 1";
$result = $conn->query($query);
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $site_name = $row['site_name'];
    $email_contact = $row['email_contact'];
}

// Update settings if form is submitted
if (isset($_POST['save_settings'])) {
    $new_site_name = trim($_POST['site_name']);
    $new_email_contact = trim($_POST['email_contact']);

    // Update the settings in the database
    $stmt = $conn->prepare("UPDATE settings SET site_name = ?, email_contact = ? WHERE id = 1");
    $stmt->bind_param("ss", $new_site_name, $new_email_contact);

    if ($stmt->execute()) {
        $message = "Settings saved successfully!";
        $site_name = $new_site_name;
        $email_contact = $new_email_contact;
    } else {
        $message = "Error saving settings: " . $stmt->error;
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
    <title>System Settings</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin-management-style.css"> </head>
<body>
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo htmlspecialchars($_SESSION['role']); ?>)!</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="container">
        <h2>System Settings</h2>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <p>This page will contain various system-wide configuration options.</p>

       <form action="system_settings.php" method="POST" class="settings-form">
    <label for="site_name">Site Name:</label>
    <input type="text" id="site_name" name="site_name" value="<?php echo htmlspecialchars($site_name); ?>" placeholder="e.g., School X LMS" required>

    <label for="email_contact">Support Email:</label>
    <input type="email" id="email_contact" name="email_contact" value="<?php echo htmlspecialchars($email_contact); ?>" placeholder="e.g., info@schoolx.com" required>

    <button type="submit" name="save_settings">Save Settings</button>
</form>


        <div class="back-link">
            <a href="admin_dashboard.php">← Back to Admin Dashboard</a>
        </div>
    </div>
</body>
</html>