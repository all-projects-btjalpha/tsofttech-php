
<?php include('include/header.php');?>

<?php
include 'config.php';

if (isset($_GET['id'])) {
    $blog_id = $_GET['id'];
    $result = $conn->query("SELECT * FROM blogs WHERE id = $blog_id");

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $heading = htmlspecialchars($row['heading']);
        $content = $row['content'];  // Remove htmlspecialchars for content to allow raw HTML
        $image = htmlspecialchars($row['image']);
    } else {
        echo '<p>Blog not found.</p>';
        exit;
    }
} else {
    echo '<p>No blog selected.</p>';
    exit;
}
?>


    <style>
  body {
    font-family: 'Arial', sans-serif;
    background-color: #f4f4f4;
}

.blog-container {
    background-color: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    margin-top: 100px;
    margin-bottom: 20px;
    margin-left: 23px;
    align-items: center;
    max-width: 100%;
}

.blog-image {
    max-height: 400px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 20px;
    width: 100%; /* Ensures the image is responsive */
}

h1 {
    font-size: 36px;
    color: #333;
    margin-bottom: 20px;
}

p {
    font-size: 18px;
    line-height: 1.6;
    color: #555;
}

.back-btn {
    margin-top: 20px;
    display: inline-block;
    font-size: 18px;
    color: #007bff;
    text-decoration: none;
}

.back-btn:hover {
    text-decoration: underline;
}

/* Media Queries for Mobile View */
@media (max-width: 768px) {
    .blog-container {
        margin-left: 10px;  /* Reduce the margin on small screens */
        padding: 20px;      /* Adjust padding for mobile screens */
    }

    h1 {
        font-size: 28px;  /* Slightly smaller heading for mobile */
    }

    p {
        font-size: 16px;  /* Smaller paragraph text for better readability */
    }

    .back-btn {
        font-size: 16px;  /* Smaller font size for the back button */
    }

    .blog-image {
        max-height: 250px;  /* Smaller image size for mobile */
    }
}

@media (max-width: 480px) {
    h1 {
        font-size: 24px;  /* Further reduce the font size for very small screens */
    }

    p {
        font-size: 14px;  /* Even smaller font size for readability */
    }

    .blog-container {
        margin-left: 5px;  /* More reduction for very small screens */
        padding: 15px;
    }

    .back-btn {
        font-size: 14px;
    }
}

    </style>

</br>
    <div class="container">
        <div class="blog-container">
            <h1><?php echo $heading; ?></h1>
            <img src="<?php echo $image; ?>" alt="Blog Image" class="img-fluid blog-image">
            <div><?php echo $content; ?></div>  <!-- Directly echoing content to render HTML -->
            <a href="https://tsofttech.co/new.php" class="back-btn">Back to Blog List</a>
        </div>
    </div>
<?php include('include/footer.php');?>

