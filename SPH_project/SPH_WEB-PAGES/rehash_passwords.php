<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Result_Management_System_SPH";

// Connect to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get all users
$sql = "SELECT user_id, password FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $user_id = $row['user_id'];
        $plain_password = $row['password'];

        // Check if it's already hashed (starts with $2y$)
        if (strpos($plain_password, '$2y$') !== 0) {
            $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

            // Update the user password in database
            $update_sql = "UPDATE users SET password = ? WHERE user_id = ?";
            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param("si", $hashed_password, $user_id);
            $stmt->execute();
        }
    }
    echo "All plain-text passwords have been hashed successfully.";
} else {
    echo "No users found.";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="style.css">
       <link rel="stylesheet" href="available_exams.css">
     

</head>
<body>
    
</body>
</html>