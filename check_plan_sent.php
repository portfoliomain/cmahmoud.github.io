<?php
session_start();
require_once 'db.php';

$plan_id = intval($_POST['plan_id']);
$user_id = intval($_POST['user_id']);

// Check if plan already exists for this user
$check_existing = $conn->prepare("SELECT id FROM uplan WHERE plan_id = ? AND user_id = ?");
$check_existing->bind_param("ii", $plan_id, $user_id);
$check_existing->execute();
$check_existing->store_result();

header('Content-Type: application/json');
echo json_encode(['already_sent' => $check_existing->num_rows > 0]);
?>