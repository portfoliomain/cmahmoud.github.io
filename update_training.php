<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "nutrition";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

$id = intval($_POST['id']);
$status = $_POST['status'];

$update_query = "UPDATE training_plan SET status = '$status' WHERE id = '$id'";
if ($conn->query($update_query) === TRUE) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['error' => 'Failed to update']);
}

$conn->close();
?>
