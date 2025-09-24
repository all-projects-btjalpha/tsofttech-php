<?php
//session_start();
//if (!isset($_SESSION['name'])) {
    header("location: login.php");
//} //else {
    // Make connection
// Make connection
$con = mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');
    if ($con->connect_error) {
        die("Connection error");
    }

    // Get the employee ID from the URL
    $employee_id = $_GET['status'];

    // Fetch current status
    $sql = "SELECT status FROM `employee_details` WHERE id='$employee_id'";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);

    // Toggle the status
    $new_status = ($row['status'] == 'Active') ? 'Inactive' : 'Active';
    $update_sql = "UPDATE `employee_details` SET status='$new_status' WHERE id='$employee_id'";
    
    if (mysqli_query($con, $update_sql)) {
        // Redirect back to employee view
        header("Location: employee.php?view_employee=view_employee");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($con);
    }
//}
?>
