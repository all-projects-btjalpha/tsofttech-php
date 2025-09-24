<?php 

session_start(); // Start the session

// Check if the admin user is logged in
if (!isset($_SESSION['user_name2'])) {
    // If admin session is not set, redirect to the login page
    header("Location: login.php");
    exit();
}






include("includes/header.php"); ?>
<?php include("includes/sidebar.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Salary</title>
    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin-left:300px;
            margin-top:80px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background: #fff;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
            word-wrap: break-word; /* Allows long words to wrap to the next line */
        }
        th {
            background: #a9b30f;
            color: white;
        }
        .btn {
            background: #007bff;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-danger {
            background: #dc3545;
        }
        .btn:hover {
            opacity: 0.8;
        }
        .add_salary {
            background-color:#e83e8c;
            border-radius: 5px;
            border: hidden;
            color: white;
            padding: 8px;
            font-family: sans-serif;
            font-size: 16px;
            margin: 10px 0;
            display: inline-block; /* Ensures button is inline */
        }
        .add_salary a {
            text-decoration: none;
            color: white;
        }
        .add_salary
        {
            color:white;
        }
        /* Responsive Styles */
        @media (max-width: 768px) {
            h2 {
                font-size: 1.5em; /* Smaller heading on mobile */
            }
            .add_salary {
                font-size: 14px; /* Smaller button text on mobile */
                padding: 6px; /* Smaller button padding on mobile */
                color:white;
            }
            table {
                font-size: 0.9em; /* Smaller table text on mobile */
            }
             .container {
            width: 100%;
            max-width: 1200px;
            margin-top:80px;
            margin-left:0px;
            margin-right:0px;
        }
            
        }

        @media (max-width: 480px) {
            
            th, td {
                padding: 5px; /* Smaller padding for smaller screens */
            }
            .btn {
                padding: 6px 10px; /* Smaller button padding */
            }
            .add_salary a {
                font-size: 12px; /* Smaller button text */
                padding: 5px; /* Smaller button padding */
            }
        }

        @media (max-width: 480px) {
            footer {
                width: 100%;
            }
        }

        /* New Style for Table Responsiveness */
        .table-responsive {
            overflow-x: auto; /* Enables horizontal scrolling */
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Manage Salary</h2>
    <button class="add_salary"><a href="add_salary.php">Add Employee Salary</a></button>
    <br>
    <div class="table-responsive">
        <?php
        // Database connection
        $conn  = mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Delete record
        if (isset($_GET['delete'])) {
            $id = intval($_GET['delete']);
            $conn->query("DELETE FROM salary WHERE id = $id");
            echo "<p style='color:green; text-align: center;'>Record deleted successfully!</p>";
        }

        // Fetch records
        $result = $conn->query("SELECT * FROM salary");

        if ($result->num_rows > 0) {
            echo "<table>
                    <tr>
                        <th>ID</th>
                        <th>Employee Name</th>
                        <th>Designation</th>
                        <th>Joining Date</th>
                        <th>Leave Days</th>
                        <th>Half Days</th>
                        <th>Basic Salary</th>
                        <th>Advance Salary</th>
                        <th>In-Hand Salary</th>
                        <th>Actions</th>
                    </tr>";

            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['em_name']}</td>
                        <td>{$row['designation']}</td>
                        <td>{$row['joining_date']}</td>
                        <td>{$row['leave_days']}</td>
                        <td>{$row['half_days']}</td>
                        <td>{$row['basic_salary']}</td>
                        <td>{$row['advance_salary']}</td>
                        <td>{$row['in_hand_salary']}</td>
                        <td>
                            <a class='btn' href='update_salary.php?id={$row['id']}'>Update</a>
                        </td>
                    </tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='text-align: center;'>No records found.</p>";
        }

        $conn->close();
        ?>
    </div>
</div>

</body>
</html>
<br>
<?php include("includes/footer.php"); ?>
