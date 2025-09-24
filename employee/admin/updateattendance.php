<?php
// Start session if session management is needed
// session_start();

// if (!isset($_SESSION['name'])) {
//     header("location: login.php");
//     exit();
// }

include("includes/header.php");
include("includes/sidebar.php");


// Set time zone and get current date
date_default_timezone_set('Asia/Kolkata');
$date = date("Y-m-d");
$ThisDate = date("d-m-Y", strtotime($date));

// Establish a database connection

// Make connection
$con = mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');

// Check if the connection was successful
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch today's attendance records using prepared statement
$sql = "SELECT * FROM `attendance_taken` WHERE `date` = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, 's', $ThisDate);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    die("Error fetching data: " . mysqli_error($con));
}
?>
<style>
.container {
        margin-top: 80px;
        margin-left: 10px;
    }

/* Media query for desktop view (larger screens) */
@media (min-width: 992px) {
    .container {
        margin-top: 140px;
        margin-left:290px;
    }
}

</style>
<div class="container">
    <h1 class="text-center">Update Attendance for <?php echo $ThisDate; ?></h1>
    <br>
    <form action="saveupdatedattendance.php" method="post">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Emp_Id</th>
                    <th>Name</th>
                    <th>Present</th>
                    <th>Absent</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Loop through and display each employee's attendance for today
                while ($post = mysqli_fetch_assoc($result)) {
                    $checkedPresent = $post['attendance'] == 'Present' ? 'checked' : '';
                    $checkedAbsent = $post['attendance'] == 'Absent' ? 'checked' : '';
                ?>
                <tr>
                    <input type="hidden" value="<?php echo $post['eid']; ?>" name="eid[]">
                    <input type="hidden" value="<?php echo $post['name']; ?>" name="name[]">
                    <input type="hidden" value="<?php echo $ThisDate; ?>" name="date[]">
                    <td><?php echo $post['eid']; ?></td>
                    <td><?php echo $post['name']; ?></td>
                    <td>
                        <input type="radio" name="attendance[<?php echo $post['eid']; ?>]" value="Present" <?php echo $checkedPresent; ?>> Present
                    </td>
                    <td>
                        <input type="radio" name="attendance[<?php echo $post['eid']; ?>]" value="Absent" <?php echo $checkedAbsent; ?>> Absent
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <div class="form-group text-center">
            <button type="submit" class="btn btn-success">Save Updates</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php
// Close the connection
mysqli_close($con);
include("includes/footer.php");
?>
