<?php
// Database configuration
$host = '127.0.0.1:3306'; // Typically 'localhost' unless you're using an external DB host
$db_user = 'u615669111_cmahmoud'; // Replace with your MySQL username
$db_password = 'Eldiary@01154365122'; // Replace with your MySQL password
$db_name = 'u615669111_cmahmoud'; // Replace with your MySQL database name

// Create a connection
$conn = mysqli_connect($host, $db_user, $db_password, $db_name);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
