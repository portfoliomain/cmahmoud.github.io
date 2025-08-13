<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

if (!isset($_POST['plan_id']) || !isset($_POST['status']) || !isset($_POST['item_index'])) {
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
    exit;
}

$plan_id = (int)$_POST['plan_id'];
$status = in_array($_POST['status'], ['pending', 'done']) ? $_POST['status'] : 'pending';
$item_index = (int)$_POST['item_index'];
$user_id = (int)$_SESSION['user_id'];

// Get the existing plan data
$query = "SELECT plan_data FROM meal_plans WHERE id = ? AND receiver_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $plan_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    echo json_encode(['success' => false, 'message' => 'Plan not found or not authorized']);
    exit;
}

$plan = mysqli_fetch_assoc($result);
$plan_data = json_decode($plan['plan_data'], true);

if (!isset($plan_data[$item_index])) {
    echo json_encode(['success' => false, 'message' => 'Item not found in plan']);
    exit;
}

// Update status for the specific item
$plan_data[$item_index]['status'] = $status;

// Save back to database
$updated_plan_data = json_encode($plan_data);
$update_query = "UPDATE meal_plans SET plan_data = ? WHERE id = ? AND receiver_id = ?";
$stmt = mysqli_prepare($conn, $update_query);
mysqli_stmt_bind_param($stmt, "sii", $updated_plan_data, $plan_id, $user_id);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
}
?>