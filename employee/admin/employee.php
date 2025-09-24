<?php 


session_start(); // Start the session

// Check if the admin user is logged in
if (!isset($_SESSION['user_name2'])) {
    // If admin session is not set, redirect to the login page
    header("Location: login.php");
    exit();
}




include("includes/header.php"); ?>
<?php include("includes/sidebar.php"); ?>

<style>
    .d-flex {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 80vh;
        width: 100%;
         margin-left:70px;
       
    }
  .container-fluid
  {
      margin-top:80px;
  }
    .btn-status-active {
        background-color: #28a745;
        color: white;
        border: none;
    }

    .btn-status-inactive {
        background-color: #dc3545;
        color: white;
        border: none;
    }

    .btn-status {
        padding: 5px 10px;
        border-radius: 5px;
        text-decoration: none;
        display: inline-block;
    }
    h2{
        maring-left:50px;
    }

    .table-container {
        margin-left:275px;
        margin-bottom: 10px;
        width: 90%;
        max-width: 1200px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    table th, table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    table th {
        background-color: #343a40;
        color: white;
    }

    table tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    table tr:hover {
        background-color: #f1f1f1;
    }

    /* Responsive table styling */
    @media (max-width: 576px) {
        .table-container {
            width: 100%;
            margin-left: 0;
        }
        table {
            font-size: 0.9em;
        }
        .d-flex 
        {
            width:100%;
            margin-left:0;
            
        }
    }
</style>

<div class="container-fluid" style="background-image: url('assets/bg.jpg');">
    <br>
    <a class="a_color" href="index.php">
        <button type="button" class="btn btn-primary btn-lg">Admin Dashboard</button>
    </a>
    <br><br>

    <?php if (isset($_GET['view_employee'])) { ?>
        <h2 class="mt-5 text-center ml-5">Employee Details</h2>

        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Emp_Id</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Email</th>
                            <th>Joining Date</th>
                            <th>Contact No</th>
                            <th>Department</th>
                            <th>Experience</th>
                            <th>Edit</th>
                            <th>Profile</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
// Make connection
$con = mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');
                        if ($con->connect_error) {
                            die("Connection error");
                        }

                        $sql = "SELECT * FROM `employee_details`";
                        $record = mysqli_query($con, $sql);

                        while ($post = mysqli_fetch_assoc($record)) {
                            $statusClass = ($post['status'] == 'Active') ? 'btn-status-inactive' : 'btn-status-active';
                            $statusText = ($post['status'] == 'Active') ? 'Active' : 'Inactive';
                        ?>
                            <tr>
                                <td><?php echo $post['id']; ?></td>
                                <td><?php echo $post['name']; ?></td>
                                <td><?php echo $post['gender']; ?></td>
                                <td><?php echo $post['email']; ?></td>
                                <td><?php echo $post['DOB']; ?></td>
                                <td><?php echo $post['contact_no']; ?></td>
                                <td><?php echo $post['department']; ?></td>
                                <td><?php echo $post['experience']; ?></td>
                                <td><a href="editemployee.php?edit=<?php echo $post['id']; ?>" class="btn btn-warning btn-sm">Edit</a></td>
                                <td><a href="profile.php?profile=<?php echo $post['id']; ?>" class="btn btn-info btn-sm">Profile</a></td>
                                <td>
                                    <a href="statusemployee.php?status=<?php echo $post['id']; ?>" class="btn btn-status <?php echo $statusClass; ?>">
                                        <?php echo $statusText; ?>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php } ?>

    <br><br>

    <?php if (isset($_GET['insert_employee'])) { ?>
        <div class="d-flex justify-content-center">
            <div class="col-md-8 col-sm-10">
                <h2 class="text-center">Enter Details of New Employee</h2>
                <form action="insertemployee.php" method="POST">
                    <!-- Form fields here -->
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" name="name" class="form-control" id="name" placeholder="Name" required>
                    </div>
                    <div class="form-group">
                        <label>Gender:</label>
                        <div class="form-check">
                            <input type="radio" name="gender" value="male" class="form-check-input" checked required>
                            <label class="form-check-label">Male</label>
                        </div>
                        <div class="form-check">
                            <input type="radio" name="gender" value="female" class="form-check-input" required>
                            <label class="form-check-label">Female</label>
                        </div>
                        <div class="form-check">
                            <input type="radio" name="gender" value="other" class="form-check-input" required>
                            <label class="form-check-label">Other</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" name="email" class="form-control" id="email" placeholder="name@example.com" required>
                    </div>
                    <div class="form-group">
                        <label for="dob">Joining Date:</label>
                        <input type="date" name="dateofbirth" class="form-control" id="dob" required>
                    </div>
                    <div class="form-group">
                        <label for="contact">Contact No:</label>
                        <input type="text" name="contact" class="form-control" id="contact" placeholder="Contact Number" required>
                    </div>
                    <div class="form-group">
                        <label for="department">Department/Position:</label>
                        <select name="department" class="form-control" id="department" required>
                            <option value="" disabled selected>Select Department</option>
                            <option value="HR">HR</option>
                            <option value="Manager">Manager</option>
                            <option value="Front End Developer">Front End Developer</option>
                            <option value="Senior PHP Developer">Senior PHP Developer</option>
                            <option value="PHP Developer">PHP Developer</option>
                            <option value="Android Developer">Android Developer</option>
                            <option value="Senior Android Developer">Senior Android Developer</option>
                            <option value="Graphic Designer">Graphic Designer</option>
                            <option value="Business Development">Business Development</option>
                            <option value="Digital Marketer">Digital Marketer</option>
                            <option value="Office Boy">Office Boy</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="experience">Experience Level:</label>
                        <select name="experience" class="form-control" id="experience" required>
                            <option value="" disabled selected>Select Experience Level</option>
                            <option value="Fresher">Fresher</option>
                            <option value="1-2 Years">1-2 Years</option>
                            <option value="3-5 Years">3-5 Years</option>
                            <option value="5+ Years">5+ Years</option>
                        </select>
                    </div>

                    <button type="submit" name="submit" value="submit" class="btn btn-success">Submit</button>
                </form>
            </div>
        </div>
    <?php } ?>
</div>
<br>

<?php include("includes/footer.php"); ?>
