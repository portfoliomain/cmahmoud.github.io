<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT status FROM admin_requests WHERE user_id = $user_id";
$result = mysqli_query($conn, $query);
$request = mysqli_fetch_assoc($result);

if ($request) {
    echo json_encode([
        'status' => $request['status'],
        'user_id' => $user_id
    ]);
} else {
    echo json_encode(['error' => 'No request found']);
}
?>