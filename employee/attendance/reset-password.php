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

// Handle password reset
if (isset($_POST['reset_password'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    // Update the password in the database
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $hashed_password, $username);

    if ($stmt->execute()) {
        $alertMessage = "Swal.fire('Success', 'Password has been reset successfully.', 'success').then(() => { window.location.href = 'login.php'; });";
    } else {
        $alertMessage = "Swal.fire('Error', 'Error resetting password: " . $stmt->error . "', 'error');";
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
    <title>Reset Password</title>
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
    </style>
</head>
<body>

<div class="auth-container">
    <h2>Reset Password</h2>
    
    <form method="post" action="">
        <label for="username">Username:</label>
        <!-- Displaying username in form -->
        <input type="text" id="username" name="username" required readonly value="<?php echo isset($_GET['username']) ? htmlspecialchars(rawurldecode($_GET['username']), ENT_QUOTES, 'UTF-8') : ''; ?>">

        <label for="new_password">New Password:</label>
        <input type="password" id="new_password" name="new_password" required>

        <button type="submit" name="reset_password">Reset Password</button>
    </form>
</div>

<script>
    // Display alert messages
    <?php if (!empty($alertMessage)) echo $alertMessage; ?>
</script>

</body>
</html>
