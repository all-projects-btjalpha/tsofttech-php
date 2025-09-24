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
    .mb--5 { margin-bottom: 5px !important; }
    .pt-10 { padding-top: 10px; }
    .padd-10 { padding: 13px 20px !important; }
</style>

<!-- Content -->
<div class="content">
    <div class="page-header">
        <div>
            <h3>Dashboard, <?php echo "Welcome, " . $_SESSION['user_name2']; ?></h3>
        </div>
        <div>
            <h4>Admin / <span><a href="index.php">Dashboard</a></span></h4>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 col-md-12">
            <div class="card bg-secondary">
                <div class="card-body padd-10">
                    <h6 class="card-title d-flex justify-content-between mb--5">Total Employee</h6>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="font-size-28"><?php echo $totalEmployees; ?></div>
                        <div class="icon-block icon-block-xl icon-block-floating icon-block-outline-white opacity-7">
                            <i class="ti-user"></i>
                        </div>
                    </div>
                    <p class="mb-0 pt-10">
                        <a href="employee.php?view_employee=view_employee" class="btn btn-dark btn-rounded text-white">View All</a>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-12">
            <div class="card bg-info">
                <div class="card-body padd-10">
                    <h6 class="card-title d-flex justify-content-between mb--5">Total Half Day</h6>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="font-size-30"><?php echo "$totalHalfDays "; ?></div>
                        <div class="icon-block icon-block-xl icon-block-floating icon-block-outline-white opacity-7">
                            <i class="ti-package"></i>
                        </div>
                    </div>
                    <p class="mb-0 pt-10">
                        <a href="halfday.php" class="btn btn-danger btn-rounded text-white">View All</a>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-12">
            <div class="card bg-warning">
                <div class="card-body padd-10">
                    <h6 class="card-title d-flex justify-content-between mb--5">Salary History</h6>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="font-size-28">&nbsp;<?php echo $total; ?></div>
                        <div class="icon-block icon-block-xl icon-block-floating icon-block-outline-white opacity-7">
                            <i class="fas fa-rupee-sign"></i>
                        </div>
                    </div>
                    <p class="mb-0 pt-10">
                        <a href="salary_history.php" class="btn btn-light btn-rounded">View All</a>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-12">
            <div class="card bg-success">
                <div class="card-body padd-10">
                    <h6 class="card-title d-flex justify-content-between mb--5">Today Attendance</h6>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="font-size-28">
                            <?php echo $totalPresent; ?>/<?php echo $totalAbsent; ?>
                        </div>
                        <div class="icon-block icon-block-xl icon-block-floating icon-block-outline-white opacity-7">
                            <i class="ti-arrow-right"></i>
                        </div>
                    </div>
                    <p class="mb-0 pt-10">
                        <a href="viewattendanceadmin.php" class="btn btn-secondary btn-rounded text-white">View All</a>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-12">
            <div class="card bg-dark">
                <div class="card-body padd-10">
                    <h6 class="card-title d-flex justify-content-between mb--5">Total Attendance</h6>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="font-size-28">34</div>
                        <div class="icon-block icon-block-xl icon-block-floating icon-block-outline-white opacity-7">
                            <i class="ti-arrows-horizontal"></i>
                        </div>
                    </div>
                    <p class="mb-0 pt-10">
                        <a href="viewattendanceadminfull.php" class="btn btn-warning btn-rounded">View All</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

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
                                <!--<th>Location</th>-->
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
                                    <td><?php echo $post['name']; ?></td>
                                    <td><?php echo $post['date']; ?></td>
                                    <td><?php echo isset($post['time']) ? $post['time'] : 'N/A'; ?></td> <!-- Display time -->
                                    <td>
                                        <?php
                                        // Display attendance status
                                        echo (trim($post['attendance']) == 'Absent') ? '<span style="color: red; font-weight: bold;">' . $post['attendance'] . '</span>' : $post['attendance'];
                                        ?>
                                    </td>
                                    <td>
                                        <!---<a href="#" class="text-primary" onclick="showLocation('<?php //echo $post['location_name']; ?>')">
                                            <i class="ti-eye"></i>
                                        </a>---> 
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ./ Content -->

<!-- Location Modal -->
<div id="locationModal" class="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Location Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="locationDetails"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function showLocation(location) {
    document.getElementById('locationDetails').innerText = location;
    $('#locationModal').modal('show'); // Use jQuery to show the modal
}
</script>

<?php include('includes/footer.php'); ?>
