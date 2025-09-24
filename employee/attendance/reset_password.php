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

$alertMessage = ""; // Initialize alert message

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Validate the token
    $stmt = $conn->prepare("SELECT * FROM users WHERE reset_token=? AND reset_expires > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Token is valid, show reset password form
        if (isset($_POST['new_password'])) {
            $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update the user's password
            $stmt = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, reset_expires=NULL WHERE reset_token=?");
            $stmt->bind_param("ss", $hashed_password, $token);
            if ($stmt->execute()) {
                $alertMessage = "Password has been reset successfully!";
            } else {
                $alertMessage = "Error resetting password: " . $stmt->error;
            }
        }
    } else {
        $alertMessage = "Invalid or expired token.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div>
    <h2>Reset Password</h2>
    
    <form method="post" action="">
        <label for="new_password">New Password:</label>
        <input type="password" id="new_password" name="new_password" required>

        <button type="submit">Reset Password</button>
    </form>

    <?php if ($alertMessage) echo "<script>Swal.fire('Notification', '$alertMessage', 'info');</script>"; ?>
</div>

</body>
</html>
