<?php
ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tsofttech</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="../assets/fav.png" type="image/png">


    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .header {
            background-color: #e83e8c;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            height: 70px;
            margin-bottom: 200px;
        }
        .logo img {
            height: 70px; /* Increased logo height */
            margin-left: 40px; /* Increased left margin */
        }
        .user-icon {
            position: relative;
            cursor: pointer;
            font-size: 50px;
            color: white;
            margin-left: 20px;
            margin-right: 40px; /* Added right margin */
        }
        .dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            z-index: 1;
        }
        .dropdown a {
            display: flex;
            align-items: center;
            padding: 12px 16px; /* Increased padding */
            color: #333;
            text-decoration: none;
            font-size: 16px; /* Increased font size */
        }
        .dropdown a:hover {
            background-color: #f1f1f1;
        }
        .dropdown a .fa {
            margin-right: 8px;
            font-size: 16px; /* Increased icon size */
        }

        /* Media Query for Mobile */
        @media (max-width: 768px) {
            .header {
                flex-direction: row;
                align-items: center;
                height: auto;
                padding: 8px;
                margin-bottom: 50px;
            }
            .logo img {
                height: 90px; /* Adjusted logo size for mobile */
            }
            .user-icon {
                font-size: 30px;
                margin-left: auto;
            }
        }

        @media (max-width: 480px) {
            .logo img {
                height: 50px; /* Smaller logo for very small screens */
            }
            .dropdown {
                right: 2;
                top: calc(100% + 8px);
                margin-top:20px;
            }
        }
    </style>
</head>
<body>

<div class="header">
    <div class="logo"><img src="../assets/logon.png" alt="t-softtech" title="t-softtech"></div>
    <div class="user-icon" onclick="toggleDropdown()">
        <i class="fa fa-user"></i>
        <div class="dropdown" id="dropdown">
            <a href="Dashboard.php"><i class="fa fa-table"></i>Dashboard</a>
            <a href="profile.php"><i class="fa fa-user-circle"></i> Profile</a>
            <a href="change_password.php"><i class="fa fa-key"></i> Change Password</a>
            <a href="logout.php"><i class="fa fa-sign-out"></i> Logout</a>
        </div>
    </div>
</div>

<script>
    function toggleDropdown() {
        var dropdown = document.getElementById("dropdown");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }

    // Close the dropdown if clicked outside
    window.onclick = function(event) {
        if (!event.target.matches('.user-icon, .user-icon *')) {
            var dropdown = document.getElementById("dropdown");
            if (dropdown.style.display === "block") {
                dropdown.style.display = "none";
            }
        }
    }
</script>

</body>
</html>
<?php
ob_end_flush();
