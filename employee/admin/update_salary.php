<?php
// Include the header
include("header.php");

// Database connection
$conn = mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$em_name = $designation = $joining_date = $leave_days = $half_days = $basic_salary = $advance_salary = $in_hand_salary = '';

// Check if ID is provided in the URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Fetch the current salary details
    $result = $conn->query("SELECT * FROM salary WHERE id = $id");
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $em_name = $row['em_name'];
        $designation = $row['designation'];
        $joining_date = $row['joining_date'];
        $leave_days = $row['leave_days'];
        $half_days = $row['half_days'];
        $basic_salary = $row['basic_salary'];
        $advance_salary = $row['advance_salary'];
        $in_hand_salary = $row['in_hand_salary'];
    } else {
        echo "<p style='color:red; text-align: center;'>No record found.</p>";
        exit;
    }
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize form data
    $em_name = htmlspecialchars($_POST['em_name']);
    $designation = htmlspecialchars($_POST['designation']);
    $joining_date = htmlspecialchars($_POST['joining_date']);
    $leave_days = intval($_POST['leave_days']);
    $half_days = intval($_POST['half_days']);
    $basic_salary = floatval($_POST['basic_salary']);
    $advance_salary = floatval($_POST['advance_salary']);
    
    // Calculate deductions based on leave days and half days
    $daily_rate = $basic_salary / 30; // Assuming a month has 30 days
    $deduction = ($leave_days * $daily_rate) + ($half_days * ($daily_rate / 2)); // Corrected half day deduction
    $in_hand_salary = $basic_salary - $advance_salary - $deduction;
    
    // Prepared statement to update data
    $stmt = $conn->prepare("UPDATE salary SET em_name=?, designation=?, joining_date=?, leave_days=?, half_days=?, basic_salary=?, advance_salary=?, in_hand_salary=? WHERE id=?");
    $stmt->bind_param("sssiiiddi", $em_name, $designation, $joining_date, $leave_days, $half_days, $basic_salary, $advance_salary, $in_hand_salary, $id);
    
    if ($stmt->execute()) {
        // Redirect to salary.php after successful update
        header("Location: salary.php?id=" . $id); // Redirect to salary page with the employee ID
        exit(); // Ensure no further code is executed
    } else {
        echo "<p style='color:red; text-align: center;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Salary</title>
    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
            text-align: center;
        }
        h2 {
            color: #333;
        }
        form {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        label {
            text-align: start;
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
    </style>
    <script>
        function calculateInHandSalary() {
            const basicSalary = parseFloat(document.getElementById('basic_salary').value) || 0;
            const advanceSalary = parseFloat(document.getElementById('advance_salary').value) || 0;
            const leaveDays = parseInt(document.getElementById('leave_days').value) || 0;
            const halfDays = parseInt(document.getElementById('half_days').value) || 0;

            const dailyRate = basicSalary / 30; // Assuming a month has 30 days
            const deduction = (leaveDays * dailyRate) + (halfDays * (dailyRate / 2)); // Corrected half day deduction
            const inHandSalary = basicSalary - advanceSalary - deduction;

            document.getElementById('in_hand_salary').value = inHandSalary.toFixed(2);
        }
    </script>
</head>
<body>

<h2>Update Employee Salary</h2>

<!-- Update Salary Form -->
<form action="" method="POST">
    <label for="em_name">Employee Name:</label>
    <input type="text" id="em_name" name="em_name" value="<?php echo $em_name; ?>" required>

    <label for="designation">Designation:</label>
    <select id="designation" name="designation" required>
        <option value="">Select Designation</option>
        <option value="Full Stack Developer" <?php echo ($designation == "Full Stack Developer") ? 'selected' : ''; ?>>Full Stack Developer</option>
        <option value="Front End Developer" <?php echo ($designation == "Front End Developer") ? 'selected' : ''; ?>>Front End Developer</option>
        <option value="PHP Developer" <?php echo ($designation == "PHP Developer") ? 'selected' : ''; ?>>PHP Developer</option>
        <option value="Senior PHP Developer" <?php echo ($designation == "Senior PHP Developer") ? 'selected' : ''; ?>>Senior PHP Developer</option>
        <option value="Business Developer" <?php echo ($designation == "Business Developer") ? 'selected' : ''; ?>>Business Developer</option>
        <option value="Graphic Developer" <?php echo ($designation == "Graphic Developer") ? 'selected' : ''; ?>>Graphic Developer</option>
        <option value="Digital Marketer" <?php echo ($designation == "Digital Marketer") ? 'selected' : ''; ?>>Digital Marketer</option>
        <option value="Manager" <?php echo ($designation == "Manager") ? 'selected' : ''; ?>>Manager</option>
        <option value="HR" <?php echo ($designation == "HR") ? 'selected' : ''; ?>>HR</option>
        <option value="Office Boy" <?php echo ($designation == "Office Boy") ? 'selected' : ''; ?>>Office Boy</option>
        <option value="Android Developer" <?php echo ($designation == "Android Developer") ? 'selected' : ''; ?>>Android Developer</option>
        <option value="Senior Android Developer" <?php echo ($designation == "Senior Android Developer") ? 'selected' : ''; ?>>Senior Android Developer</option>
    </select>

    <label for="joining_date">Joining Date:</label>
    <input type="date" id="joining_date" name="joining_date" value="<?php echo $joining_date; ?>" required>

    <label for="leave_days">Leave Days:</label>
    <input type="text" id="leave_days" name="leave_days" value="<?php echo $leave_days; ?>" required placeholder="Enter leave days" onchange="calculateInHandSalary()">

    <label for="half_days">Half Days:</label>
    <input type="number" id="half_days" name="half_days" value="<?php echo $half_days; ?>" required onchange="calculateInHandSalary()">

    <label for="basic_salary">Basic Salary:</label>
    <input type="number" step="0.01" id="basic_salary" name="basic_salary" value="<?php echo $basic_salary; ?>" required onchange="calculateInHandSalary()">

    <label for="advance_salary">Advance Salary:</label>
    <input type="number" step="0.01" id="advance_salary" name="advance_salary" value="<?php echo $advance_salary; ?>" required onchange="calculateInHandSalary()">

    <label for="in_hand_salary">In-Hand Salary:</label>
    <input type="number" step="0.01" id="in_hand_salary" name="in_hand_salary" value="<?php echo $in_hand_salary; ?>" readonly>

    <input type="submit" value="Update Salary">
</form>

</body>
</html>

<?php include("footer.php"); ?>
