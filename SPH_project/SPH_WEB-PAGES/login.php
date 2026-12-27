<?php
session_start(); // Start the PHP session at the very beginning

// Database connection details
$servername = "localhost"; // Change if your database server is different
$username_db = "root";     // Default XAMPP username
$password_db = "";         // Default XAMPP password
$dbname = "Result_Management_System_SPH"; // Your database name

// Initialize a variable for error/success messages
$message = '';

// Create connection
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password_input = $_POST['password'] ?? '';
    $role_name_selected = $_POST['role'] ?? ''; // This is the role name from the form (e.g., "Admin")

    // Validate inputs
    if (empty($email) || empty($password_input) || empty($role_name_selected)) {
        $message = "Please fill all required fields.";
    } else {
        // Prepare a SQL query to join users and roles tables
        // We need to fetch the hashed password from 'users' and the 'role_name' from 'roles'
        $stmt = $conn->prepare("SELECT u.user_id, u.username, u.password, r.role_name 
                                FROM users u 
                                JOIN roles r ON u.role_id = r.role_id 
                                WHERE u.email = ? AND r.role_name = ?");
        
        // Check if prepare() was successful
        if ($stmt === false) {
            $message = "Error preparing statement: " . $conn->error;
        } else {
            // Bind parameters (ss = string, string)
            $stmt->bind_param("ss", $email, $role_name_selected);
            
            // Execute the query
            $stmt->execute();
            
            // Get the result
            $result = $stmt->get_result();
            
            // Check if a user was found
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                
                // IMPORTANT: In a real app, passwords from your SQL INSERTs should be HASHED.
                // If they are plain text, password_verify() will fail unless you store them as plain text.
                // For demonstration, if your SQL has plain text passwords, you might temporarily
                // use $password_input === $user['password'] for quick testing, but NEVER in production.
                // The correct way is to hash the plain text passwords in your SQL inserts using password_hash()!
                if (password_verify($password_input, $user['password'])) {
                    // Password is correct, set session variables
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['username'] = $user['username']; // Storing username
                    $_SESSION['role'] = $user['role_name']; // Storing the role name (e.g., "Admin")
                    $_SESSION['logged_in'] = true;
                    
                    // Redirect based on user role name
                    switch ($user['role_name']) {
                        case 'Admin':
                            header("Location: admin_dashboard.php");
                            break;
                        case 'Teacher':
                            header("Location: teacher_dashboard.php");
                            break;
                        case 'Student':
                            header("Location: student_dashboard.php");
                            break;
                        case 'Exam Controller':
                            header("Location: exam_controller_dashboard.php");
                            break;
                        default:
                            $message = "Login successful, but role not recognized. Please contact support.";
                            break;
                    }
                    exit(); // Important to stop script execution after redirection
                } else {
                    $message = "Invalid password. Please try again.";
                }
            } else {
                $message = "No account found with that email and role. Please check your credentials.";
            }
            
            // Close the statement
            $stmt->close();
        }
    }
}

$conn->close(); // Close the database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login - SPH Result Management</title>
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
        }

        .container {
            background: #fff;
            padding: 40px 30px;
            width: 100%;
            max-width: 400px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .container h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        .container input,
        .container select {
            width: 100%;
            padding: 14px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f9f9f9;
            transition: 0.3s ease;
            box-sizing: border-box;
        }

        .container input:focus,
        .container select:focus {
            border-color: #6a11cb;
            background-color: #fff;
            outline: none;
        }

        .container button {
            width: 100%;
            padding: 14px;
            background-color: #6a11cb;
            color: white;
            font-weight: bold;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .container button:hover {
            background-color: #5011a6;
        }

        .small-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: #666;
            text-decoration: none;
        }

        .small-link a {
            color: #6a11cb;
            text-decoration: none;
        }

        .small-link a:hover {
            text-decoration: underline;
        }

        .message {
            margin-bottom: 20px;
            padding: 10px;
            border-radius: 5px;
            font-weight: bold;
            text-align: left;
        }

        .message.error {
            background-color: #ffe0e0;
            color: #cc0000;
            border: 1px solid #ff9999;
        }

        .message.success {
            background-color: #e0ffe0;
            color: #008000;
            border: 1px solid #99ff99;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Login to SPH</h2>

        <?php if (!empty($message)): ?>
            <div class="message error">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="Admin">Admin</option>
                <option value="Teacher">Teacher</option>
                <option value="Student">Student</option>
                <option value="Exam Controller">Exam Controller</option>
            </select>
            <button type="submit">Login</button>
            <a class="small-link" href="register.php">Don't have an account? Register</a>
        </form>
    </div>

</body>
</html>