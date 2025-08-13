<?php
session_start();
require_once 'db.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_plan'])) {
    // Validate and sanitize inputs
    $plan_id = isset($_POST['plan_id']) ? (int)$_POST['plan_id'] : 0;
    $plan_name = isset($_POST['plan_name']) ? $conn->real_escape_string(trim($_POST['plan_name'])) : '';
    $plan_content = isset($_POST['plan_content']) ? $conn->real_escape_string(trim($_POST['plan_content'])) : '';
    $sections_json = isset($_POST['sections_json']) ? $conn->real_escape_string($_POST['sections_json']) : '';
    $selected_users = isset($_POST['selected_users']) ? $_POST['selected_users'] : [];
    
    // Basic validation
    if ($plan_id <= 0) {
        $_SESSION['error'] = "Invalid plan selected";
        header("Location: fixed_plans.php");
        exit();
    }
    
    if (empty($plan_name)) {
        $_SESSION['error'] = "Plan name is required";
        header("Location: fixed_plans.php");
        exit();
    }
    
    if (empty($selected_users)) {
        $_SESSION['error'] = "Please select at least one user";
        header("Location: fixed_plans.php");
        exit();
    }
    
    // Verify plan exists
    $check_plan = $conn->prepare("SELECT id FROM ftraining_fixed WHERE id = ?");
    $check_plan->bind_param("i", $plan_id);
    $check_plan->execute();
    $check_plan->store_result();
    
    if ($check_plan->num_rows === 0) {
        $_SESSION['error'] = "The selected plan does not exist";
        header("Location: fixed_plans.php");
        exit();
    }
    
    $successCount = 0;
    $sender_id = $_SESSION['user_id'];
    $errors = [];
    
    // Prepare statements
    $insert_uplan = $conn->prepare("INSERT INTO uplan (plan_id, user_id, sender_id) VALUES (?, ?, ?)");
    $insert_saved = $conn->prepare("INSERT INTO saved_training_plans (original_plan_id, plan_name, plan_content, sections_json, user_id) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($selected_users as $user_id) {
        $user_id = (int)$user_id;
        
        // Verify user exists
        $check_user = $conn->prepare("SELECT id FROM users WHERE id = ? AND role = 'client'");
        $check_user->bind_param("i", $user_id);
        $check_user->execute();
        $check_user->store_result();
        
        if ($check_user->num_rows === 0) {
            $errors[] = "User ID $user_id not found or not a client";
            continue;
        }
        
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Insert into uplan (tracking table)
            $insert_uplan->bind_param("iii", $plan_id, $user_id, $sender_id);
            if (!$insert_uplan->execute()) {
                throw new Exception("Failed to insert into uplan for user $user_id");
            }
            
            // Insert into saved_training_plans (user's copy)
            $insert_saved->bind_param("isssi", $plan_id, $plan_name, $plan_content, $sections_json, $user_id);
            if (!$insert_saved->execute()) {
                throw new Exception("Failed to insert into saved_training_plans for user $user_id");
            }
            
            $conn->commit();
            $successCount++;
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = $e->getMessage();
        }
    }
    
    if ($successCount > 0) {
        $_SESSION['message'] = "Plan successfully sent to $successCount user(s)";
        
        if (!empty($errors)) {
            $_SESSION['warning'] = "Some users didn't receive the plan: " . implode(", ", $errors);
        }
    } else {
        $_SESSION['error'] = "Failed to send plan to any users. Errors: " . implode(", ", $errors);
    }
    
    header("Location: fixed_plans.php");
    exit();
} else {
    // Invalid request
    $_SESSION['error'] = "Invalid request";
    header("Location: fixed_plans.php");
    exit();
}
?>