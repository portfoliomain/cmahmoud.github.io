<?php
session_start();
require_once 'db.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_plan'])) {
    $plan_id = intval($_POST['plan_id']);
    
    $stmt = $conn->prepare("DELETE FROM saved_training_plans WHERE id = ?");
    $stmt->bind_param("i", $plan_id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Saved plan deleted successfully";
    } else {
        $_SESSION['error'] = "Failed to delete saved plan";
    }
    
    header("Location: savedplans.php");
    exit();
} else {
    // If not a POST request or missing required data, redirect back
    header("Location: savedplans.php");
    exit();
}
?>