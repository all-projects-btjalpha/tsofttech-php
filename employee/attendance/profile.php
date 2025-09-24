<?php 
include 'header.php'; 
session_start(); // Start the session

// Display errors for debugging (disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database connection
$servername = "localhost"; 
$db_username = "u288428719_attendancew"; 
$db_password = "C4xwA9/]"; 
$dbname = "u288428719_attendancew"; 

$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the user is logged in
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

// Fetch user details from the users and manage_employee tables
$username = $_SESSION['user_name'];

$stmt = $conn->prepare("
    SELECT 
        u.username, 
        e.full_name, 
        e.email, 
        e.contact_no, 
        e.department, 
        e.gender, 
        e.profile_image 
    FROM users u 
    INNER JOIN manage_employee e ON u.username = e.username 
    WHERE u.username = ?
");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// Initialize variable
$employee_details = null;

// Check if user details were found
if ($result->num_rows > 0) {
    $employee_details = $result->fetch_assoc();
} else {
    echo "No employee details found.";
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Profile</title>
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

        .profile-container {
            background-color: #ffffff;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            margin: 80px auto; /* Center and add margin for header */
            flex: 1;
        }

        .profile-container h2 {
            color: #3e4a61;
            margin-bottom: 15px;
        }

        .profile-info {
            text-align: left;
            margin-top: 20px;
        }

        .profile-info div {
            margin-bottom: 12px;
        }

        .profile-info strong {
            display: inline-block;
            width: 120px;
            color: #49506b;
        }

        .profile-image {
            width: 150px;
            height: 150px;
            object-fit: cover;
            margin-top: 15px;
            border-radius: 50%;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            cursor: pointer;
        }

        .profile-container button {
            margin-top: 15px;
            padding: 10px 25px;
            background-color: #e83e8c;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-size: 1rem;
            display: block;
            width: 100%;
        }

        .profile-container button:hover {
            background-color: #0056b3;
        }

        .footer {
            background-color: #e83e8c;
            color: white;
            text-align: center;
            padding: 10px 0;
            position: fixed;
            left: 0;
            bottom: 0;
            width: 100%;
            z-index: 1000;
        }

        /* Modal styles */
        #imageModal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }

        #imageModal img {
            max-width: 90%;
            max-height: 90%;
            border-radius: 10px;
        }

        #imageModal span {
            position: absolute;
            top: 20px;
            right: 20px;
            color: white;
            font-size: 2rem;
            cursor: pointer;
        }

        /* Responsive styles */
        @media (max-width: 600px) {
            .profile-container {
                padding: 15px;
                width: 95%;
            }

            .profile-info strong {
                width: auto;
            }

            .profile-container button {
                padding: 10px;
            }

            .profile-image {
                max-width: 100px;
            }
        }
    </style>
</head>

<body>
<div class="profile-container">
    <h2>Employee Profile</h2>
    
    <?php if ($employee_details && !empty($employee_details['profile_image'])): ?>
        <img 
            src="<?php echo htmlspecialchars($employee_details['profile_image']); ?>" 
            alt="Profile Image" 
            class="profile-image" 
            onclick="openModal('<?php echo htmlspecialchars($employee_details['profile_image']); ?>')"
        >
    <?php endif; ?>

    <div class="profile-info">
        <div><strong>Username:</strong> <?php echo isset($employee_details) ? htmlspecialchars($employee_details['username']) : htmlspecialchars($username); ?></div>
        <div><strong>Full Name:</strong> <?php echo $employee_details ? htmlspecialchars($employee_details['full_name']) : ''; ?></div>
        <div><strong>Email:</strong> <?php echo $employee_details ? htmlspecialchars($employee_details['email']) : ''; ?></div>
        <div><strong>Contact No:</strong> <?php echo $employee_details ? htmlspecialchars($employee_details['contact_no']) : ''; ?></div>
        <div><strong>Designation:</strong> <?php echo $employee_details ? htmlspecialchars($employee_details['department']) : ''; ?></div>
        <div><strong>Gender:</strong> <?php echo $employee_details ? htmlspecialchars($employee_details['gender']) : ''; ?></div>
    </div>

    <button><a href="manage_profile.php" style="color: white; text-decoration: none;">Edit Profile</a></button>
    <button><a href="employeepanel.php" style="color: white; text-decoration: none;">Home Page</a></button>
</div>

<!-- Modal -->
<div id="imageModal">
    <span onclick="closeModal()">&times;</span>
    <img id="modalImage" src="" alt="Profile Image">
</div>

<script>
    function openModal(imageUrl) {
        document.getElementById('modalImage').src = imageUrl;
        document.getElementById('imageModal').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('imageModal').style.display = 'none';
    }
</script>

<?php include 'footer.php'; ?>
</body>
</html>
