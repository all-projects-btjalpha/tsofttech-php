<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

ini_set('display_errors', 1);
error_reporting(E_ALL);

$message = ""; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'config.php';

    // Sanitize inputs
    $heading = mysqli_real_escape_string($conn, $_POST['heading']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $url = mysqli_real_escape_string($conn, $_POST['url']);

    // Handle image upload
    $image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $upload_dir = '../uploads/';
        $image_name = preg_replace("/[^a-zA-Z0-9.]/", "_", basename($_FILES['image']['name']));
        $image_extension = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));

        if (in_array($image_extension, $allowed_extensions)) {
            if ($_FILES['image']['size'] <= 5 * 1024 * 1024) { // Max size 5MB
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

                $image_path = $upload_dir . uniqid() . "_" . $image_name; // Unique file name
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
                    $message = "<div class='alert alert-danger'>Failed to upload image.</div>";
                }
            } else {
                $message = "<div class='alert alert-warning'>Image exceeds 5MB size limit.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Invalid file type. Only JPG, PNG, and GIF are allowed.</div>";
        }
    }

    // Insert into database
    if (empty($message)) {
        $stmt = $conn->prepare("INSERT INTO blogs (heading, content, image, url) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $heading, $content, $image_path, $url);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success' id='message'>Blog added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Database error: " . htmlspecialchars($stmt->error) . "</div>";
        }

        $stmt->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Blog - Admin Panel</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .form-container {
            margin-top: 40px;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .error-message {
            color: red;
            font-size: 0.9rem;
        }
        .success-message {
            color: green;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center">Add New Blog</h1>
        <div class="form-container">
            <?= $message; ?>
            <form action="" method="POST" enctype="multipart/form-data" id="blog-form">
                <div class="form-group">
                    <label for="heading">Blog Heading:</label>
                    <input type="text" class="form-control" id="heading" name="heading" required>
                </div>
                <div class="form-group">
                    <label for="content">Blog Content:</label>
                    <textarea class="form-control" id="content" name="content"></textarea>
                    <span id="content-error" class="error-message"></span>
                </div>
                <div class="form-group">
                    <label for="image">Upload Image:</label>
                    <input type="file" class="form-control-file" id="image" name="image" accept="image/*">
                </div>
                <div class="form-group">
                    <label for="url">Blog URL:</label>
                <input type="url" class="form-control" id="url" name="url" placeholder="Enter a valid URL" required pattern="https?://.+">

                </div>
                <button type="submit" class="btn btn-primary btn-block">Add Blog</button>
            </form>
        </div>
    </div>

    <!-- Include CKEditor -->
    <script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>
    <script>
        let editor;
        ClassicEditor
            .create(document.querySelector('#content'))
            .then(ed => {
                editor = ed;
            })
            .catch(error => {
                console.error('CKEditor initialization error:', error);
            });

        document.getElementById('blog-form').addEventListener('submit', function (e) {
            const contentTextarea = document.querySelector('#content');
            const errorSpan = document.querySelector('#content-error');
            const editorData = editor.getData().trim(); 

            contentTextarea.value = editorData;

            if (!editorData) {
                e.preventDefault(); 
                errorSpan.textContent = "Content cannot be empty.";
                return false;
            } else {
                errorSpan.textContent = ""; 
            }
        });

        const messageDiv = document.getElementById('message');
        if (messageDiv) {
            setTimeout(() => {
                messageDiv.style.display = 'none';
            }, 2000);
        }
    </script>
</body>
</html>
