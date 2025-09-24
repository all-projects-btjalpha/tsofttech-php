<?php


session_start(); // Start the session

// Check if the admin user is logged in
if (!isset($_SESSION['user_name2'])) {
    // If admin session is not set, redirect to the login page
    header("Location: login.php");
    exit();
}






include('includes/header.php'); ?>
<?php include('includes/sidebar.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Half Day Attendance</title>
    <style>
        body {
            font-family: Arial, sans-serif; /* Setting a font for the page */
            background-color: #f4f4f4; /* Light background color */
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center; /* Centering the heading */
            margin-top: 100px; 
            margin-left: 120px; 
        }

        table {
            margin-top: 10px; /* Centering the table */
            border-collapse: collapse; /* Collapsing borders for a cleaner look */
            margin-left: 290px;
            width: 80%; /* Setting a width for the table */
            background-color: #ffffff; /* Background color for the table */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Adding a subtle shadow */
        }

        th, td {
            padding: 10px; /* Padding inside table cells */
            text-align: left; /* Align text to the left */
            border-bottom: 1px solid #ddd; /* Adding a border below table rows */
        }

        th {
            background-color: #4CAF50; /* Header background color */
            color: white; /* Header text color */
        }

        tr:hover {
            background-color: #f5f5f5; /* Change background color on hover */
        }

        p {
            text-align: center; /* Centering no records found message */
            color: red; /* Color for no records message */
        }

        /* Media Queries for Responsiveness */
        @media (max-width: 1200px) {
            table {
                margin-left: 100px; /* Adjust margin for smaller screens */
                width: 90%; /* Adjust table width */
            }
            h2 {
                margin-left: 0; /* Center heading for smaller screens */
            }
        }

        @media (max-width: 768px) {
            table {
                margin-left: 0; /* Center the table for mobile screens */
                width: 100%; /* Full width table for mobile */
            }
            h2 {
                font-size: 1.8em; /* Adjust heading size for mobile */
            }
        }

        @media (max-width: 480px) {
            table {
                font-size: 0.9em; /* Adjust table text size for small screens */
            }
            th, td {
                padding: 8px; /* Reduce padding for small screens */
            }
            h2 {
                font-size: 1.5em; /* Further adjust heading size */
            }
        }
    </style>
</head>
<body>

    <h2>Employees with Half Day Attendance</h2>

    <?php
    // Database connection
    $servername = "localhost";
    $username = "u288428719_attendancew";
    $password = "C4xwA9/]";
    $dbname = "u288428719_attendancew";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Query to select employees with Half Day attendance
    $sql = "SELECT eid, name, date FROM attendance_taken WHERE attendance = 'Half Day'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Display data in a table
        echo "<table>";
        echo "<tr><th>Employee ID</th><th>Employee Name</th><th>Date</th><th>Attendance Status</th></tr>";

        // Output data for each row
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['eid'] . "</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['date'] . "</td>";
            echo "<td>Half Day</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        // If no records found
        echo "<p>No employees with Half Day attendance found.</p>";
    }

    // Close connection
    $conn->close();
    ?>
    </br>
</body>
</html>

<?php include('includes/footer.php'); ?>
