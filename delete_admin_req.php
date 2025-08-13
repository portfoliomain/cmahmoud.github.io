<?php
session_start();
include 'db.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Get request ID from URL
$request_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

if ($request_id > 0) {
    // Delete the request
    mysqli_query($conn, "DELETE FROM admin_requests WHERE id = $request_id");
}

// Redirect back to admin requests page with current filter
header("Location: admin_requests.php?filter=$filter");
exit();
?>