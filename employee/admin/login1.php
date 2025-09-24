<?php
session_start(); // Start the session

// Display errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database connection
$servername = "localhost"; // Change if necessary
$username = "u435326493_attendancew"; // Change if necessary
$password = "N;5i@@U>"; // Change if necessary
$dbname = "u435326493_attendancew"; // Change to your database name

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Escape user inputs for security
    $user_name = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Query to find the user with active status
    $sql = "SELECT * FROM admin WHERE username='$user_name'";
    $result = $conn->query($sql);

    // Check if a user is found
    if ($result->num_rows > 0) {
        // Fetch the user data
        $row = $result->fetch_assoc();

        // For plain text password comparison
        if ($password == $row['password']) {
            // Store user information in session
            $_SESSION['username'] = $row['username'];

            // Set login success message
            echo "<script>alert('Login successful!');</script>";

            // Redirect to the secure page after login
            header("refresh:0.5; url=index.php");
            exit();
        } else {
            // Show incorrect password message in an alert
            echo "<script>alert('Incorrect password.');</script>";
            //redirect to the login page again
            header("refresh:0.5; url=login.php");
            exit();
        }
    } else {
        // Show user not found or inactive message in an alert
        echo "<script>alert('User not found or inactive.');</script>";
    }
}

// Close the connection
$conn->close();
?>
