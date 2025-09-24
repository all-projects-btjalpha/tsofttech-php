<?php 
session_start();

// Display errors for debugging (disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(0);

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

// Set $name as the user_name (ID)
$eid = $_SESSION['user_name'];
$name = $eid; // Directly using eid as the name

// Prepare the SweetAlert message variable
$alertMessage = "";

// Get current date and day of the week
$today = date('Y-m-d');
$dayOfWeek = date('w'); // '0' = Sunday, '6' = Saturday
$currentMonth = date('m');
$currentYear = date('Y');

// Function to calculate the second and fourth Saturdays of the current month
function getSaturdays($month, $year) {
    $saturdays = [];
    $date = new DateTime("first day of $year-$month");

    // Get the first Saturday of the month
    $date->modify('first saturday of this month');

    // Get the second Saturday
    $date->modify('+1 week');
    $saturdays[] = $date->format('Y-m-d'); // Second Saturday

    // Get the fourth Saturday
    $date->modify('+2 weeks');
    $saturdays[] = $date->format('Y-m-d'); // Fourth Saturday

    return $saturdays;
}

// Function to get specific holidays
function getHolidays() {
    return ['2024-11-01', '2024-11-15', '2024-11-18']; // Add more holidays as needed
}

$saturdays = getSaturdays($currentMonth, $currentYear);

// Check if today is a weekend or a holiday (including second and fourth Saturdays)
if (in_array($today, getHolidays()) || $dayOfWeek == 0 || ($dayOfWeek == 6 && in_array($today, $saturdays))) {
    $alertMessage = "Swal.fire('Info', 'Attendance cannot be marked on weekends or holidays.', 'info');";
} else if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $attendance = "Present"; // Only "Present" option available
    $date = date('Y-m-d'); // Get current date

    // Check the current time
    $currentTime = date('H:i');
    $halfDayCutoffTime = '10:31'; // Half day starts after 10:30 AM
    $absentCutoffTime = '13:31'; // 1:31 PM in 24-hour format

    // Attendance validation logic
    if ($currentTime < '09:45') {
        $alertMessage = "Swal.fire('Warning', 'Attendance can only be marked after 09:45 AM.', 'warning');";
    } else {
        // Check if attendance already exists for this user and date
        $checkStmt = $conn->prepare("SELECT COUNT(*) FROM attendance_taken WHERE eid = ? AND date = ?");
        $checkStmt->bind_param("ss", $eid, $date);
        $checkStmt->execute();
        $checkStmt->bind_result($count);
        $checkStmt->fetch();
        $checkStmt->close();

        if ($count > 0) {
            $alertMessage = "Swal.fire('Error', 'Attendance already recorded for today.', 'error');";
        } else {
            if ($currentTime >= $halfDayCutoffTime && $currentTime <= '13:30') {
                $attendance = "Half Day";
                $alertMessage = "Swal.fire('Warning', 'Attendance recorded as half-day.', 'warning');";
            } else if ($currentTime > $absentCutoffTime) {
                $attendance = "Absent";
                $alertMessage = "Swal.fire('Warning', 'Attendance recorded as absent.', 'warning');";
            }

            $currentTime = date('H:i'); // Get the current time in HH:MM format

// Insert attendance record
$stmt = $conn->prepare("INSERT INTO attendance_taken (eid, name, date, attendance, time) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $eid, $name, $date, $attendance, $currentTime); // Add $currentTime to the parameters

if ($stmt->execute()) {
    // Handle success
    if ($attendance == "Half Day") {
        $alertMessage .= " Swal.fire('Success', 'Attendance recorded as half-day.', 'success');";
    } else if ($attendance == "Absent") {
        $alertMessage .= " Swal.fire('Success', 'Attendance recorded as absent.', 'success');";
    } else {
        $alertMessage .= " Swal.fire('Success', 'Attendance recorded successfully.', 'success');";
    }
} else {
    // Handle error
    if ($stmt->errno === 1062) {
        $alertMessage .= " Swal.fire('Error', 'Employee record already exists for today.', 'error');";
    } else {
        $alertMessage .= " Swal.fire('Error', 'Error recording attendance: " . $stmt->error . "', 'error');";
    }
}
$stmt->close();

        }
    }
}

