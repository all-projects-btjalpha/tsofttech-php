<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 800px; /* Set a max width for larger screens */
            margin: 80px auto; /* Center the container with top margin */
            padding: 20px; /* Add some padding inside the container */
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
        }
        @media (max-width: 600px) {
            .container {
                margin: 20px; /* Reduce margin on smaller screens */
                margin-top:20px;
                padding: 10px; /* Reduce padding on smaller screens */
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Add Attendance</h1>
    <?php
    if (isset($_POST['submit'])) {
        // Establish a database connection
        
// Make connection
$con = mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');
        // Check the connection
        if ($con->connect_error) {
            die("Connection error: " . $con->connect_error);
        }

        // Ensure that the 'numbers' key is set and valid
        if (isset($_POST['numbers']) && is_numeric($_POST['numbers'])) {
            $s = "INSERT INTO `attendance_taken`(`eid`, `name`, `date`, `attendance`) VALUES ";

            // Loop through each record based on 'numbers'
            for ($i = 0; $i < $_POST['numbers']; $i++) {
                // Sanitize the inputs
                $eid = mysqli_real_escape_string($con, $_POST['eid'][$i]);
                $name = mysqli_real_escape_string($con, $_POST['name'][$i]);
                $date = mysqli_real_escape_string($con, $_POST['date'][$i]);
                $attendance = mysqli_real_escape_string($con, $_POST['attendance'][$i]);

                // Append each value set to the query
                $s .= "('$eid', '$name', '$date', '$attendance'),";
            }

            // Remove the last comma from the query
            $s = rtrim($s, ',');

            // Execute the query
            if (mysqli_query($con, $s)) {
                ?>
                <script>
                    if (!alert('Attendance added successfully.')) {
                        window.location = "attendancepanel.php";
                    }
                </script>
                <?php
            } else {
                ?>
                <script>
                    if (!alert('Cannot add attendance. Some error occurred: <?php echo mysqli_error($con); ?>')) {
                        window.location = "attendancepanel.php";
                    }
                </script>
                <?php
            }
        } else {
            ?>
            <script>
                alert('Invalid number of records or missing "numbers" field.');
                window.location = "attendancepanel.php";
            </script>
            <?php
        }

        // Close the connection
        mysqli_close($con);
    }
    ?>
</div>

</body>
</html>
