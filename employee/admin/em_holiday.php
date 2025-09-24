<?php



session_start(); // Start the session

// Check if the admin user is logged in
if (!isset($_SESSION['user_name2'])) {
    // If admin session is not set, redirect to the login page
    header("Location: login.php");
    exit();
}



include("includes/header.php");
include("includes/sidebar.php"); 
// Database connection
$con = mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch employees who have marked "Absent" in attendance along with the latest absence date
$employee_absence_query = "
    SELECT eid, name, COUNT(*) as total_absences, MAX(date) as latest_absence_date 
    FROM attendance_taken 
    WHERE attendance = 'Absent' 
    GROUP BY eid";
$employee_absences_result = mysqli_query($con, $employee_absence_query);
?>

<style>
    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }
    .container {
        margin-top: 90px;
        margin-left: 350px;
        flex: 1; /* Allow the container to grow and fill the space */
    }
    .absence-card {
        background-color: #f8f9fa;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        margin-top: 50px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        text-align: center;
    }
    .absence-card h4 {
        font-size: 1.5rem;
        margin-bottom: 10px;
    }
    .absence-card p {
        font-size: 1.2rem;
        color: #555;
    }
    table {
        width: 100%; /* Full width for the table */
        border-collapse: collapse; /* Collapse borders */
        background-color: white; /* Table background color */
    }
    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
    th {
        background-color: #007bff; /* Header background color */
        color: white; /* Header text color */
    }
    tr:hover {
        background-color: #f1f1f1; /* Change background color on hover */
    }

    /* Media query for responsiveness */
    @media (max-width: 768px) {
        .container {
            margin-left:0px;/* Adjust margin for smaller screens */
            margin-right:0px;/* Adjust margin for smaller screens */
        }
        table {
            font-size: 14px; /* Reduce font size for smaller screens */
        }
    }
</style>

<div class="container">
    <h1 class="text-center">Employee Absence Summary</h1>
    <hr>

    <!-- Display Employee Absence Totals -->
    <div class="row">
        <div class="col-md-12">
            <?php if (mysqli_num_rows($employee_absences_result) > 0): ?>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Employee Name</th>
                            <th>Total Absences</th>
                            <th>Latest Absence Date</th> <!-- New column for latest absence date -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($employee = mysqli_fetch_assoc($employee_absences_result)): ?>
                            <tr>
                                <td><?php echo $employee['eid']; ?></td>
                                <td><?php echo $employee['name']; ?></td>
                                <td><?php echo $employee['total_absences']; ?></td>
                                <td><?php echo $employee['latest_absence_date']; ?></td> <!-- Display latest absence date -->
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-center">No employee absences found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>
