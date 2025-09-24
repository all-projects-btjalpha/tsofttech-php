<?php
session_start();

//if (!isset($_SESSION['name'])) {
   // header("location: login.php");
//} else {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
       
// Make connection
$con = mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');

        if ($con->connect_error) {
            die("Connection error");
        }

        $eidArray = $_POST['eid'];
        $nameArray = $_POST['name'];
        $dateArray = $_POST['date'];
        $attendanceArray = $_POST['attendance'];

        // Loop through each employee's data and update attendance
        for ($i = 0; $i < count($eidArray); $i++) {
            $eid = $eidArray[$i];
            $name = $nameArray[$i];
            $date = $dateArray[$i];
            $attendance = $attendanceArray[$eid]; // Fetch based on employee ID

            // Update query for each employee's attendance record
            $sql = "UPDATE `attendance_taken` 
                    SET `attendance` = '$attendance' 
                    WHERE `eid` = '$eid' AND `date` = '$date'";

            mysqli_query($con, $sql);
        }

        // Redirect back to the admin page with a success message
        header("location: index.php?message=Attendance updated successfully");
    } else {
        // Redirect if not accessed through POST
        header("location: index.php");
    }
//}
?>
