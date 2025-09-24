//<?php
// Uncomment the session handling if needed
// session_start();

// Check if the user is logged in
// if (!isset($_SESSION['name'])) {
//     header("location: login.php");
//     exit();
// }
?>
<?php
include("includes/headfer.php");
include("includes/sidefbar.php");

// Check if the profile ID is set in the URL
if (isset($_GET['profile'])) {
    $employee_id = intval($_GET['profile']);

    // Database connection
// Make connection
$con = mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');
    if ($con->connect_error) {
        die("Connection error: " . $con->connect_error);
    }

    // Fetch employee details using prepared statement
    $stmt = $con->prepare("SELECT * FROM `employee_details` WHERE id = ?");
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $employee = $result->fetch_assoc();
    } else {
        echo "<div class='container'><h2 class='text-center'>Employee not found</h2></div>";
        exit();
    }
    $stmt->close();
} else {
    echo "<div class='container'><h2 class='text-center'>No employee ID provided</h2></div>";
    exit();
}

// Initialize error array
$errors = [];

// Handle image and document uploads
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Upload Profile Image
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $profile_image = $_FILES['profile_image'];
        $profile_image_name = $profile_image['name'];
        $profile_image_tmp = $profile_image['tmp_name'];

        // Validate file extension
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($profile_image_name, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed_extensions)) {
            // Move the file to the uploads directory
            $profile_image_new_name = uniqid() . '.' . $ext;
            $profile_image_destination = 'uploads/' . $profile_image_new_name;

            if (move_uploaded_file($profile_image_tmp, $profile_image_destination)) {
                // Update the database with the new image path
                $stmt = $con->prepare("UPDATE `employee_details` SET profile_image = ? WHERE id = ?");
                $stmt->bind_param("si", $profile_image_new_name, $employee_id);
                $stmt->execute();
                $stmt->close();
                echo json_encode(['status' => 'success', 'message' => 'Profile image uploaded successfully']);
                exit();
            } else {
                $errors[] = "Failed to move the uploaded profile image.";
            }
        } else {
            $errors[] = "Invalid profile image format. Only JPG, JPEG, PNG, and GIF are allowed.";
        }
    }

    // Upload Documents
    if (isset($_FILES['documents'])) {
        $documents_uploaded = [];

        foreach ($_FILES['documents']['error'] as $key => $error) {
            if ($error === UPLOAD_ERR_OK) {
                $doc_name = $_FILES['documents']['name'][$key];
                $doc_tmp = $_FILES['documents']['tmp_name'][$key];

                // Validate file extension
                $allowed_extensions = ['pdf', 'doc', 'docx', 'txt'];
                $ext = strtolower(pathinfo($doc_name, PATHINFO_EXTENSION));

                if (in_array($ext, $allowed_extensions)) {
                    // Move the file to the uploads directory
                    $document_new_name = uniqid() . '.' . $ext;
                    $document_destination = 'uploads/' . $document_new_name;

                    if (move_uploaded_file($doc_tmp, $document_destination)) {
                        $documents_uploaded[] = $document_new_name;
                    } else {
                        $errors[] = "Failed to move the uploaded document: $doc_name";
                    }
                } else {
                    $errors[] = "Invalid document format for file: $doc_name. Allowed formats: PDF, DOC, DOCX, TXT.";
                }
            } else {
                $errors[] = "Error during document upload: " . $_FILES['documents']['error'][$key];
            }
        }

        // Update the database if documents were uploaded
        if (!empty($documents_uploaded)) {
            $existing_documents = !empty($employee['document']) ? explode(',', $employee['document']) : [];
            $all_documents = array_merge($existing_documents, $documents_uploaded);
            $documents_string = implode(',', $all_documents);

            $stmt = $con->prepare("UPDATE `employee_details` SET document = ? WHERE id = ?");
            $stmt->bind_param("si", $documents_string, $employee_id);
            $stmt->execute();
            $stmt->close();
            echo json_encode(['status' => 'success', 'message' => 'Documents uploaded successfully']);
            exit();
        }
    }

    // Return errors if any
    if (!empty($errors)) {
        echo json_encode(['status' => 'error', 'errors' => $errors]);
        exit();
    }
}
?><style>
    body {
        background-color: #f4f6f9;
        font-family: 'Arial', sans-serif;
        margin: 0;
        padding: 0;
    }
    .profile-container {
        width: 90%;
        max-width: 1000px;
        margin: auto;
        margin-top: 50px;
        background: #ffffff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }
    h2 {
        font-size: 28px;
        color: #333;
        text-align: center;
        margin-bottom: 20px;
    }
    .profile-header {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }
    .profile-header img {
        border-radius: 50%;
        width: 120px;
        height: 120px;
        margin-right: 20px; /* Space between image and text */
    }
    .profile-info {
        flex: 1; /* Take remaining space */
    }
    .profile-info p {
        margin: 5px 0;
        font-size: 16px;
    }
    .btn {
        background-color: #28a745; /* Green */
        color: white; /* Text color */
        padding: 10px 20px; /* Padding */
        border: none; /* No border */
        border-radius: 5px; /* Rounded corners */
        cursor: pointer; /* Pointer on hover */
        font-size: 16px; /* Font size */
        transition: background-color 0.3s ease; /* Transition for hover effect */
        margin-top: 10px; /* Space above buttons */
    }
    .btn:hover {
        background-color: #218838; /* Darker green on hover */
    }
    .alert {
        margin-top: 20px;
        color: red;
    }
    .uploaded-docs {
        margin-top: 20px;
    }
    .doc-link {
        display: block;
        margin: 5px 0;
        color: #007bff;
        text-decoration: none;
    }
    .upload-section {
        margin-top: 20px;
    }
    @media (max-width: 768px) {
        .profile-header {
            flex-direction: column; /* Stack on small screens */
            align-items: center; /* Center items */
        }
        .profile-header img {
            margin-bottom: 10px; /* Space below image for smaller screens */
            margin-right: 0; /* Remove right margin */
        }
    }
</style>



<!-- HTML and JavaScript Part -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Profile</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body><div class="container profile-container">
    <h2 class="text-center">Employee Profile</h2>
    <section class="profile-header">
        <?php if (!empty($employee['profile_image'])): ?>
            <img src="uploads/<?php echo htmlspecialchars($employee['profile_image']); ?>" alt="Profile Image">
        <?php endif; ?>
        <article class="profile-info">
            <h3><?php echo htmlspecialchars($employee['name']); ?></h3>
            <p><strong>Employee ID:</strong> <?php echo $employee['id']; ?></p>
            <p><strong>Gender:</strong> <?php echo $employee['gender']; ?></p>
            <p><strong>Email:</strong> <?php echo $employee['email']; ?></p>
            <p><strong>Joining Date:</strong> <?php echo $employee['DOB']; ?></p>
            <p><strong>Contact No:</strong> <?php echo $employee['contact_no']; ?></p>
            <p><strong>Department:</strong> <?php echo $employee['department']; ?></p>
            <p><strong>Experience:</strong> <?php echo $employee['experience']; ?></p>
        </article>
    </section>
    
    <h4>Uploaded Documents:</h4>
    <div class="uploaded-docs">
        <?php if (!empty($employee['document'])): ?>
            <?php 
            $documents = explode(',', $employee['document']);
            foreach ($documents as $document): 
                $document_path = "uploads/" . htmlspecialchars($document);
                ?>
                <div>
                    <a href="<?php echo $document_path; ?>" target="_blank" class="doc-link">
                        <i class="fas fa-eye"></i> <?php echo htmlspecialchars($document); ?>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <span>No documents uploaded.</span>
        <?php endif; ?>
    </div>

    <!-- Profile Image Upload Form -->
    <h4 class="mt-4">Upload Profile Image:</h4>
    <form id="profile-image-form" action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <input type="file" name="profile_image" class="form-control" accept=".jpg, .jpeg, .png, .gif" required>
        </div>
        <button type="submit" class="btn btn-success">Upload Image</button>
    </form>

    <!-- Document Upload Form -->
    <h4 class="mt-4">Upload Documents:</h4>
    <form id="document-upload-form" action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <input type="file" name="documents[]" class="form-control" accept=".pdf, .doc, .docx, .txt" multiple required>
        </div>
        <button type="submit" class="btn btn-success">Upload Documents</button>
    </form>
    <div class="text-center mt-4">
        <a href="editemployee.php?edit=<?php echo $employee['id']; ?>" class="btn btn-warning">Edit Employee</a>
        <a href="employee.php?view_employee=view_employee" class="btn btn-primary">Back to Employee</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger mt-3">
            <?php foreach ($errors as $error): ?>
                <p><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>


<!-- AJAX Scripts -->
<script>
$(document).ready(function() {
    // Profile Image Upload
    $('#profile-image-form').submit(function(e) {
        e.preventDefault(); // Prevent default form submission
        var formData = new FormData(this);

        $.ajax({
            url: '', // Current PHP file
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                alert("Profile image uploaded successfully!");
                location.reload(); // Reload the page to show the new image
            },
            error: function() {
                alert("Failed to upload the profile image.");
            }
        });
    });

    // Document Upload
    $('#document-upload-form').submit(function(e) {
        e.preventDefault(); // Prevent default form submission
        var formData = new FormData(this);

        $.ajax({
            url: '', // Current PHP file
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                alert("Documents uploaded successfully!");
                location.reload(); // Reload the page to show the new documents
            },
            error: function() {
                alert("Failed to upload documents.");
            }
        });
    });
});
</script>

</body>
</html>

