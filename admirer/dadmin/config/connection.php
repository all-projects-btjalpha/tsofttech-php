<?php

$conn = mysqli_connect('localhost', 'u288428719_admirer', 'fCh?1^UL&3', 'u288428719_admirer');

date_default_timezone_set('Asia/Kolkata');

if ($conn->connect_errno) {
    echo "Failed to connect to MySQL: " . $conn->connect_error;
    exit();
}

// Check if BASE_URL is already defined
if (!defined('BASE_URL')) {
    define('BASE_URL', 'https://admirer.in/');
}

?>
