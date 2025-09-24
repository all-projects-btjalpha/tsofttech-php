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
    $con = new mysqli('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');
    if ($con->connect_error) {
        die("Connection error: " . $con->connect_error);
    }

    // Fetch admin details based on the logged-in admin's username
    $adminUsername = $_SESSION['user_name2'];
    $sql = "SELECT * FROM `admin` WHERE `username` = '$adminUsername'";
    $result = mysqli_query($con, $sql);
    $adminDetails = mysqli_fetch_assoc($result);

    // Update profile information if form is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $newName = $_POST['name'];
        $newEmail = $_POST['email'];
        $newUsername = $_POST['username']; // Get new username

        // Update query
        $updateSql = "UPDATE `admin` SET `name` = '$newName', `email` = '$newEmail', `username` = '$newUsername' WHERE `username` = '$adminUsername'";
        
        if (mysqli_query($con, $updateSql)) {
            // Update session variable
            $_SESSION['user_name2'] = $newUsername; // Update session with new username
            echo "<script>alert('Profile updated successfully!');</script>";
            // Optionally redirect back to profile page or another page
            // header("location: manage_profile.php");
        } else {
            echo "<script>alert('Error updating profile: " . mysqli_error($con) . "');</script>";
        }
    }
?>

<style>
    /* Basic CSS for the container */
    .container {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: auto;
        margin: 90px auto 40px auto; /* Increased top margin */
        max-width: 800px; /* Adjusted max-width for better mobile view */
        padding: 20px; /* Adjusted padding */
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Light shadow for depth */
    }

    h1 {
        font-size: 2rem; /* Font size for the main heading */
        margin-bottom: 20px; /* Space below the heading */
    }

    .btn-primary a{
        color: white; /* Change text color to white */
        background-color: #6c757d; /* Ensure background color for contrast */
        border: none; /* Remove border if needed */
    }

    .btn-secondary:hover {
        background-color: #5a6268; /* Darker shade on hover */
    }
     a
     {
         color:white;
     }
    .card {
        width: 100%; /* Full width for the card */
        border: 1px solid #e0e0e0; /* Light border */
        border-radius: 10px; /* Rounded corners for the card */
        overflow: hidden; /* Ensure content doesn't overflow */
        margin-bottom: 20px; /* Space below card */
    }

    .card-header {
        background-color: #f7f7f7; /* Light background for header */
        padding: 15px; /* Padding inside header */
    }

    .card-body {
        padding: 20px; /* Padding inside card body */
    }

    .form-group {
        margin-bottom: 15px; /* Space between form fields */
    }

    label {
        font-weight: bold; /* Bold labels */
    }

    .btn {
        width: 45%; /* Buttons take up 45% width */
        margin: 5px; /* Space between buttons */
    }

    /* Fixed footer styles */
    footer {
        position: fixed; /* Fix the position to the bottom */
        bottom: 0; /* Align to the bottom of the viewport */
        left: 0; /* Align to the left */
        right: 0; /* Align to the right */
        padding: 15px; /* Padding for the footer */
        text-align: center; /* Center align text */
        border-top: 1px solid #e0e0e0; /* Optional top border */
        box-shadow: 0 -1px 5px rgba(0, 0, 0, 0.1); /* Light shadow */
    }

    /* Media Queries for responsiveness */
    @media (max-width: 768px) {
        h1 {
            font-size: 1.5rem; /* Smaller heading size on mobile */
        }

        .container {
            padding: 10px; /* Less padding on mobile */
            margin-top:120px;
            margin-left:10px;
            margin-right:10px;
        }
    }
</style>


<div class="container">
    <h1 class="text-center text-black">Edit Admin Profile</h1>
    <br>
    <div class="card">
        <div class="card-header">
            <h4><b>Update Profile Information</b></h4>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($adminDetails['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($adminDetails['email']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($adminDetails['username']); ?>" required>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                    <a href="adminpro.php" class="btn btn-primary ">Back To Profile</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
    include("includes/footer.php");
}
?>
