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

// Handle punch in or punch out
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $eid = mysqli_real_escape_string($conn, $_SESSION['user_name']); // Assuming user name is employee ID
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $attendance = mysqli_real_escape_string($conn, $_POST['attendance']);
    $date = date('Y-m-d'); // Get current date

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO attendance_taken (eid, name, date, attendance) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $eid, $name, $date, $attendance);

    if ($stmt->execute()) {
        echo "<script>alert('Attendance recorded successfully.');</script>";
    } else {
        echo "<script>alert('Error recording attendance: " . $stmt->error . "');</script>";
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
    <title>Employee Attendance Punching</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .attendance-container {
            background-color: #fff;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            width: 300px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"], select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #4cae4c;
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

<div class="attendance-container">
    <h2>Attendance Punching</h2>
    <form method="post" action="">
        <label for="name">Employee Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="attendance">Select Attendance:</label>
        <select id="attendance" name="attendance" required>
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
            <option value="Leave">Leave</option>
        </select>

        <button type="submit">Submit Attendance</button>
    </form>
</div>

</body>
</html>
