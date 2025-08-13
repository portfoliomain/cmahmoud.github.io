<?php
session_start();
require_once 'db.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Verify admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    if (!isset($_POST['plan_id'], $_POST['client_id'], $_POST['section_index'], $_POST['exercise_index'])) {
        $_SESSION['delete_error'] = "Missing parameters";
        header("Location: uplan_details.php?user_id=" . ($_POST['client_id'] ?? ''));
        exit();
    }

    $uplan_id = (int)$_POST['plan_id'];
    $client_id = (int)$_POST['client_id'];
    $section_index = (int)$_POST['section_index'];
    $exercise_index = (int)$_POST['exercise_index'];

    // Get the ftraining plan ID from the uplan record
    $stmt = $conn->prepare("SELECT plan_id FROM uplan WHERE id = ?");
    $stmt->bind_param("i", $uplan_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $uplan = $result->fetch_assoc();

    if (!$uplan) {
        $_SESSION['delete_error'] = "User plan not found";
        header("Location: uplan_details.php?user_id=$client_id");
        exit();
    }

    $plan_id = $uplan['plan_id'];

    // Get current plan data from ftraining
    $stmt = $conn->prepare("SELECT plan, sections_json FROM ftraining WHERE id = ?");
    $stmt->bind_param("i", $plan_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $plan = $result->fetch_assoc();

    if (!$plan) {
        $_SESSION['delete_error'] = "Training plan not found";
        header("Location: uplan_details.php?user_id=$client_id");
        exit();
    }

    // Check if we have sections_json or need to use the plan field
    $sections = [];
    if (!empty($plan['sections_json'])) {
        $sections = json_decode($plan['sections_json'], true);
    } else {
        // Fallback to the plan field if sections_json is empty
        $sections = json_decode($plan['plan'], true);
    }

    if (json_last_error() !== JSON_ERROR_NONE) {
        $_SESSION['delete_error'] = "Invalid plan data format";
        header("Location: uplan_details.php?user_id=$client_id");
        exit();
    }

    // Validate indexes
    if (!isset($sections[$section_index]['exercises'][$exercise_index])) {
        $_SESSION['delete_error'] = "Invalid exercise index";
        header("Location: uplan_details.php?user_id=$client_id");
        exit();
    }

    // Remove exercise
    array_splice($sections[$section_index]['exercises'], $exercise_index, 1);

    // Remove empty section
    if (empty($sections[$section_index]['exercises'])) {
        array_splice($sections, $section_index, 1);
    }

    // Update database
    $updated_json = json_encode($sections);
    $update_stmt = $conn->prepare("UPDATE ftraining SET sections_json = ? WHERE id = ?");
    $update_stmt->bind_param("si", $updated_json, $plan_id);
    
    if ($update_stmt->execute()) {
        $_SESSION['delete_success'] = true;
        $_SESSION['delete_success_message'] = "Exercise deleted successfully!";
        
        // Force refresh by adding random parameter
        header("Location: uplan_details.php?user_id=$client_id&rand=" . rand());
    } else {
        $_SESSION['delete_error'] = "Failed to update database";
        header("Location: uplan_details.php?user_id=$client_id");
    }
    exit();
}

header("Location: uplan_details.php");
exit();
?>