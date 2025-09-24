<?php 
//session_start();

// Check if user is logged in
//if (!isset($_SESSION['name'])) {
  //  header("location: login.php"); 
    //exit();
//}

include("includes/header.php");
include("includes/sidebar.php");

?>

<style>
body {
    font-family: Arial, sans-serif;
}

.h1_index {
    color: #4a4a4a;
    margin-bottom: 20px;
}

.a_color {
    text-decoration: none;
    color: white;
}

.btn-lg {
    padding: 10px 20px;
}

.container-fluid {
    background-color: lavenderblush;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    max-width: 1200px; /* Set maximum width for desktop *//* Center the container */
    padding: 20px; /* Add some padding */
   margin-top: 80px;
   
   

.form-group {
    margin-bottom: 15px;
}

.form-control {
    border-radius: 5px;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
}

.btn-success {
    background-color: #28a745;
    border-color: #28a745;
}

.btn-success:hover {
    background-color: #218838;
    border-color: #1e7e34;
}

@media (min-width: 768px) {
    .form-group {
        display: flex;
        align-items: center; /* Center label and input vertically */
    }
    .form-group label {
        flex: 1; /* Allow labels to take 1 part of the space */
        text-align: right; /* Align labels to the right */
        margin-right: 50px; /* Add some space between label and input */
    }
    .form-group .col-sm-8,
    .form-group .col-md-6 {
        flex: 2; /* Inputs take 2 parts of the space */
    }
    .container-fluid
    {
          margin-right:2000px;
          margin-top:80px;
       align-items:end;
    }
    .a_color
    {
        margin-left:120px;
        align-items:end;
    }
}
</style>

<div class="container-fluid">
    <h1 class="h1_index text-center">Update Employee Details.</h1>
    <br>
    <a class="a_color" href="index.php">
        <button type="button" class="btn btn-primary btn-lg">Admin Dashboard</button>
    </a>
    <br><br>

    <div class="row justify-content-center">
        <div class="col-12 col-md-8">
            <form action="" method="post">
                <?php
                // Make connection
                $con = mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');

                if ($con->connect_error) {
                    die("Connection failed: " . $con->connect_error);
                }

                // Fetch employee details based on ID
                $edit_id = @$_GET['edit'];
                $sql = "SELECT * FROM `employee_details` WHERE id='$edit_id'";
                $record = mysqli_query($con, $sql);

                while ($post = mysqli_fetch_assoc($record)) {
                ?>
                    <!-- Display the form fields for employee details -->
                    <div class="form-group row">
                        <label for="id" class="col-sm-4 col-md-3 col-form-label">Employee ID</label>
                        <div class="col-sm-8 col-md-6">
                            <input type="text" readonly class="form-control" id="id" value="<?php echo $post['id']; ?>">
                        </div>
                    </div>

                    <!-- More fields for employee details -->
                    <div class="form-group row">
                        <label for="name" class="col-sm-4 col-md-3 col-form-label">Name</label>
                        <div class="col-sm-8 col-md-6">
                            <input type="text" name="name" class="form-control" id="name" value="<?php echo $post['name']; ?>">
                        </div>
                    </div>

                    <div class="form-group row">
    <label for="gender" class="col-sm-4 col-md-3 col-form-label">Gender</label>
    <div class="col-sm-8 col-md-6">
        <input type="text" name="gender" class="form-control" id="gender" value="<?php echo $post['gender']; ?>">
    </div>
</div>

<div class="form-group row">
    <label for="email" class="col-sm-4 col-md-3 col-form-label">Email</label>
    <div class="col-sm-8 col-md-6">
        <input type="email" name="email" class="form-control" id="email" value="<?php echo $post['email']; ?>">
    </div>
</div>

<div class="form-group row">
    <label for="joining_date" class="col-sm-4 col-md-3 col-form-label">Joining Date</label>
    <div class="col-sm-8 col-md-6">
        <input type="date" name="dateofbirth" class="form-control" id="joining_date" value="<?php echo $post['joining_date']; ?>">
    </div>
</div>

<div class="form-group row">
    <label for="contact_no" class="col-sm-4 col-md-3 col-form-label">Contact No</label>
    <div class="col-sm-8 col-md-6">
        <input type="text" name="contact_no" class="form-control" id="contact_no" value="<?php echo $post['contact_no']; ?>">
    </div>
</div>

<div class="form-group row">
    <label for="department" class="col-sm-4 col-md-3 col-form-label">Department</label>
    <div class="col-sm-8 col-md-6">
        <input type="text" name="department" class="form-control" id="department" value="<?php echo $post['department']; ?>">
    </div>
</div>

<div class="form-group row">
    <label for="experience" class="col-sm-4 col-md-3 col-form-label">Experience</label>
    <div class="col-sm-8 col-md-6">
        <input type="text" name="experience" class="form-control" id="experience" value="<?php echo $post['experience']; ?>">
    </div>
</div>

                    
                <?php 
                } 
                ?>

                <div class="form-group text-center">
                    <button type="submit" name="update" value="update" class="btn btn-success btn-lg">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
if (isset($_POST['update'])) {
    // Make connection
    $con = mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');

    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    // Retrieve form data
    $update_id = @$_GET['edit'];
    $name = $_POST["name"];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $DOB = $_POST['dateofbirth'];
    $contact = $_POST['contact_no'];
    $department = $_POST['department'];
    $experience = $_POST['experience'];

    // Update query
    $sql1 = "UPDATE `employee_details` SET 
            `name`='$name', 
            `gender`='$gender', 
            `email`='$email', 
            `DOB`='$DOB', 
            `contact_no`='$contact', 
            `department`='$department', 
            `experience`='$experience' 
            WHERE id='$update_id'";

    if (mysqli_query($con, $sql1)) {
        echo "<script>
            alert('Employee details updated successfully.');
            window.location.href = 'employee.php?view_employee=view_employee';
        </script>";
    } else {
        echo "<script>
            alert('Cannot update employee details. Some error occurred.');
            window.location.href = 'employee.php?view_employee=view_employee';
        </script>";
    }
    
    $con->close();  // Close connection
}
?>

<?php include("includes/footer.php"); ?>
