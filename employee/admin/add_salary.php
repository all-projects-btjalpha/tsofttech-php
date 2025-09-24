<?php 


    session_start(); 
    // Check if the admin user is logged in
if (!isset($_SESSION['user_name2'])) {
    // If admin session is not set, redirect to the login page
    header("Location: login.php");
    exit();
}

include("includes/header.php") ?> 
<?php include("includes/sidebar.php") ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Salary Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <style>
        body {
            background-color: #f4f4f4; /* Added background color */
        }
        header {
            width: 100%;
        }
        h2 {
            text-align: end;
            color: white;
            font-weight: bold;
            margin-top:80px;
            margin-right:405px;
          
        }
        span
        {
            color:black;
        }
        form {
            max-width: 800px; /* Increased max-width */
            width: 90%; /* Set to 90% of the viewport width */
            margin: 20px auto; /* Added top and bottom margin */
            margin-right:190px;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 8px;
            color: #333;
        }
        input[type="text"],
        input[type="date"],
        input[type="number"],
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #a9b30f;
            border: none;
            border-radius: 4px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }

        /* Responsive styles */
        @media (max-width: 600px) {
            form {
                width: 95%; /* Use more width on small screens */
                padding: 15px; /* Adjust padding for smaller screens */
                margin-left:10px;
            }
             h2 {
            text-align: center;
            color: white;
            font-weight: bold;
            margin-top:80px;
            text-align:center;
            margin-left:25px;
            
            
         
        }
        span
        {
            color:black;
        }
        }
    </style>
    <script>
        function calculateSalary() {
            let basicSalary = parseFloat(document.getElementById('basic_salary').value) || 0;
            let leaveCount = parseInt(document.getElementById('leave_days_count').value) || 0;
            let halfDayCount = parseInt(document.getElementById('half_days').value) || 0;
            let advanceSalary = parseFloat(document.getElementById('advance_salary').value) || 0;

            let dailyRate = basicSalary / 30;

            let leaveDeduction = leaveCount * dailyRate;
            let halfDayDeduction = halfDayCount * (dailyRate / 2);

            let inHandSalary = basicSalary - leaveDeduction - halfDayDeduction - advanceSalary;

            if (inHandSalary < 0) {
                alert("The in-hand salary cannot be negative.");
                inHandSalary = 0;
            }

            document.getElementById('in_hand_salary').value = inHandSalary.toFixed(2);
        }

        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#leave_days", {
                mode: "multiple",
                dateFormat: "Y-m-d",
                onChange: function(selectedDates) {
                    document.getElementById('leave_days_count').value = selectedDates.length;
                    calculateSalary();
                }
            });
        });
    </script>
</head>
<body>
    <h2><a href="index.php" class="btn btn-primary btn-lg mx-2">Dashboard</a> <span>Employee Salary </span></h2>

    <?php
    
    // Make connection
    $conn = mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $em_name = htmlspecialchars($_POST['em_name']);
        $designation = htmlspecialchars($_POST['designation']);
        $joining_date = htmlspecialchars($_POST['joining_date']);
        $leave_days = count(explode(',', $_POST['leave_days']));
        $half_days = intval($_POST['half_days']);
        $basic_salary = floatval($_POST['basic_salary']);
        $advance_salary = floatval($_POST['advance_salary']);
        $in_hand_salary = floatval($_POST['in_hand_salary']);

        $stmt = $conn->prepare("INSERT INTO salary (em_name, designation, joining_date, leave_days, half_days, basic_salary, advance_salary, in_hand_salary) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiiidd", $em_name, $designation, $joining_date, $leave_days, $half_days, $basic_salary, $advance_salary, $in_hand_salary);

        if ($stmt->execute()) {
            echo "<p style='color:white;'>Record inserted successfully</p>";
        } else {
            echo "<p style='color:red;'>Error: " . htmlspecialchars($stmt->error) . "</p>";
        }

        $stmt->close();
    }

    mysqli_close($conn);
    ?>

    <form action="" method="POST">
        <label for="em_name">Employee Name:</label>
        <input type="text" id="em_name" name="em_name" required>

        <label for="designation">Designation:</label>
        <select id="designation" name="designation" required>
            <option value="">Select Designation</option>
            <option value="HR">HR</option>
            <option value="TL">TL</option>
            <option value="Full Stack Developer">Full Stack Developer</option>
            <option value="Front End Developer">Front End Developer</option>
            <option value="PHP Developer">PHP Developer</option>
            <option value="Senior PHP Developer">Senior PHP Developer</option>
            <option value="Business Developer">Business Developer</option>
            <option value="Graphic Developer">Graphic Developer</option>
            <option value="Digital Marketer">Digital Marketer</option>
            <option value="Manager">Manager</option>
            <option value="Office Boy">Office Boy</option>
            <option value="Android Developer">Android Developer</option>
            <option value="Senior Android Developer">Senior Android Developer</option>
        </select>

        <label for="joining_date">Joining Date:</label>
        <input type="date" id="joining_date" name="joining_date" required>

        <label for="basic_salary">Basic Salary:</label>
        <input type="number" step="0.01" id="basic_salary" name="basic_salary" required oninput="calculateSalary()">

        <label for="leave_days">Leave Days/Date:</label>
        <input type="text" id="leave_days" name="leave_days" required placeholder="Select leave dates">
        <input type="hidden" id="leave_days_count" name="leave_days_count" value="0">

        <label for="half_days">Half Days:</label>
        <input type="number" id="half_days" name="half_days" value="0" required oninput="calculateSalary()">

        <label for="advance_salary">Advance Salary:</label>
        <input type="number" step="0.01" id="advance_salary" name="advance_salary" value="0" oninput="calculateSalary()">

        <label for="in_hand_salary">In-Hand Salary:</label>
        <input type="number" step="0.01" id="in_hand_salary" name="in_hand_salary" readonly>

        <input type="submit" value="Submit">
    </form>
</body>
</html>
<?php include("includes/footer.php") ?>
