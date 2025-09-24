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

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

// Handle password change
if (isset($_POST['change_password'])) {
    $username = $_SESSION['user_name'];
    $old_password = mysqli_real_escape_string($conn, $_POST['old_password']);
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    
    // Fetch current password from the database
    $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Verify the old password
        if (password_verify($old_password, $row['password'])) {
            // Hash the new password and update it in the database
            $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
            $update_stmt->bind_param("ss", $hashed_new_password, $username);
            
            if ($update_stmt->execute()) {
                $alertMessage = "Swal.fire({ title: 'Success', text: 'Password changed successfully.', icon: 'success', confirmButtonText: 'OK' });";
            } else {
                $alertMessage = "Swal.fire('Error', 'Error updating password: " . $update_stmt->error . "', 'error');";
            }
        } else {
            $alertMessage = "Swal.fire('Error', 'Old password is incorrect.', 'error');";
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
    <title>Change Password</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e0f7fa; /* Set your desired background color here */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            padding: 20px; /* Add padding for smaller screens */
        }
        .auth-container {
            background-color: #fff;
            padding: 30px; /* Reduced padding */
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            width: 100%;
            max-width: 350px; /* Reduced max width */
            margin: 0 auto; /* Center the container */
        }
        h2 {
            text-align: center;
            margin-bottom: 15px; /* Reduced margin */
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="password"] {
            width: 100%;
            padding: 10px; /* Reduced padding */
            margin-bottom: 15px; /* Reduced margin */
            border: 1px solid #ccc;
            border-radius: 4px;
            transition: border 0.3s;
        }
        input[type="password"]:focus {
            border: 1px solid #4cae4c;
            outline: none;
        }
        button {
            width: 100%;
            padding: 10px; /* Reduced padding */
            background-color: #e83e8c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #e83587;
        }

        /* Go Back button styling */
        .go-back {
            margin-top: 15px;
            background-color: #e83e8c;
            color: white;
        }

        .go-back:hover {
            background-color: #0056b3;
        }

       
        /* Media Queries */
        @media (max-width: 400px) {
            .auth-container {
                padding: 20px; /* Further reduced padding for smaller screens */
                margin:5px;
            }
            h2 {
                font-size: 1.5rem; /* Smaller font size for heading */
            }
            input[type="password"],
            button {
                padding: 8px; /* Smaller padding for input and buttons */
            }
        }

        @media (max-width: 400px) {
            h2 {
                font-size: 1.2rem; /* Even smaller heading */
            }
            input[type="password"],
            button {
                padding: 6px; /* Further reduced padding */
            }
        }
    </style>
</head>
<body>

<div class="auth-container">
    <h2>Change Password</h2>
    
    <form method="post" action="">
        <label for="old_password">Old Password:</label>
        <input type="password" id="old_password" name="old_password" required>

        <label for="new_password">New Password:</label>
        <input type="password" id="new_password" name="new_password" required>

        <button type="submit" name="change_password">Change Password</button>
    </form>
    
    <!-- Go Back Button -->
    <button class="go-back" onclick="window.history.back();">Go Back</button>
</div>

<script>
    // Execute SweetAlert message if it exists
    <?php if ($alertMessage) : ?>
        <?php echo $alertMessage; ?>
    <?php endif; ?>
</script>

</body>
</html>
