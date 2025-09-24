<?php
//session_start();

// Check if the user is logged in as admin
//if (!isset($_SESSION['name'])) {
 //   header("location: login.php");
 //   exit;
//} else {
    include("header.php");

    // Connect to the database
    $con = mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');
    if ($con->connect_error) {
        die("Connection error");
    }

    // Fetch admin details based on the logged-in admin's username
    $adminUsername = $_SESSION['name'];
    $sql = "SELECT * FROM `admin` WHERE `username` = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param('s', $adminUsername);
    $stmt->execute();
    $result = $stmt->get_result();
    $adminDetails = $result->fetch_assoc();

    // Check if the form has been submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];

        // Step 1: Verify the current password
        if (password_verify($currentPassword, $adminDetails['password'])) {
            // Check if new password and confirm password match
            if ($newPassword === $confirmPassword) {
                // Hash the new password before saving
                $hashedNewPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                // Update the password in the database
                $updateSql = "UPDATE `admin` SET `password` = ? WHERE `username` = ?";
                $updateStmt = $con->prepare($updateSql);
                $updateStmt->bind_param('ss', $hashedNewPassword, $adminUsername);

                if ($updateStmt->execute()) {
                    echo "<div class='alert alert-success text-center'>Password updated successfully!</div>";
                } else {
                    echo "<div class='alert alert-danger text-center'>Error updating password. Please try again.</div>";
                }
            } else {
                echo "<div class='alert alert-danger text-center'>New password and confirm password do not match.</div>";
            }
        } else {
            echo "<div class='alert alert-danger text-center'>Current password is incorrect.</div>";
        }
    }
?>

<!-- Inline CSS for page styling -->
<style>
    body, html {
        height: 100%;
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #f0f2f5;
    }
    .form-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    form {
        background-color: white;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 400px;
    }
    h1 {
        color: #333;
        font-size: 1.8em;
        text-align: center;
        margin-bottom: 20px;
    }
    .form-group label {
        font-weight: bold;
        font-size: 1.1em;
        margin-bottom: 8px;
    }
    .form-control {
        padding: 10px;
        font-size: 1em;
        border-radius: 5px;
        border: 1px solid #ccc;
        margin-bottom: 20px;
        width: 100%;
    }
    .btn-primary {
        background-color: #007bff;
        border: none;
        color: white;
        padding: 12px;
        font-size: 1.1em;
        border-radius: 5px;
        cursor: pointer;
        width: 100%;
    }
    .btn-primary:hover {
        background-color: #0056b3;
    }
    .btn-secondary {
        background-color: #6c757d;
        border: none;
        color: white;
        padding: 12px;
        font-size: 1.1em;
        border-radius: 5px;
        cursor: pointer;
        width: 100%;
        margin-top: 10px;
    }
    .btn-secondary:hover {
        background-color: #5a6268;
    }
    .alert {
        font-size: 1em;
        padding: 10px;
        margin-top: 10px;
        text-align: center;
    }
</style>

<div class="form-container">
    <form action="" method="post">
        <h1>Change Password</h1>
        <div class="form-group">
            <label for="current_password">Current Password:</label>
            <input type="password" class="form-control" id="current_password" name="current_password" required>
        </div>
        <div class="form-group">
            <label for="new_password">New Password:</label>
            <input type="password" class="form-control" id="new_password" name="new_password" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm New Password:</label>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Password</button>
        <a href="admindetails.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php
    include("footer.php");
//}
?>
