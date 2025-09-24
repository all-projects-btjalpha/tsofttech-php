<?php 
session_start();

// Display errors for debugging (disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set the default timezone
date_default_timezone_set('Asia/Kolkata');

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

// Ensure the user is logged in
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

// Get current date
$today = date('Y-m-d');

// Query to fetch today’s attendance records
$todayAttendanceQuery = "SELECT * FROM attendance_taken WHERE date = '$today'";
$todayRecords = $conn->query($todayAttendanceQuery);

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Attendance Punching</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* General Styles */
        /* Your CSS styles here */
    </style>
</head>
<body>

<div class="attendance-container">
    <form method="post" action="">
        
        <input type="hidden" id="latitude" name="latitude">
        <input type="hidden" id="longitude" name="longitude">
        <input type="hidden" id="location-name" name="location_name">
    </form>
</div>

 <div class="card">
        <div class="card-body padd-10">
            <div class="d-flex justify-content-between">
                <h6 class="card-title">Today Employee Attendance</h6>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table id="attendance-records" class="table table-lg">
                            <thead>
                               
                                <tr>
                         <th>Sr No.</th>
                         <th>EID</th>
                         <th>Name</th>
                         <th>Date</th>
                         <th>Status</th>
                         <th>Location</th>
                                </tr>
                            </thead>
                            <tbody>
                                 <?php 
        if ($todayRecords->num_rows > 0) {
            $sr = 1;
            while ($row = $todayRecords->fetch_assoc()) {
                echo "<tr>
                    <td>{$sr}</td>
                    <td>{$row['eid']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['date']}</td>
                    <td>{$row['attendance']}</td>
                    <td>{$row['location_name']}</td>
                </tr>";
                $sr++;
            }
        } else {
            echo "<tr><td colspan='6'>No attendance records for today.</td></tr>";
        }
        ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Geolocation and alert handling
</script>

</body>
</html>
