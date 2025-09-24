<?php
if (isset($_POST['submit'])) {
  
// Make connection
$con = mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');

    if ($con->connect_error) {
        die("Connection error");
    } else {
        echo "Connected successfully";
    }

    $name = $_POST["name"];
    $gender = $_POST["gender"];
    $email = $_POST['email'];
    $DOB = $_POST["dateofbirth"];
    $Contact_No = $_POST["contact"];
    $department = $_POST["department"];
    $experience = $_POST["experience"];

    // Corrected SQL statement
    $sql = "INSERT INTO `employee_details`(`name`, `gender`, `email`, `DOB`, `contact_no`, `department`, `experience`) VALUES ('$name','$gender','$email','$DOB','$Contact_No','$department','$experience')";

    if (mysqli_query($con, $sql)) {
        ?>
        <script>
            if (!alert('Employee added successfully.')) {
                window.location = "index.php?view_employee=view_employee";
            }
        </script>
        <?php
    } else {
        ?>
        <script>
            if (!alert("Cannot add employee. Some error occurred.")) {
                window.location = "index.php?view_employee=view_employee";
            }
        </script>
        <?php
    }
}
?>
