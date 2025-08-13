<?php
session_start();
require_once 'db.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_plan'])) {
    $saved_plan_id = intval($_POST['plan_id']);
    $user_id = intval($_POST['user_id']);
    $sender_id = $_SESSION['user_id'];

    try {
        // Get saved plan data
        $stmt = $conn->prepare("SELECT * FROM saved_training_plans WHERE id = ?");
        $stmt->bind_param("i", $saved_plan_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            throw new Exception("Saved plan not found");
        }
        
        $saved_plan = $result->fetch_assoc();
        
        // Check if user exists
        $check_user = $conn->prepare("SELECT id FROM users WHERE id = ?");
        $check_user->bind_param("i", $user_id);
        $check_user->execute();
        $check_user->store_result();
        
        if ($check_user->num_rows === 0) {
            throw new Exception("User not found");
        }
        
        // Create a new training plan from the saved plan
        $insert_plan = $conn->prepare("INSERT INTO ftraining (plan_name, plan, sections_json) VALUES (?, ?, ?)");
        $insert_plan->bind_param("sss", $saved_plan['plan_name'], $saved_plan['plan_content'], $saved_plan['sections_json']);
        
        if (!$insert_plan->execute()) {
            throw new Exception("Failed to create plan from saved template");
        }
        
        $new_plan_id = $conn->insert_id;
        
        // Link the new plan to user
        $link_plan = $conn->prepare("INSERT INTO uplan (plan_id, user_id, sender_id) VALUES (?, ?, ?)");
        $link_plan->bind_param("iii", $new_plan_id, $user_id, $sender_id);
        
        if ($link_plan->execute()) {
            $_SESSION['success'] = 'Plan sent successfully from saved template';
        } else {
            throw new Exception("Failed to send plan: " . $conn->error);
        }
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }
    
    header("Location: savedplans.php");
    exit();
}