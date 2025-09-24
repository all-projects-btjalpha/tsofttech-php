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
    <title>Official Holidays 2024</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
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
        .button-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn {
            background-color: #007bff; /* Change this color as needed */
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            margin: 0 10px;
            font-size: 16px;
        }
        .btn:hover {
            opacity: 0.8;
        }
        .holiday-list {
            margin-top: 20px;
        }
        .holiday {
            margin-bottom: 15px;
        }

        /* Media Queries for responsiveness */
        @media (max-width: 600px) {
            body {
                padding: 10px; /* Reduce padding on small screens */
            }
            .container {
                padding: 15px; /* Adjust container padding */
            }
            .btn {
                font-size: 14px; /* Smaller button text */
                padding: 8px 12px; /* Adjust button padding */
            }
            h1 {
                font-size: 1.5rem; /* Smaller heading */
            }
            .holiday p {
                font-size: 14px; /* Smaller text for holiday list */
            }
        }

        @media (max-width: 400px) {
            .btn {
                width: 100%; /* Full width buttons on very small screens */
                margin: 5px 0; /* Margin adjustments */
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Official Holidays 2024</h1>

    <div class="button-container">
        <button class="btn" onclick="showOfficialHolidays()">Official Holidays</button>
        <button class="btn" onclick="showFestivalHolidays()">Festival Holidays</button>
    </div>

    <div class="holiday-list" id="holiday-list">
        <!-- Official Holidays -->
        <div id="official-holidays" class="holiday">
            <h2>Official Holidays</h2>
            <p>1. New Year's Day - January 1, 2024 (Monday)</p>
            <p>2. Republic Day - January 26, 2024 (Friday)</p>
            <p>3. Independence Day - August 15, 2024 (Thursday)</p>
            <p>4. Gandhi Jayanti - October 2, 2024 (Wednesday)</p>
            <p>5. Christmas - December 25, 2024 (Wednesday)</p>
        </div>

        <!-- Festival Holidays -->
        <div id="festival-holidays" class="holiday" style="display: none;">
            <h2>Festival Holidays</h2>
            <p>1. Lohri - January 13, 2024 (Saturday)</p>
            <p>2. Makar Sankranti - January 14, 2024 (Sunday)</p>
            <p>3. Valentine's Day - February 14, 2024 (Wednesday)</p>
            <p>4. Holi - March 25, 2024 (Monday)</p>
            <p>5. Good Friday - March 29, 2024 (Friday)</p>
            <p>6. Ram Navami - April 10, 2024 (Wednesday)</p>
            <p>7. Eid al-Fitr - April 10, 2024 (Wednesday) - (Date subject to moon sighting)</p>
            <p>8. May Day - May 1, 2024 (Wednesday)</p>
            <p>9. Eid al-Adha (Bakrid) - June 16, 2024 (Sunday) - (Date subject to moon sighting)</p>
            <p>10. Raksha Bandhan - August 19, 2024 (Monday)</p>
            <p>11. Janmashtami - August 26, 2024 (Monday)</p>
            <p>12. Bhai Dooj - August 21, 2024 (Wednesday)</p>
            <p>13. Gurpurab (Guru Nanak Jayanti) - November 15, 2024 (Friday)</p>
            <p>14. Diwali (Deepavali) - October 31, 2024 (Thursday)</p>
        </div>
    </div>
</div>

<script>
    function showOfficialHolidays() {
        document.getElementById("official-holidays").style.display = "block";
        document.getElementById("festival-holidays").style.display = "none";
    }

    function showFestivalHolidays() {
        document.getElementById("official-holidays").style.display = "none";
        document.getElementById("festival-holidays").style.display = "block";
    }
</script>

</body>
</html>

<?php include('includes/footer.php'); ?>
