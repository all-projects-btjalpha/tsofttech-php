<?php 
//session_start();
error_reporting(0);

//if(!isset($_SESSION['name'])) {
  //  header("location: login.php"); 
//} else {
?>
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

    date_default_timezone_set('Asia/Kolkata');
    $date = date("Y-m-d");
    $ThisDate = date("d-m-Y", strtotime($date));
?>
</br>
</br>
</br>
</br>
<style>
/* General container styling */
.container-fluid {
    background-color: #78d8;
    padding-right: 20px;
    padding-left: 270px;
}

.container {
    max-width: 1200px;
    margin-left: 300px; /* Center the container */
}

/* Table styling */
.table-responsive {
    margin-top: 20px;
}

/* Media Queries */

/* For smaller devices (tablets and below) */
@media (max-width: 991px) {
    .container {
        margin-left: auto; /* Remove large left margin */
        margin-right: auto;
        padding-left: 15px;
        padding-right: 15px;
    }
}

/* For mobile devices (portrait) */
@media (max-width: 768px) {
    .container-fluid {
        padding-left: 10px;
        padding-right: 10px;
    }

    .container {
        margin-left: auto; /* Remove the large left margin */
        margin-right: auto;
        padding-left: 10px;
        padding-right: 10px;
    }

    h1.text-center {
        font-size: 24px; /* Adjust heading size for smaller screens */
    }

    .btn-lg {
        font-size: 14px; /* Adjust button font size */
        padding: 10px 15px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .table {
        font-size: 12px; /* Reduce table font size for better fit */
    }

    /* Adjust button size for smaller screens */
    .btn {
        font-size: 12px;
        padding: 8px 12px;
    }
}

/* For extra small mobile devices (e.g., iPhone SE) */
@media (max-width: 576px) {
    h1.text-center {
        font-size: 20px;
    }

    .btn-lg {
        font-size: 12px;
        padding: 8px 12px;
    }

    .table {
        font-size: 10px; /* Further reduce table font size */
    }

    /* Adjust margins for very small screens */
    .container {
        margin-left: 5px;
        margin-right: 5px;
    }

    /* Align buttons in center */
    .text-center {
        text-align: center;
    }
}
</style>

<div class="container-fluid" style="background-color:#78d8;">
    <div class="row" >
        <div class="col-12">
            <h1 class="text-center">Attendance Panel</h1>
            <div class="text-center my-3">
                <a href="login.php" class="btn btn-primary btn-lg mx-2">Logout</a>
                <a href="index.php" class="btn btn-primary btn-lg mx-2">Dashboard</a>
            </div>
        </div>
    </div>
</div>  

<?php 
    
$con = mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');
    $result = mysqli_query($con, "SELECT `date` FROM `attendance_taken` WHERE date = '$ThisDate'");
    $row = mysqli_fetch_array($result);
    $total = $row[0];
    $today = strval($total);
    if ($total == $ThisDate){
?> 
    <div class="container" style="height:58vh;">
        <h3 class="text-center">Attendance for Today (<?php echo $ThisDate; ?>) has been taken.</h3>
        <h4 class="text-center">View Today's attendance</h4>
        <div class="text-center my-3">
            <a href="viewattendanceadmin.php" class="btn btn-warning">Here</a>
        </div>
        <h3 class="text-center">If you want to update the attendance for today:</h3>
        <div class="text-center my-3">
            <form action="updateattendance.php" method="post">
                <button type="submit" class="btn btn-warning">Update Attendance</button>
            </form>
        </div>
        <h3 class="text-center">If you want to delete and retake attendance:</h3>
        <div class="text-center my-3">
            <form action="deleteattendancetoday.php" method="post">
                <button type="submit" name="delete" class="btn btn-danger">Delete Today's Attendance</button>
            </form>
        </div>
    </div>

<?php
    } else {
?>

<div class="container">
    <h4 class="text-center">Attendance Can Be Taken Only Once Per Date</h4>  
    <h3 class="text-center">Today is: <?php echo $ThisDate; ?></h3>

    <?php 
        $result = mysqli_query($con, "SELECT count(1) FROM employee_details");
        $row = mysqli_fetch_array($result);
        $total = $row[0];
    ?>

   <div class="table-responsive ">
    <form action="insertattendance.php" method="post">
        <input type="hidden" name="numbers" value="<?php echo $total; ?>"> <!-- Add this line -->

        <table class="table table-striped text-center">
            <thead>
                <tr>
                    <th>Emp_Id</th>
                    <th>Name</th>
                    <th>Present</th>
                    <th>Absent</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM `employee_details`";
                $record = mysqli_query($con, $sql);
                
                while($post = mysqli_fetch_assoc($record)) {
                ?>
                <tr>
                    <td><?php echo $post['id']; ?></td>
                    <td><?php echo $post['name']; ?></td>
                    <td>
                        <label>
                            <input type="checkbox" name="attendance[]" value="Present"> Present
                        </label>
                    </td>
                    <td>
                        <label>
                            <input type="checkbox" name="attendance[]" value="Absent"> Absent
                        </label>
                    </td>
                </tr>
                <input type="hidden" value="<?php echo $post['id']; ?>" name="eid[]" />
                <input type="hidden" value="<?php echo $post['name']; ?>" name="name[]" />
                <input type="hidden" value="<?php echo $ThisDate; ?>" name="date[]" />
                <?php } ?> <!-- while ended here -->
            </tbody>
        </table>
        <div class="text-center my-3">
            <button type="submit" name="submit" value="submit" class="btn btn-success">Submit</button>
        </div>
    </form> 
</div>


<?php 
    } // else ended here
//} // session ended here 
include("includes/footer.php"); 
?>
