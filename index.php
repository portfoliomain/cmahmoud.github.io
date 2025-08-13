<?php
// Ensure session starts before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include necessary database connection file
include 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Redirect to login if not logged in
    exit;
}

// Fetch user details based on the session's user_id
$user_id = $_SESSION['user_id'];
$query = "SELECT role FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Redirect to admin dashboard if the user role is 'admin'
if ($user['role'] === 'admin') {
    header('Location: plans-.php');
    exit;
}

// Check if the user exists in the database
if (!$user) {
    echo "User not found.";
    exit;
}

// Check if the 'id' parameter exists in the URL, if not, redirect with the user_id
if (!isset($_GET['id'])) {
    header('Location: uplan.php?id=' . $_SESSION['user_id']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Website Title</title>
    <link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#2196f3">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <style>
        .logo {
            /* max-height: 50px; */
        }
        .header {
            display: none; /* Hide the header */
        }
        .footer {
            position: absolute; /* Position footer at the bottom */
            bottom: 0;
            width: 100%; /* Full width */
            padding: 20px 0; /* Add some padding */
            background-color: #135495;
            color: white;
        }
    </style>
</head>
<body>
<div class="fluid-container">
    <?php
    // Display the client profile page if the user is a client
    if ($user['role'] === 'client') {
        include 'uplan.php'; // Only show profile content
    } else {
        // Handle unknown roles
        echo "Access denied. Invalid role.";
    }
    ?>
</div>


<style>

.navbar-nav{
float: none;
    text-align: center;
    display: table;
    margin: auto;
    float: none;
    text-align: center;
    display: table;
    margin: auto;}






</style>



</body>
</html>
