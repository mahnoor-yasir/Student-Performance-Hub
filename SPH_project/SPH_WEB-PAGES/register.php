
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
    $username_input = $_POST['name'] ?? ''; // Using 'name' from your HTML form for username
    $email = $_POST['email'] ?? '';
    $password_input = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role_name_selected = $_POST['role'] ?? ''; // This is the role name from the form (e.g., "Admin")

    // Validate inputs
    if (empty($username_input) || empty($email) || empty($password_input) || empty($confirm_password) || empty($role_name_selected)) {
        $message = "Please fill all required fields.";
    } elseif ($password_input !== $confirm_password) {
        $message = "Passwords do not match.";
    } elseif (strlen($password_input) < 6) { // Basic password strength check
        $message = "Password must be at least 6 characters long.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } else {
        // Step 1: Check if email already exists
        $stmt_check_email = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        if ($stmt_check_email === false) {
            $message = "Error preparing email check statement: " . $conn->error;
        } else {
            $stmt_check_email->bind_param("s", $email);
            $stmt_check_email->execute();
            $stmt_check_email->store_result();
            
            if ($stmt_check_email->num_rows > 0) {
                $message = "An account with this email already exists.";
            } else {
                // Step 2: Get the role_id from the roles table based on the selected role_name
                $stmt_get_role_id = $conn->prepare("SELECT role_id FROM roles WHERE role_name = ?");
                if ($stmt_get_role_id === false) {
                    $message = "Error preparing role ID retrieval statement: " . $conn->error;
                } else {
                    $stmt_get_role_id->bind_param("s", $role_name_selected);
                    $stmt_get_role_id->execute();
                    $result_role_id = $stmt_get_role_id->get_result();
                    $role_data = $result_role_id->fetch_assoc();
                    
                    if ($role_data) {
                        $role_id_for_user = $role_data['role_id'];
                        
                        // Step 3: Generate a new unique user_id
                        // WARNING: This approach (MAX(id) + 1) is prone to race conditions
                        // in a multi-user environment. For a robust system, use AUTO_INCREMENT
                        // or a more sophisticated ID generation strategy.
                        $stmt_get_max_id = $conn->prepare("SELECT MAX(user_id) AS max_id FROM users");
                        if ($stmt_get_max_id === false) {
                            $message = "Error preparing max ID retrieval statement: " . $conn->error;
                        } else {
                            $stmt_get_max_id->execute();
                            $result_max_id = $stmt_get_max_id->get_result();
                            $max_id_row = $result_max_id->fetch_assoc();
                            // If no users exist yet, start from 1, otherwise increment max_id
                            $next_user_id = ($max_id_row['max_id'] === null) ? 1 : $max_id_row['max_id'] + 1;
                            $stmt_get_max_id->close();

                            // Step 4: Hash the password before storing it
                            $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);




                            
                            $hashed_password = password_hash($password_input, PASSWORD_DEFAULT);

                            // Step 5: Prepare SQL query to insert new user including user_id
                            $stmt_insert_user = $conn->prepare("INSERT INTO users (user_id, username, email, password, role_id) VALUES (?, ?, ?, ?, ?)");
                            
                            if ($stmt_insert_user === false) {
                                $message = "Error preparing user insertion statement: " . $conn->error;
                            } else {
                                // Bind parameters (issss = integer, string, string, string, string)
                                $stmt_insert_user->bind_param("issss", $next_user_id, $username_input, $email, $hashed_password, $role_id_for_user);
                                
                                // Execute the query
                                if ($stmt_insert_user->execute()) {
                                    $message = "Registration successful! You can now log in.";
                                    // Redirect to login page with a success flag
                                    header("Location: login.php?registered=true"); 
                                    exit();
                                } else {
                                    $message = "Error: " . $stmt_insert_user->error;
                                }
                                $stmt_insert_user->close();
                            }
                        }
                    } else {
                        $message = "Selected role is invalid. Please try again.";
                    }
                    $stmt_get_role_id->close();
                }
            }
            $stmt_check_email->close();
        }
    }
}

// Check for success message from redirection (e.g., after successful registration)
if (isset($_GET['registered']) && $_GET['registered'] == 'true') {
    $message = "Registration successful! You can now log in.";
    // Clear the GET parameter to prevent message persistence on refresh
    unset($_GET['registered']); 
}

$conn->close(); // Close the database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Register - SPH Result Management</title>
    <style>
        /* General Reset (Copied from login.php for consistency) */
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
        <h2>Create an Account</h2>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'successful') !== false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <input type="text" name="name" placeholder="Full Name (Username)" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="Admin">Admin</option>
                <option value="Teacher">Teacher</option>
                <option value="Student">Student</option>
                <option value="Exam Controller">Exam Controller</option>
            </select>
            <button type="submit">Register</button>
            <a class="small-link" href="login.php">Already have an account? Login</a>
        </form>
    </div>

</body>
</html>