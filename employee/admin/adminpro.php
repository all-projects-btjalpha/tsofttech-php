<style>
    /* Ensure the viewport meta tag is included in the HTML head */
    /* <meta name="viewport" content="width=device-width, initial-scale=1.0"> */

    .container {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: auto;
        margin: 40px auto;
        max-width: 1200px; /* Increased width */
        padding: 40px; /* Increased padding */
        border-radius: 10px; /* Optional: Add rounded corners */
    }

    .card {
        width: 80%; /* Full width card */
        border: 1px solid #e0e0e0; /* Light border */
        border-radius: 10px; /* Rounded corners for the card */
        overflow: hidden; /* Ensure content doesn't overflow */
        margin-bottom: 20px; /* Space below card */
    }

    .card-title {
        font-size: 1.5rem; /* Increase font size for card title */
    }

    .card-text {
        font-size: 1.2rem; /* Increase font size for card text */
    }

    h1 {
        font-size: 2.5rem; /* Increase font size for heading */
    }

    /* Media Queries for Responsive Design */
    @media (max-width: 992px) {
        .container {
            max-width: 90%; /* Reduce max-width on medium screens */
            padding: 30px; /* Adjust padding */
        }

        h1 {
            font-size: 2rem; /* Decrease heading size */
        }

        .card-title {
            font-size: 1.3rem; /* Decrease card title size */
        }

        .card-text {
            font-size: 1rem; /* Decrease card text size */
        }

        .card {
            width: 90%; /* Make the card wider on medium screens */
            margin: 0 auto; /* Center the card */
        }
    }

    @media (max-width: 768px) {
        .container {
            padding: 20px; /* Further adjust padding */
        }

        h1 {
            font-size: 1.8rem; /* Decrease heading size */
        }

        .card-title {
            font-size: 1.2rem; /* Decrease card title size */
        }

        .card-text {
            font-size: 0.9rem; /* Decrease card text size */
        }

        .card {
            width: 100%; /* Full width card on smaller screens */
            margin: 0; /* Reset margins for smaller screens */
        }

        .text-center a {
            display: block; /* Stack buttons on small screens */
            width: 100%; /* Full width buttons */
            margin: 10px 0; /* Space between buttons */
        }
    }
</style>


<?php
session_start();

// Check if the user is logged in as admin
if (!isset($_SESSION['user_name2'])) {
    header("location: login.php");
    exit;
} else {
    include("includes/header.php");
     include("includes/sidebar.php");

    // Connect to the database
   
// Database connection
$con = new mysqli('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');
    if ($con->connect_error) {
        die("Connection error");
    }

    // Fetch admin details based on the logged-in admin's username
    $adminUsername = $_SESSION['user_name2'];
    $sql = "SELECT * FROM `admin` WHERE `username` = '$adminUsername'";
    $result = mysqli_query($con, $sql);
    $adminDetails = mysqli_fetch_assoc($result);
?>
<div class="container" style="height: 80vh;">
    <h1 class="text-center  text-black">Admin Details</h1>
    <br>
    <div class="card">
        <div class="card-header ">
           <h4><b>Profile Information </b></h4>
        </div>
        <div class="card-body">
            <h5 class="card-title">Name: <?php echo $adminDetails['name']; ?></h5>
            <p class="card-text">Username: <?php echo $adminDetails['username']; ?></p>
            <p class="card-text">Email: <?php echo $adminDetails['email']; ?></p>
        </div>
    </div>
    <br>
    <br>
    <br>
    <br>
    <div class="text-center">
        <a href="editadminprofile.php" class="btn btn-warning">Edit Profile</a>
        <a href="change_password.php" class="btn btn-danger">Change Password</a>
        <a href="index.php" class="btn btn-warning">Back to Dashboard</a>
    </div>
</div>

<?php
    include("includes/footer.php");
}
?>