<?php
// Database configuration
$servername = "localhost"; // Server name
$username = "u288428719_blog_website"; // Database username
$password = "C4xwA9/]"; // Database password
$dbname = "u288428719_blog_website"; // Database name

// Create a connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
    
}
?>
