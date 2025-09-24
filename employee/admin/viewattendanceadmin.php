<?php
session_start(); // Start the session

// Check if the admin user is logged in
if (!isset($_SESSION['user_name2'])) {
    // If admin session is not set, redirect to the login page
    header("Location: login.php");
    exit();
}

// Include header and sidebar
include('includes/header.php');
include('includes/sidebar.php');

// Database connection
include('config.php'); // Assuming config.php defines the connection ($con)

// Set timezone
date_default_timezone_set('Asia/Kolkata');
$date = date("Y-m-d");
$Today = date("Y-m-d", strtotime($date)); // Use Y-m-d format for SQL queries

// Query to count total employees
$totalEmployeesQuery = "SELECT COUNT(*) AS total_employees FROM `employee_details`";
$totalEmployeesResult = mysqli_query($con, $totalEmployeesQuery);
if (!$totalEmployeesResult) {
    die('Query failed: ' . mysqli_error($con));
}
$totalEmployees = mysqli_fetch_assoc($totalEmployeesResult)['total_employees'];

// Query to count total present and absent for today
$totalPresentQuery = "SELECT COUNT(*) AS total_present FROM `attendance_taken` WHERE date='$Today' AND attendance='Present'";
$totalAbsentQuery = "SELECT COUNT(*) AS total_absent FROM `attendance_taken` WHERE date='$Today' AND attendance='Absent'";

// Execute the queries
$totalPresentResult = mysqli_query($con, $totalPresentQuery);
$totalAbsentResult = mysqli_query($con, $totalAbsentQuery);
$totalPresent = mysqli_fetch_assoc($totalPresentResult)['total_present'];
$totalAbsent = mysqli_fetch_assoc($totalAbsentResult)['total_absent'];

// Total attendance records for today with full_name from manage_employee
$sql = "
    SELECT at.id, at.eid, me.full_name AS name, at.date, at.time, at.attendance 
    FROM attendance_taken at
    LEFT JOIN manage_employee me ON at.eid = me.username
    WHERE at.date = '$Today'
    ORDER BY at.id ASC
";
$record = mysqli_query($con, $sql);

// Query to get total half-day records
$result = $con->query("SELECT COUNT(*) as total FROM attendance_taken WHERE attendance = 'Half Day'");
$totalHalfDays = ($result && $row = $result->fetch_assoc()) ? $row['total'] : 0;
?>

<style>
    .center-container {
        display: flex;
        justify-content: center;
        margin-top: 20px;
        padding-left: 55px;
        padding-right: 10px;
        width: 100%;
        box-sizing: border-box;
    }

    .card {
        width: 100%;
        max-width: 1200px;
        box-sizing: border-box;
        padding: 10px;
        margin-left: 315px;
        margin-top: 100px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    @media only screen and (max-width: 768px) {
        .center-container {
            padding-left: 10px;
            padding-right: 10px;
        }

        .card {
            padding: 10px;
            margin: 0px;
            margin-top: 100px;
        }
    }
</style>

<!-- Attendance Records for Today -->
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
                                <th>Sr</th>
                                <th>EID</th>
                                <th>Name</th>
                                <th>Date</th>
                                <th>Time</th> <!-- Added Time column -->
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Initialize serial number
                            $sr = 1;

                            // Fetch and display data
                            while ($post = mysqli_fetch_assoc($record)) {
                            ?>
                                <tr>
                                    <td><?php echo $sr++; ?></td>
                                    <td><?php echo $post['eid']; ?></td>
                                    <td><?php echo $post['name']; ?></td> <!-- Full Name -->
                                    <td><?php echo $post['date']; ?></td>
                                    <td><?php echo isset($post['time']) ? $post['time'] : 'N/A'; ?></td> <!-- Display time -->
                                    <td>
                                        <?php
                                        // Display attendance status
                                        echo (trim($post['attendance']) == 'Absent') ? '<span style="color: red; font-weight: bold;">' . $post['attendance'] . '</span>' : $post['attendance'];
                                        ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div><!-- ./ Content -->

<?php include('includes/footer.php'); ?>
