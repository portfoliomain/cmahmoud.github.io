<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if request is POST and has plan_id
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['plan_id'])) {
    $plan_id = intval($_POST['plan_id']);
    
    // Fetch the plan from ftraining table
    $stmt = $conn->prepare("SELECT id, plan_name, plan, sections_json FROM ftraining_fixed WHERE id = ?");
    $stmt->bind_param("i", $plan_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $plan = $result->fetch_assoc();
        
        // Insert into saved_training_plans table
        $insert_stmt = $conn->prepare("INSERT INTO saved_training_plans 
                                     (original_plan_id, plan_name, plan_content, sections_json, user_id) 
                                     VALUES (?, ?, ?, ?, ?)");
        $insert_stmt->bind_param("isssi", 
            $plan['id'],
            $plan['plan_name'],
            $plan['plan'],
            $plan['sections_json'],
            $_SESSION['user_id']
        );
        
        if ($insert_stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Plan saved successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save plan']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Plan not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>