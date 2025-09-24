<?php 


session_start(); // Start the session

// Check if the admin user is logged in
if (!isset($_SESSION['user_name2'])) {
    // If admin session is not set, redirect to the login page
    header("Location: login.php");
    exit();
}






include('includes/header.php'); ?>
<?php include('includes/sidebar.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facilities</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
    <link rel="stylesheet" href="assets/main.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .facility {
            margin-bottom: 20px;
        }

        .facility h2 {
            color: #555;
        }

        .facility p {
            color: #666;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Facilities Available</h1>

    <div class="facility">
        <h2>Lunch</h2>
        <p>We provide a variety of lunch options to cater to different tastes. Enjoy healthy and delicious meals prepared fresh daily. Whether you prefer vegetarian, non-vegetarian, or vegan options, we have something for everyone!</p>
    </div>

    <div class="facility">
        <h2>Laptops</h2>
        <p>Stay connected with our high-performance laptops available for all your work needs. Our laptops come equipped with the latest software and hardware to ensure a smooth and efficient working experience.</p>
    </div>

    <div class="facility">
        <h2>Mobiles</h2>
        <p>We offer a range of mobile devices to help you stay in touch and connected while on the go. Choose from various brands and models, all featuring the latest technology and functionalities.</p>
    </div>
</div>

</body>
</html>

<?php include('includes/footer.php'); ?>
