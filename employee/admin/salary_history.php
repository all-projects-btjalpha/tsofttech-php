<?php

session_start(); // Start the session

// Check if the admin user is logged in
if (!isset($_SESSION['user_name2'])) {
    // If admin session is not set, redirect to the login page
    header("Location: login.php");
    exit();
}




include ("includes/header.php"); ?> 
<?php include ("includes/sidebar.php"); ?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary History</title>
    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            padding-left: 30px;
            display: flex;
            align-items: center; /* Center items vertically */
            margin-top:70px;
            margin-left:300px;
        }
        .search-container {
            display: flex; /* Use flexbox for the search bar */
            justify-content: flex-end; /* Align search bar to the right */
            margin-bottom: 20px;
            padding-right: 50px; /* Optional: space from the right edge */
         
        }
        .search-container input[type="text"] {
            padding: 10px;
            width: 55%;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-right: 10px; /* Space between input and button */
        }
        .search-container input[type="submit"] {
            padding: 10px 15px;
            background-color: #a9b30f;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }
        .search-container input[type="submit"]:hover {
            background-color: #007bff;
        }
        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            margin-bottom: 20px;
            margin-left:290px;
            background: #fff;
            overflow-x: auto; /* Allows horizontal scrolling */
            display: block; /* Enables scrolling */
            max-width: 100%; /* Make it responsive */
        }
        th, td {
            padding: 14px;
            border: 1px solid #ccc;
            text-align: center;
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
        .btn:hover {
            opacity: 0.8;
        }
        .add_salary {
            background-color: #a9b30f;
            border-radius: 5px;
            border: hidden;
            color: white;
            padding: 8px;
            font-family: sans-serif;
            font-size: 16px;
            margin: 10px 0;
            display: inline-block; /* Ensures button is inline */
            align-items: start;
        }
        .add_salary a {
            text-decoration: none;
            color: white;
        }
        .add_salary:hover {
            background-color: black;
            color: white;
        }
        @media (max-width: 768px) {
            table {
                width: 100%; /* Full width on smaller screens */
                margin-left:2px;
                margin-right:5px;
            }
            .search-container input[type="text"] {
                width: 60%; /* Adjust the search input width on smaller screens */
            }
             h2 
             {
                 text-align: center;
            color: #333;
            margin-bottom: 20px;
            padding-left: 30px;
            display: flex;
            align-items: center; /* Center items vertically */
            margin-left:0px;
             }
        }
    </style>
</head>
<body>

<h2>
    <button class="add_salary"><a href="add_salary.php">Add Employee Salary</a></button> &nbsp
    Salary History
</h2>

<div class="search-container">
    <form action="" method="GET">
        <input type="text" name="search" placeholder="Search by Employee Name or Designation" required>
        <input type="submit" value="Search">
    </form>
</div>

<?php
// Database connection
$conn= mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize search variable
$search = '';
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
}

// Fetch salary history records with search functionality
$query = "SELECT * FROM salary WHERE em_name LIKE '%$search%' OR designation LIKE '%$search%' ORDER BY joining_date DESC";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    echo "<table>
            <tr>
                <th>Sr No</th>
                <th>Employee Name</th>
                <th>Designation</th>
                <th>Joining Date</th>
                <th>Leave Days</th>
                <th>Half Days</th>
                <th>Basic Salary</th>
                <th>Advance Salary</th>
                <th>In-Hand Salary</th>
                <th>Date Recorded</th>
            </tr>";

    $srNo = 1; // Initialize serial number counter
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$srNo}</td> <!-- Displaying the Sr No -->
                <td>{$row['em_name']}</td>
                <td>{$row['designation']}</td>
                <td>{$row['joining_date']}</td>
                <td>{$row['leave_days']}</td>
                <td>{$row['half_days']}</td>
                <td>{$row['basic_salary']}</td>
                <td>{$row['advance_salary']}</td>
                <td>{$row['in_hand_salary']}</td>
                <td>{$row['created_at']}</td>
            </tr>";
        $srNo++; // Increment the serial number
    }
    echo "</table>";
} else {
    echo "<p style='text-align: center;'>No records found.</p>";
}

$conn->close();
?>

</body>
</html>
</br>
<?php include ("includes/footer.php"); ?>
