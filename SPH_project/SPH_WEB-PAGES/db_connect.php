<?php
// db_connect.php - Handles database connection

$servername = "localhost";
$username_db = "root"; // Your MySQL username
$password_db = "";     // Your MySQL password
$dbname = "Result_Management_System_SPH"; // Your database name

// Create connection
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Check connection
if ($conn->connect_error) {
    // Log the detailed error (for developer, not for end-user)
    error_log("Database Connection Failed: " . $conn->connect_error);
    // Display a generic error message to the user
    die("Connection to the database failed. Please try again later.");
}
?>



