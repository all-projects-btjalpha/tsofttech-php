<?php 
session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

// Database connection details
$servername = "localhost";
$db_username = "u288428719_attendancew";
$db_password = "C4xwA9/]";
$dbname = "u288428719_attendancew";

// Create a connection
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user details from the manage_employee table using the username from the session
$username = $_SESSION['user_name'];

// Prepare SQL statement to fetch employee details
$stmt = $conn->prepare("SELECT full_name, username, email, contact_no, department, gender, profile_image FROM manage_employee WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// Check if user details were found
if ($result->num_rows > 0) {
    $employee_details = $result->fetch_assoc();
} else {
    // If no details are found, prepare for a new record with empty values
    $employee_details = [
        'full_name' => '',
        'username' => $username,
        'email' => '',
        'contact_no' => '',
        'department' => '',
        'gender' => '',
        'profile_image' => ''
    ];

    // Insert a new record for the user
    $insert_stmt = $conn->prepare("INSERT INTO manage_employee (full_name, username, email, contact_no, department, gender, profile_image) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $default_image = ''; // Set default image if needed
    $insert_stmt->bind_param("sssssss", $employee_details['full_name'], $employee_details['username'], $employee_details['email'], $employee_details['contact_no'], $employee_details['department'], $employee_details['gender'], $default_image);
    $insert_stmt->execute();
}

// Handle form submission to insert or update employee details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $contact_no = $_POST['contact_no'];
    $department = $_POST['department'];
    $gender = $_POST['gender'];
    $profile_image = $_FILES['profile_image'];

    // Handle file upload
    if ($profile_image['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/"; // Directory to save uploaded images
        $target_file = $target_dir . basename($profile_image["name"]);
        
        // Move the uploaded file to the target directory
        if (move_uploaded_file($profile_image["tmp_name"], $target_file)) {
            $profile_image_path = $target_file;
        } else {
            echo "<script>alert('Error uploading image.');</script>";
            $profile_image_path = $employee_details['profile_image']; // Keep old image on error
        }
    } else {
        $profile_image_path = $employee_details['profile_image']; // Keep old image if no new upload
    }

    // Prepare an update statement
    $update_stmt = $conn->prepare("UPDATE manage_employee SET full_name = ?, email = ?, contact_no = ?, department = ?, gender = ?, profile_image = ? WHERE username = ?");
    $update_stmt->bind_param("sssssss", $full_name, $email, $contact_no, $department, $gender, $profile_image_path, $username);
    
    if ($update_stmt->execute()) {
        // Redirect to profile.php after successful update
        header("Location: profile.php?success=1");
        exit();
    } else {
        echo "<script>alert('Error updating profile: " . $update_stmt->error . "');</script>";
    }

    // Close the update statement
    $update_stmt->close();
}

// Close the connection
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Profile</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to bottom right, #a8caba, #5eaaa8);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            padding-top: 60px; /* Space for fixed header */
            color: #333;
        }

        .header {
            background-color: #e83e8c;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            height: 60px;
            width: 100%;
            position: fixed;
            top: 0;
            z-index: 1000;
        }

        .form-container {
            background-color: #ffffff;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            text-align: center;
            max-width: 400px;
            width: 90%; /* Adjust width for smaller screens */
            margin: 0 auto; /* Center the form */
        }

        h2 {
            margin-bottom: 25px;
            color: #333;
        }

        input, button {
            width: 95%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            background-color: #4cae4c;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #3e9e3e;
        }

        .image-preview {
            width: 95%;
            max-height: 150px;
            object-fit: cover;
            margin-bottom: 10px;
        }
        
        footer {
            margin-top: 104px;
            margin-bottom: 0px; 
        }

        @media (max-width: 600px) {
            .form-container {
                padding: 15px; /* Reduce padding on small screens */
            }

            h2 {
                font-size: 1.5rem; /* Adjust font size */
            }

            input, button {
                padding: 8px; /* Reduce padding */
                margin: 8px 0; /* Adjust margin */
            }

            .image-preview {
                max-height: 120px; /* Adjust image preview size */
            }

            footer {
                margin-top: 200px;
                margin-bottom: 0px; 
            }
        }
    </style>
</head>
<body>

<?php include('header.php'); ?> <!-- Include header -->
</br>
</br>
</br>
<div class="form-container">
    <h2>Manage Profile</h2>
    <form method="POST" action="" enctype="multipart/form-data">
        <input type="text" name="full_name" placeholder="Full Name" value="<?php echo htmlspecialchars($employee_details['full_name']); ?>" required>
        <input type="text" name="username" placeholder="Username" value="<?php echo htmlspecialchars($employee_details['username']); ?>" required readonly>
        <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($employee_details['email']); ?>" required>
        <input type="text" name="contact_no" placeholder="Contact No" value="<?php echo htmlspecialchars($employee_details['contact_no']); ?>" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
        <input type="text" name="department" placeholder="Department" value="<?php echo htmlspecialchars($employee_details['department']); ?>" required>
     <div style="display: flex; gap: 10px; align-items: center;">
    <label><input type="radio" name="gender" value="Male" <?php if ($employee_details['gender'] == 'Male') echo 'checked'; ?> required> Male</label>
    <label><input type="radio" name="gender" value="Female" <?php if ($employee_details['gender'] == 'Female') echo 'checked'; ?> required> Female</label>
</div>
</br>

        
        <label for="profile_image">Upload Profile Image:</label>
        <input type="file" name="profile_image" accept="image/*">
        
        <!-- Show existing profile image if available -->
        <?php if ($employee_details['profile_image']): ?>
           
        <?php endif; ?>

        <button type="submit">Update Profile</button>
    </form>
</div>

</body>
</html>

</br>
<?php include('footer.php'); ?> <!-- Include footer -->
