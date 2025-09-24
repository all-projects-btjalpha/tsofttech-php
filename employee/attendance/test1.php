<?php
session_start(); // Start the session

// Display errors for debugging (disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database connection
$servername = "localhost";
$db_username = "u288428719_attendancew";
$db_password = "C4xwA9/]";
$dbname = "u288428719_attendancew";

$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare the SweetAlert message
$alertMessage = "";

// Handle user registration
if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashed_password);

    if ($stmt->execute()) {
        $alertMessage = "Swal.fire({ title: 'Success', text: 'User registered successfully. You can now log in.', icon: 'success', confirmButtonText: 'OK', footer: '<a href=\"employeepanel.php\"></a>' });";
    } else {
        // Check for duplicate entry error
        if ($stmt->errno === 1062) {
            $alertMessage = "Swal.fire('Error', 'This Employee ID already exists.', 'error');";
        } else {
            $alertMessage = "Swal.fire('Error', 'Error registering user: " . $stmt->error . "', 'error');";
        }
    }
}

// Handle user login
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Verify the password
        if (password_verify($password, $row['password'])) {
            // Start user session
            $_SESSION['user_name'] = $username;
            $alertMessage = "Swal.fire({ title: 'Welcome to TSoftTech', text: 'You have logged in successfully.', icon: 'success', confirmButtonText: 'OK' }).then(() => { window.location.href = 'employeepanel.php'; });";
        } else {
            $alertMessage = "Swal.fire('Error', 'Incorrect password.', 'error');";
        }
    } else {
        $alertMessage = "Swal.fire('Error', 'User not found.', 'error');";
    }
}

// Load PHP Mailer files
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Handle password reset request
if (isset($_POST['reset_password'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);

    // Fetch user email by username
    $query = "SELECT email FROM manage_employee WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $userEmail = $row['email'];
        
        // Configure PHP Mailer to send the reset link
        $mail = new PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'parvez47470@gmail.com';
            $mail->Password = 'xxyvcyzmdormjfkg';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Recipients
            $mail->setFrom('parvez47470@gmail.com', 'TSoftTech');
            $mail->addAddress($userEmail, $username);

            // Email content
            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Request';
            $mail->Body = "Hello $username,<br><br>Click the following link to reset your password:<br>
                           <a href='https://tsofttech.co/tsofttech/Tsofttech/employee/test2.php?username=$username'>Reset Password</a><br><br>
                           If you did not request this, please ignore this email.";
            
            // Send the email
            $mail->send();
            $alertMessage = "Swal.fire('Success', 'A password reset link has been sent to your email.', 'success');";
        } catch (Exception $e) {
            $alertMessage = "Swal.fire('Error', 'Email could not be sent. Please try again.', 'error');";
        }
    } else {
        $alertMessage = "Swal.fire('Error', 'User not found.', 'error');";
    }
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration and Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom right, #a8caba, #5eaaa8);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .auth-container {
            background-color: #fff;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            width: 300px;
            max-width: 90%; /* Make it responsive */
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #e83e8c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #e83587;
        }
        .toggle {
            text-align: center;
            margin-top: 10px;
        }
        /* Media Queries */
        @media (max-width: 600px) {
            .auth-container {
                width: 90%;
                padding: 30px;
                margin:10px;
            }
            button {
                padding: 8px;
            }
            input[type="text"], input[type="password"] {
                padding: 8px;
            }
        }
        
        @media (max-width: 400px) {
            .auth-container {
                width: 100%;
                padding: 25px;
                margin:10px;
            }
            button {
                padding: 6px;
            }
            input[type="text"], input[type="password"] {
                padding: 6px;
            }
        }
    </style>
</head>
<body>

<div class="auth-container">
    <h2>User Authentication</h2>
    
    <form method="post" action="">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" name="login">Login</button>
    </form>

    <div class="toggle">
        <p>Don't have an account? <a href="#" id="show-register">Register here</a></p>
        <p><a href="#" id="show-reset-password">Forget Password?</a></p> <!-- Link to reset password -->
    </div>
</div>

<div class="auth-container" id="register-form" style="display: none;">
    <h2>User Registration</h2>
    
    <form method="post" action="">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" name="register">Register</button>
    </form>

    <div class="toggle">
        <p>Already have an account? <a href="#" id="show-login">Login here</a></p>
    </div>
</div>

<div class="auth-container" id="reset-password-form" style="display: none;">
    <h2>Reset Password</h2>
    
    <form method="post" action="">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <button type="submit" name="reset_password">Send Reset Link</button>
    </form>

    <div class="toggle">
        <p><a href="#" id="show-login-reset">Back to Login</a></p>
    </div>
</div>

<script>
    // Show/hide forms based on user actions
    document.getElementById('show-register').addEventListener('click', function() {
        document.querySelector('.auth-container').style.display = 'none';
        document.getElementById('register-form').style.display = 'block';
    });
    
    document.getElementById('show-login').addEventListener('click', function() {
        document.getElementById('register-form').style.display = 'none';
        document.querySelector('.auth-container').style.display = 'block';
    });

    document.getElementById('show-reset-password').addEventListener('click', function() {
        document.querySelector('.auth-container').style.display = 'none';
        document.getElementById('reset-password-form').style.display = 'block';
    });

    document.getElementById('show-login-reset').addEventListener('click', function() {
        document.getElementById('reset-password-form').style.display = 'none';
        document.querySelector('.auth-container').style.display = 'block';
    });
</script>

<script>
    // Display alert messages
    <?php if (!empty($alertMessage)) echo $alertMessage; ?>
</script>

</body>
</html>
