<?php
$servername = "localhost"; // Change if your database server is different
$username = "root"; // Default XAMPP username
$password = ""; // Default XAMPP password
$dbname = "Result_Management_System_SPH";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Welcome to SPH Result Management</title>
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #6a11cb, #2575fc);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            text-align: center;
        }

        .welcome-container {
            background: rgba(255, 255, 255, 0.2); /* Semi-transparent white */
            padding: 50px 30px;
            width: 100%;
            max-width: 600px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px); /* Frosted glass effect */
            -webkit-backdrop-filter: blur(10px); /* For Safari */
        }

        .welcome-container h1 {
            font-size: 3em;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.4);
        }

        .welcome-container p {
            font-size: 1.2em;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .welcome-container .btn-group a {
            display: inline-block;
            padding: 15px 30px;
            margin: 10px;
            background-color: #fff;
            color: #6a11cb;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1.1em;
            transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
        }

        .welcome-container .btn-group a:hover {
            background-color: #e0e0e0;
            transform: translateY(-3px);
        }

        .welcome-container .btn-group a.btn-login {
            background-color: #6a11cb;
            color: white;
            border: 2px solid #6a11cb;
        }

        .welcome-container .btn-group a.btn-login:hover {
            background-color: #5011a6;
            border-color: #5011a6;
        }

        .welcome-container .btn-group a.btn-register {
            background-color: transparent;
            color: #fff;
            border: 2px solid #fff;
        }

        .welcome-container .btn-group a.btn-register:hover {
            background-color: #fff;
            color: #6a11cb;
            border-color: #fff;
        }
    </style>
</head>
<body>

    <div class="welcome-container">
        <h1>Welcome to SPH Result Management</h1>
        <p>Your comprehensive solution for managing student results, exams, and academic records.</p>
        <div class="btn-group">
            <a href="login.php" class="btn-login">Login</a>
            <a href="register.php" class="btn-register">Register</a>
        </div>
    </div>

</body>
</html>