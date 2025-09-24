<?php
session_start(); // Start the session

// Display errors for debugging (disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database connection
$servername = "localhost"; // Change if necessary
$db_username = "u288428719_attendancew"; // Change if necessary
$db_password = "C4xwA9/]"; // Change if necessary
$dbname = "u288428719_attendancew"; // Change to your database name

// Create a connection
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure the user is logged in
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Escape user inputs for security
    $current_password = mysqli_real_escape_string($conn, $_POST['current_password']);
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $username = $_SESSION['user_name'];

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT password FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the user is found
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Check if the current password matches (consider hashing)
        if ($current_password === $row['password']) {
            // Update the password
            $stmt = $conn->prepare("UPDATE admin SET password = ? WHERE username = ?");
            $stmt->bind_param("ss", $new_password, $username);
            if ($stmt->execute()) {
                echo "<script>alert('Password changed successfully.'); window.location.href='index.php';</script>";
            } else {
                echo "<script>alert('Error updating password.'); window.location.href='change_password.php';</script>";
            }
        } else {
            // Show incorrect current password message
            echo "<script>alert('Incorrect current password.'); window.location.href='change_password.php';</script>";
        }
    } else {
        // Show user not found message
        echo "<script>alert('User not found.'); window.location.href='change_password.php';</script>";
    }
}

// Close the connection
$conn->close();
?>

<?php include('includes/header.php'); ?>
<?php include('includes/sidebar.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            flex-direction: column; /* Allow footer to be positioned at the bottom */
            min-height: 100vh; /* Ensure full height */
            margin: 0;
        }
        .change-password-container {
            background-color: #fff;
            padding: 30px; /* Increased padding for more space */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            width: 400px; /* Increased width */
            margin: auto; /* Center the form */
            margin-top: 140px; /* Adjust margin for vertical spacing */
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="password"] {
            width: 100%;
            padding: 10px; /* Increased padding for input fields */
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #e83587;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #4cae4c;
        }
        footer {
            color:black;
            text-align: center;
            padding: 10px 0;
            position: absolute; /* Positioning the footer */
            bottom: 0; /* Align footer at the bottom */
            left: 0;
            right: 0; /* Make the footer full-width */
        }

        /* Media Queries */
        @media (max-width: 768px) {
            .change-password-container {
                width: 90%; /* Make the form responsive */
                margin-top: 130px; /* Adjust margin for smaller screens */
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px; /* Add padding for small screens */
            }
            button {
                padding: 15px; /* Increase button padding on small screens */
            }
        }
    </style>
</head>
<body>

<div class="change-password-container">
    <h2>Change Password</h2>
    <form method="post" action="">
        <label for="current_password">Current Password:</label>
        <input type="password" id="current_password" name="current_password" required><br>

        <label for="new_password">New Password:</label>
        <input type="password" id="new_password" name="new_password" required><br>

        <button type="submit">Change Password</button>
    </form>
</div>

<footer>
    <?php include('includes/footer.php'); ?>
</footer>

</body>
</html>
