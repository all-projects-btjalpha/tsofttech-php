<?php include('includes/header.php'); ?>
<?php include('includes/sidebar.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Total Half Day Attendance</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding: 20px;
        }
        h2 {
            margin-top: 100px;
        }
        p {
            font-size: 1.5em;
            color: #4CAF50;
        }
    </style>
</head>
<body>

<h2>Total Half Day Attendance</h2>

<?php
// Simple database connection
$conn = new mysqli("localhost", "u288428719_attendancew", "C4xwA9/]", "u288428719_attendancew");

// Query to get total half day records
$result = $conn->query("SELECT COUNT(*) as total FROM attendance_taken WHERE attendance = 'Half Day'");
$totalHalfDays = ($result && $row = $result->fetch_assoc()) ? $row['total'] : 0;

echo "<p>Total Half Day Attendance Records: <strong>$totalHalfDays</strong></p>";

// Close connection
$conn->close();
?>

</body>
</html>

<?php include('includes/footer.php'); ?>
