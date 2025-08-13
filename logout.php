<?php
session_start(); // Start the session
include 'db.php'; // Include Database Connection

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    // Update user state to offline in database
    $update_query = "UPDATE users SET state = 'offline' WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();
    
    // Delete all remember tokens for this user
    $delete_tokens = "DELETE FROM auth_tokens WHERE user_id = ?";
    $stmt = $conn->prepare($delete_tokens);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();
}

// Unset all of the session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Clear the remember me cookie if it exists
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
    unset($_COOKIE['remember_token']);
}

// Redirect to the login page
header("Location: login.php");
exit();
?>