// After 1:31 PM, mark absent for those who haven't recorded attendance
if ($currentTime > $absentCutoffTime) {
    $todayAttendanceQuery = "SELECT username FROM users WHERE username NOT IN (SELECT eid FROM attendance_taken WHERE date = ?)";
    $todayAttendanceStmt = $conn->prepare($todayAttendanceQuery);
    $todayAttendanceStmt->bind_param("s", $date);
    $todayAttendanceStmt->execute();
    $todayAttendanceResult = $todayAttendanceStmt->get_result();

    while ($row = $todayAttendanceResult->fetch_assoc()) {
        $absentEid = $row['username'];
        // Insert absent record into attendance_taken
        $insertAbsentStmt = $conn->prepare("INSERT INTO attendance_taken (eid, name, date, attendance) VALUES (?, ?, ?, ?)");
        $attendanceStatus = "Absent";
        $insertAbsentStmt->bind_param("ssss", $absentEid, $absentEid, $date, $attendanceStatus);
        $insertAbsentStmt->execute();
        $insertAbsentStmt->close();
    }
}

// Close the connection
$conn->close();

// Include header
include 'header.php'; 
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
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to bottom right, #a8caba, #5eaaa8);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: calc(90vh - 60px);
            margin: 0;
            color: #333;
        }

        .header {
            background-color: #e83e8c;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            height: 60px;
            width: 100%;
            margin-top: 110px;
            margin-bottom: 89px;
        }

        .attendance-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            width: 350px;
            text-align: center;
            transition: transform 0.3s;
            margin-bottom: 250px;
        }

        .attendance-container:hover {
            transform: translateY(-5px);
        }

        h2 { 
            color: #5eaaa8;
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #5eaaa8;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #4cae4c;
        }

        .info-text {
            margin: 15px 0;
            font-size: 14px;
            color: #555;
        }

        /* Media Queries */
        @media (max-width: 768px) {
            .attendance-container {
                width: 90%; /* Adjust container width on tablets */
                padding: 0px; /* Reduce padding */
                margin-bottom:335px;
            }

            h2 {
                font-size: 24px; /* Decrease heading size */
            }

            button {
                font-size: 16px; /* Decrease button font size */
            }

            .info-text {
                font-size: 12px; /* Decrease info text size */
            }
             .header
            {
                width:90%;
                margin-top:70px;
                margin-left:0px;
                margin-right:0px;
            }
          
        }
         /* Media Queries */
       @media (max-width: 770px) {
            .attendance-container {
                width: 90%; /* Adjust container width on tablets */
                padding: 0px; /* Reduce padding */
                margin-bottom:335px;
            }

            h2 {
                font-size: 24px; /* Decrease heading size */
            }

            button {
                font-size: 16px; /* Decrease button font size */
            }

            .info-text {
                font-size: 12px; /* Decrease info text size */
            }
             .header
            {
                width:90%;
                margin-top:70px;
                margin-left:0px;
                margin-right:0px;
            }
          
        }
        
          /* Media Queries */
       @media (max-width: 425px) {
            .attendance-container {
                width: 90%; /* Adjust container width on tablets */
                padding: 0px; /* Reduce padding */
                margin-bottom:335px;
            }

            h2 {
                font-size: 24px; /* Decrease heading size */
            }

            button {
                font-size: 16px; /* Decrease button font size */
            }

            .info-text {
                font-size: 12px; /* Decrease info text size */
            }
             .header
            {
                width:90%;
                margin-top:70px;
                margin-left:0px;
                margin-right:0px;
            }
          
        }
    </style>
</head>
<body>
    <div class="attendance-container">
        <h2>Mark Your Attendance</h2>
        <form method="POST" action="">
            <button type="submit">Mark Attendance</button>
        </form>
        <div class="info-text">Note: Attendance can only be marked after 09:45 AM.</div>
    </div>

    <script>
        // Display SweetAlert messages
        <?php echo $alertMessage; ?>
    </script>
</body>
</html>
<?php include('footer.php');?>