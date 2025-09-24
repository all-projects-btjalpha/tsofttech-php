<?php
include 'header.php';
session_start();

$is_profile_management_active = true;

// Error reporting for debugging
if ($is_profile_management_active) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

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

// Fetch employee details
$username = $_SESSION['user_name'];
$stmt = $conn->prepare("SELECT e.full_name, e.department FROM manage_employee e INNER JOIN users u ON u.username = e.username WHERE u.username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// Initialize employee details
$employee_details = null;
if ($result->num_rows > 0) {
    $employee_details = $result->fetch_assoc();
} else {
    if ($is_profile_management_active) {
        echo "No employee details found.";
    }
}

// Fetch today's attendance
$current_date = date('Y-m-d');
$today_stmt = $conn->prepare("SELECT attendance, time FROM attendance_taken WHERE eid = ? AND date = ?");
$today_stmt->bind_param("ss", $username, $current_date);
$today_stmt->execute();
$today_result = $today_stmt->get_result();
$today_attendance = $today_result->fetch_assoc();

// Pagination logic
$records_per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $records_per_page;

// Fetch attendance history with pagination and proper order
$attendance_stmt = $conn->prepare("SELECT date, attendance, time FROM attendance_taken WHERE eid = ? ORDER BY date DESC LIMIT ?, ?");
$attendance_stmt->bind_param("sii", $username, $offset, $records_per_page);
$attendance_stmt->execute();
$attendance_result = $attendance_stmt->get_result();

$attendance_data = [];
while ($row = $attendance_result->fetch_assoc()) {
    $attendance_data[$row['date']] = ['status' => $row['attendance'], 'time' => $row['time']];
}

// Get total attendance records count for pagination
$count_stmt = $conn->prepare("SELECT COUNT(*) FROM attendance_taken WHERE eid = ?");
$count_stmt->bind_param("s", $username);
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$total_records = $count_result->fetch_row()[0];
$total_pages = ceil($total_records / $records_per_page);

// Calculate the first and last dates of the previous month
$first_day_prev_month = date('Y-m-01', strtotime("first day of last month"));
$last_day_prev_month = date('Y-m-t', strtotime("last day of last month"));

// Code to check if a date is in the previous month
function is_previous_month($date) {
    global $first_day_prev_month, $last_day_prev_month;
    return (strtotime($date) >= strtotime($first_day_prev_month) && strtotime($date) <= strtotime($last_day_prev_month));
}

// Close the statements and connection
$stmt->close();
$today_stmt->close();
$attendance_stmt->close();
$count_stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to bottom right, #a8caba, #5eaaa8);
            margin: 0;
            padding-top: 100px; /* Space for fixed header */
            padding-bottom: 50px; /* Space for fixed footer */
            color: #333;
        }

        .header {
            background-color: #e83e8c;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            height: 70px;
            width: 100%;
            position: fixed;
            top: 0;
            z-index: 1000;
        }

        .dashboard-container {
            background-color: #ffffff;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            margin: 20px auto;
            width: 90%;
            max-width: 800px;
        }

        .dashboard-info div {
            margin-bottom: 12px;
        }

        .dashboard-info strong {
            color: #49506b;
        }

        .attendance-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .attendance-table th, .attendance-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .attendance-table th {
            background-color: #f2f2f2;
        }

        .attendance-table td {
            text-align: center;
        }

        .footer {
            background-color: black;
            color: white;
            text-align: center;
            padding: 10px 0;
            position: fixed;
            left: 0;
            bottom: 0;
            width: 100%;
            z-index: 1000;
        }

        /* Media Queries for Responsive Design */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 15px;
            }

            .dashboard-info div {
                margin-bottom: 10px;
            }

            .attendance-table th, .attendance-table td {
                padding: 6px;
            }
        }
    </style>
</head>
<body>
<div class="dashboard-container">
    <h2>Welcome, <?php echo htmlspecialchars($employee_details['full_name'] ?? 'User'); ?></h2>
    <div class="dashboard-info">
        <div><strong>Department:</strong> <?php echo htmlspecialchars($employee_details['department'] ?? 'Not Assigned'); ?></div>
        <div><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></div>
    </div>

    <h3>Today's Attendance</h3>
    <?php if ($today_attendance): ?>
        <p>Status: <strong><?php echo htmlspecialchars($today_attendance['attendance']); ?></strong></p>
        <p>Time: <strong><?php echo htmlspecialchars($today_attendance['time']); ?></strong></p>
    <?php else: ?>
        <p>No attendance marked for today.</p>
    <?php endif; ?>

    <h3>Attendance History</h3>
    <table class="attendance-table">
        <thead>
        <tr>
            <th>Date</th>
            <th>Attendance Status</th>
            <th>Attendance Time</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!empty($attendance_data)): ?>
            <?php foreach ($attendance_data as $date => $data): ?>
                <?php 
                $day_of_week = date('l', strtotime($date)); // Get the day of the week (e.g., Sunday)
                $date_color = (is_previous_month($date) ? 'red' : 'black');
                $status_color = ($data['status'] === 'Absent' ? 'red' : 'black');

                // Check if it's Sunday
                $display_date = ($day_of_week == 'Sunday') ? 'Sunday' : date('Y-m-d', strtotime($date));
                ?>
                <tr>
                    <td style="color: <?php echo $date_color; ?>;">
                        <?php echo $display_date; ?> <!-- Display Sunday or regular date -->
                    </td>
                    <td style="color: <?php echo $status_color; ?>;">
                        <?php echo htmlspecialchars($data['status']); ?>
                    </td>
                    <td><?php echo htmlspecialchars($data['time']); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="3">No attendance records found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?>">Previous</a>
        <?php endif; ?>

        <?php if ($page < $total_pages): ?>
            <a href="?page=<?php echo $page + 1; ?>">Next</a>
        <?php endif; ?>
    </div>
</div>

<div class="footer">
    <p>&copy; 2024 T Soft Tech | All Rights Reserved</p>
</div>
</body>
</html>
