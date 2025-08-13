<?php
session_start();
require_once 'db.php';
require_once __DIR__ . '/navbar_client.php';

// Show all errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if we have a valid plan ID
$plan_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle plan deletion - Modified to only delete the specific plan, not versions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_plan'])) {
    $delete_plan_id = (int)$_POST['plan_id'];
    
    // Begin transaction
    $conn->begin_transaction();
    
    try {
        // Delete from uplan first (only the specific plan)
        $delete_uplan_stmt = $conn->prepare("DELETE FROM uplan WHERE id = ? AND user_id = ?");
        $delete_uplan_stmt->bind_param("ii", $delete_plan_id, $user_id);
        $delete_uplan_stmt->execute();
        
        // Don't delete from training tables to preserve other versions
        // Only delete responses for this specific uplan entry
        $delete_responses_stmt = $conn->prepare("DELETE FROM user_plan_responses WHERE uplan_id = ?");
        $delete_responses_stmt->bind_param("i", $delete_plan_id);
        $delete_responses_stmt->execute();
        
        $conn->commit();
        
        $_SESSION['success_message'] = "Plan deleted successfully!";
        header("Location: uplan-.php");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['error_message'] = "Error deleting plan: " . $e->getMessage();
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['submit_plan_response'])) {
        $uplan_id = (int)$_POST['uplan_id'];
        $week_number = (int)$_POST['week_number'];
        $response_data = [];

        foreach ($_POST['exercises'] as $exercise_id => $exercise_data) {
            $completed = isset($exercise_data['completed']) ? 1 : 0;
            $response_data[$exercise_id] = [
                'completed' => $completed,
                'set1_reps' => $completed ? (int)($exercise_data['set1_reps'] ?? 0) : 0,
                'set1_weight' => $completed ? (float)($exercise_data['set1_weight'] ?? 0) : 0,
                'set2_reps' => $completed ? (int)($exercise_data['set2_reps'] ?? 0) : 0,
                'set2_weight' => $completed ? (float)($exercise_data['set2_weight'] ?? 0) : 0,
                'set3_reps' => $completed ? (int)($exercise_data['set3_reps'] ?? 0) : 0,
                'set3_weight' => $completed ? (float)($exercise_data['set3_weight'] ?? 0) : 0,
                'set4_reps' => $completed ? (int)($exercise_data['set4_reps'] ?? 0) : 0,
                'set4_weight' => $completed ? (float)($exercise_data['set4_weight'] ?? 0) : 0,
                'rest1' => $completed ? (int)($exercise_data['rest1'] ?? 0) : 0,
                'rest2' => $completed ? (int)($exercise_data['rest2'] ?? 0) : 0,
                'rest3' => $completed ? (int)($exercise_data['rest3'] ?? 0) : 0,
                'notes' => $completed ? trim($exercise_data['notes'] ?? '') : ''
            ];
        }

        $json_response = json_encode($response_data);

        // Check for existing response
        $check_stmt = $conn->prepare("SELECT id FROM user_plan_responses WHERE uplan_id = ? AND user_id = ? AND week_number = ?");
        $check_stmt->bind_param("iii", $uplan_id, $user_id, $week_number);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        $existing_response = $result->fetch_assoc();

        if ($existing_response) {
            $update_stmt = $conn->prepare("UPDATE user_plan_responses SET response_data = ?, completed_at = NOW() WHERE id = ?");
            $update_stmt->bind_param("si", $json_response, $existing_response['id']);
            $update_stmt->execute();
        } else {
            $insert_stmt = $conn->prepare("INSERT INTO user_plan_responses (uplan_id, user_id, response_data, week_number, completed_at) VALUES (?, ?, ?, ?, NOW())");
            $insert_stmt->bind_param("iisi", $uplan_id, $user_id, $json_response, $week_number);
            $insert_stmt->execute();
        }

        // Get the current plan details from both tables
        $plan_stmt = $conn->prepare("
            SELECT p.*, 
                   COALESCE(f.plan_name, ff.plan_name) as plan_name 
            FROM uplan p 
            LEFT JOIN ftraining f ON p.plan_id = f.id 
            LEFT JOIN ftraining_fixed ff ON p.plan_id = ff.id 
            WHERE p.id = ?
        ");
        $plan_stmt->bind_param("i", $uplan_id);
        $plan_stmt->execute();
        $plan_result = $plan_stmt->get_result();
        $current_plan = $plan_result->fetch_assoc();

        // Automatically duplicate the plan as a new week
        $stmt = $conn->prepare("
            SELECT MAX(week_number) as max_week 
            FROM uplan 
            WHERE user_id = ? 
            AND plan_id IN (
                SELECT id FROM ftraining WHERE plan_name LIKE ?
                UNION
                SELECT id FROM ftraining_fixed WHERE plan_name LIKE ?
            )
        ");
        $plan_name_pattern = '%' . preg_replace('/\s*\(Week\s\d+\)\s*$/', '', $current_plan['plan_name']) . '%';
        $stmt->bind_param("iss", $user_id, $plan_name_pattern, $plan_name_pattern);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $new_week = ($row['max_week'] ?? 0) + 1;

        // Get the original plan data from both tables
        $original_ftraining_stmt = $conn->prepare("
            SELECT * FROM ftraining WHERE id = ?
            UNION
            SELECT * FROM ftraining_fixed WHERE id = ?
            LIMIT 1
        ");
        $original_ftraining_stmt->bind_param("ii", $current_plan['plan_id'], $current_plan['plan_id']);
        $original_ftraining_stmt->execute();
        $original_ftraining_result = $original_ftraining_stmt->get_result();
        $original_ftraining = $original_ftraining_result->fetch_assoc();

        if ($original_ftraining) {
            // Clean the plan name
            $base_plan_name = preg_replace('/\s*\(Week\s\d+\)\s*$/', '', $original_ftraining['plan_name']);
            $new_plan_name = $base_plan_name . " (Week $new_week)";

            // Insert into both tables to ensure consistency
            $conn->begin_transaction();
            try {
                $insert_ftraining_stmt = $conn->prepare("INSERT INTO ftraining (plan_name, plan, sections_json) VALUES (?, ?, ?)");
                $insert_ftraining_stmt->bind_param("sss", $new_plan_name, $original_ftraining['plan'], $original_ftraining['sections_json']);
                $insert_ftraining_stmt->execute();
                $new_ftraining_id = $conn->insert_id;

                $insert_fixed_stmt = $conn->prepare("INSERT INTO ftraining_fixed (plan_name, plan, sections_json) VALUES (?, ?, ?)");
                $insert_fixed_stmt->bind_param("sss", $new_plan_name, $original_ftraining['plan'], $original_ftraining['sections_json']);
                $insert_fixed_stmt->execute();
                $new_fixed_id = $conn->insert_id;

                // Create the new week in uplan using the new ftraining ID
                $insert_uplan_stmt = $conn->prepare("INSERT INTO uplan (plan_id, user_id, sender_id, week_number, is_active) VALUES (?, ?, ?, ?, 1)");
                $insert_uplan_stmt->bind_param("iiii", $new_ftraining_id, $user_id, $current_plan['sender_id'], $new_week);
                $insert_uplan_stmt->execute();
                $new_uplan_id = $conn->insert_id;

                // Also create a uplan entry for the fixed version (but mark as inactive)
                $insert_fixed_uplan_stmt = $conn->prepare("INSERT INTO uplan (plan_id, user_id, sender_id, week_number, is_active) VALUES (?, ?, ?, ?, 0)");
                $insert_fixed_uplan_stmt->bind_param("iiii", $new_fixed_id, $user_id, $current_plan['sender_id'], $new_week);
                $insert_fixed_uplan_stmt->execute();

                $conn->commit();
            } catch (Exception $e) {
                $conn->rollback();
                throw $e;
            }

            // Don't copy response data to the new week - new week should start fresh
        }

        $_SESSION['success_message'] = "Your training progress for week $week_number has been saved successfully and week $new_week has been created!";
        header("Location: " . $_SERVER['PHP_SELF'] . "?id=" . $new_ftraining_id);
        exit();
    }
    
    // Handle save edits (without creating new week or resetting timer)
    if (isset($_POST['save_plan_edits'])) {
        $uplan_id = (int)$_POST['uplan_id'];
        $week_number = (int)$_POST['week_number'];
        $response_data = [];

        foreach ($_POST['exercises'] as $exercise_id => $exercise_data) {
            $completed = isset($exercise_data['completed']) ? 1 : 0;
            $response_data[$exercise_id] = [
                'completed' => $completed,
                'set1_reps' => $completed ? (int)($exercise_data['set1_reps'] ?? 0) : 0,
                'set1_weight' => $completed ? (float)($exercise_data['set1_weight'] ?? 0) : 0,
                'set2_reps' => $completed ? (int)($exercise_data['set2_reps'] ?? 0) : 0,
                'set2_weight' => $completed ? (float)($exercise_data['set2_weight'] ?? 0) : 0,
                'set3_reps' => $completed ? (int)($exercise_data['set3_reps'] ?? 0) : 0,
                'set3_weight' => $completed ? (float)($exercise_data['set3_weight'] ?? 0) : 0,
                'set4_reps' => $completed ? (int)($exercise_data['set4_reps'] ?? 0) : 0,
                'set4_weight' => $completed ? (float)($exercise_data['set4_weight'] ?? 0) : 0,
                'rest1' => $completed ? (int)($exercise_data['rest1'] ?? 0) : 0,
                'rest2' => $completed ? (int)($exercise_data['rest2'] ?? 0) : 0,
                'rest3' => $completed ? (int)($exercise_data['rest3'] ?? 0) : 0,
                'notes' => $completed ? trim($exercise_data['notes'] ?? '') : ''
            ];
        }

        $json_response = json_encode($response_data);

        // Check for existing response
        $check_stmt = $conn->prepare("SELECT id, completed_at FROM user_plan_responses WHERE uplan_id = ? AND user_id = ? AND week_number = ?");
        $check_stmt->bind_param("iii", $uplan_id, $user_id, $week_number);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        $existing_response = $result->fetch_assoc();

        if ($existing_response) {
            $update_stmt = $conn->prepare("UPDATE user_plan_responses SET response_data = ? WHERE id = ?");
            $update_stmt->bind_param("si", $json_response, $existing_response['id']);
            $update_stmt->execute();
        } else {
            $insert_stmt = $conn->prepare("INSERT INTO user_plan_responses (uplan_id, user_id, response_data, week_number, completed_at) VALUES (?, ?, ?, ?, NOW())");
            $insert_stmt->bind_param("iisi", $uplan_id, $user_id, $json_response, $week_number);
            $insert_stmt->execute();
        }

        $_SESSION['success_message'] = "Your edits for week $week_number have been saved!";
        header("Location: " . $_SERVER['PHP_SELF'] . "?id=" . $plan_id);
        exit();
    }
}

// Fetch all plans from both tables
$stmt = $conn->prepare("
    SELECT uplan.*, 
           COALESCE(ftraining.plan_name, ftraining_fixed.plan_name) as plan_name,
           COALESCE(ftraining.sections_json, ftraining_fixed.sections_json) as sections_json,
           users.username as sender_name 
    FROM uplan 
    LEFT JOIN ftraining ON uplan.plan_id = ftraining.id 
    LEFT JOIN ftraining_fixed ON uplan.plan_id = ftraining_fixed.id
    JOIN users ON uplan.sender_id = users.id 
    WHERE uplan.user_id = ? AND uplan.is_active = 1
    ORDER BY uplan.week_number ASC, uplan.sent_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_plans = $result->fetch_all(MYSQLI_ASSOC);

// Get all responses for these plans
$responses = [];
if (!empty($user_plans)) {
    $uplan_ids = array_column($user_plans, 'id');
    $placeholders = implode(',', array_fill(0, count($uplan_ids), '?'));
    $types = str_repeat('i', count($uplan_ids));

    $query = "SELECT * FROM user_plan_responses WHERE uplan_id IN ($placeholders) AND user_id = ?";
    $response_stmt = $conn->prepare($query);
    $params = array_merge($uplan_ids, [$user_id]);

    $response_stmt->bind_param($types . 'i', ...$params);
    $response_stmt->execute();
    $response_result = $response_stmt->get_result();

    while ($row = $response_result->fetch_assoc()) {
        $responses[$row['uplan_id'] . '_' . $row['week_number']] = $row;
    }
}

// Clear messages after displaying them
$success_message = $_SESSION['success_message'] ?? null;
$error_message = $_SESSION['error_message'] ?? null;
unset($_SESSION['success_message']);
unset($_SESSION['error_message']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Training Plans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --exercise-card-padding: 1.25rem;
            --exercise-title-size: 1.1rem;
            --set-box-min-width: 80px;
            --arabic-label-size: 0.7rem;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url('images/cmahmoud-.jpg');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
        }
        
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: -1;
        }
        
        .plan-card {
            border: none;
            border-radius: 10px;
            margin-bottom: 1.875rem;
            overflow: hidden;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            background-color: #fff;
            margin-left: 1.25rem;
            margin-right: 1.25rem;
        }
        
        .plan-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.25rem;
            cursor: pointer;
            position: relative;
        }
        
        .plan-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: clamp(1.1rem, 3vw, 1.3rem);
        }
        
        .plan-meta {
            font-size: clamp(0.8rem, 2vw, 0.9rem);
            opacity: 0.9;
        }
        
        .exercise-container {
            margin-bottom: 1.5rem;
        }
        
        .exercise-card {
            border-radius: 8px;
            padding: var(--exercise-card-padding);
            margin-bottom: 1.25rem;
            border: 1px solid #e9ecef;
            background-color: #f8f9fa;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .exercise-title {
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: var(--exercise-title-size);
        }
        
        .set-info {
            display: flex;
            flex-wrap: wrap;
            gap: 0.625rem;
            margin-bottom: 1rem;
        }
        
        .set-box {
            background-color: white;
            padding: 0.625rem;
            border-radius: 6px;
            flex: 1;
            min-width: var(--set-box-min-width);
            text-align: center;
            border: 1px solid #dee2e6;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .arabic-label {
            font-size: var(--arabic-label-size);
            color: #6c757d;
            display: block;
        }
        
        /* Toggle elements */
        .exercise-toggle, .exchange-icon-container {
            display: flex;
            justify-content: center;
            margin: 0.9375rem 0;
        }
        
        .toggle-arrow, .exchange-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .toggle-arrow {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .exchange-icon {
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
        }
        
        /* Responsive adjustments */
        @media (max-width: 1199.98px) {
            :root {
                --exercise-card-padding: 1rem;
                --exercise-title-size: 1rem;
                --set-box-min-width: 70px;
            }
        }
        
        @media (max-width: 767.98px) {
            :root {
                --exercise-card-padding: 0.875rem;
                --arabic-label-size: 0.65rem;
            }
            
            .plan-header {
                padding: 0.9375rem;
            }
        }
        
        @media (max-width: 575.98px) {
            :root {
                --exercise-title-size: 0.95rem;
                --set-box-min-width: 65px;
            }
            
            .plan-card {
                margin-left: 0.9375rem;
                margin-right: 0.9375rem;
            }
        }

        /* Two columns on all devices */
        .exercise-column {
            width: 50%;
            padding: 0 0.5rem;
            float: left;
        }
        
        @media (max-width: 575.98px) {
            .exercise-column {
                width: 50%;
                padding: 0 0.375rem;
            }
        }

        /* Clear floats */
        .row::after {
            content: "";
            display: table;
            clear: both;
        }
        
        /* Back to top button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 99;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        
        .back-to-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
        }
        
        /* Plans navigation button */
        .plans-navigation {
            position: fixed;
            bottom: 90px;
            right: 30px;
            z-index: 99;
        }
        
        .plans-toggle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        
        .plans-toggle:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
        }
        
        .plans-dropdown {
            position: absolute;
            bottom: 60px;
            right: 0;
            width: 250px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            padding: 15px;
            display: none;
        }
        
        .plans-dropdown.show {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        .plans-dropdown h5 {
            margin-bottom: 15px;
            color: #2c3e50;
            font-weight: 600;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        
        .plan-link {
            display: block;
            padding: 8px 10px;
            margin-bottom: 5px;
            border-radius: 5px;
            color: #495057;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        
        .plan-link:hover {
            background-color: #f8f9fa;
            color: #764ba2;
            transform: translateX(5px);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Response section styling */
        .response-section {
            background-color: #e7f5ff;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
            position: relative;
        }
        
        .exercise-details-section {
            display: none;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        
        .exercise-details-section.show {
            display: block;
        }
        
        .completed-checkbox {
            transform: scale(1.25);
        }
        
        .progress-table {
            width: 100%;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        
        .progress-table th {
            background-color: #e9ecef;
            text-align: center;
            padding: 10px;
            font-weight: 600;
        }
        
        .progress-table td {
            padding: 10px;
            text-align: center;
            vertical-align: middle;
        }
        
        .progress-table input {
            width: 100%;
            max-width: 80px;
            margin: 0 auto;
            text-align: center;
        }
        
        .notes-container {
            margin-top: 20px;
        }
        
        .section-title {
            position: relative;
            margin: 30px 0 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .section-title h4 {
            display: inline-block;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 8px 20px;
            border-radius: 30px;
            color: #2c3e50;
            font-weight: 600;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .week-badge {
            font-size: 1rem;
            padding: 5px 15px;
            margin-left: 10px;
            background-color: #28a745;
        }
        
        .completed-badge {
            font-size: 0.8rem;
            padding: 5px 10px;
        }
        
        .exercise-column{margin-top: 35px;}
        
        /* Floating submit button */
        .floating-submit-btn {
            position: fixed;
            bottom: 30px;
            left: 30px;
            z-index: 99;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        
        .floating-submit-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
        }
        
        @media (max-width: 990px) {
            #training_main_container{max-width: 100%;}
        }
        
        .plan-card{background-color: transparent;}
        
        @media (max-width: 400px) {
            .exercise-title.mb-0 {
                text-align: center;
                font-size: 13px;
            }
        }
        
        /* Timer alert styling */
        .timer-alert {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            width: 90%;
            max-width: 500px;
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            color: #212529;
            font-weight: 600;
        }
        
        /* Save edits button styling */
        .save-edits-btn {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            border: none;
            margin-right: 10px;
        }
        
        .save-edits-btn:hover {
            background: linear-gradient(135deg, #e0a800 0%, #d46a00 100%);
        }
        
        /* Disabled button styling */
        .btn-disabled {
            opacity: 0.65;
            cursor: not-allowed;
            pointer-events: none;
        }

        /* Mobile response table styling */
        @media (max-width: 991px) {
            .response-section {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 90%;
                max-width: 100%;
                max-height: 80vh;
                z-index: 1050;
                background: white;
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 0 20px rgba(0,0,0,0.3);
                overflow: auto;
            }
            
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            
            .progress-table {
                min-width: 100px;
            }
            
            .close-response {
                position: absolute;
                top: 10px;
                right: 15px;
                font-size: 24px;
                cursor: pointer;
                color: #999;
                z-index: 1051;
            }
            .close-response:hover {
                color: #333;
            }
        }
    </style>
</head>
<body>
    <?php display_navbar(); ?>
<div></div>
<br> <br>

    <!-- Floating submit button -->
    <button class="floating-submit-btn" id="floatingSubmitBtn" title="Go to Submit">
        <i class="fas fa-check"></i>
    </button>

    <?php if ($success_message): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show" id="successAlert">
                    <?= htmlspecialchars($success_message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if ($error_message): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show" id="errorAlert">
                    <?= htmlspecialchars($error_message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if (empty($user_plans)): ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-info">You don't have any training plans yet.</div>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($user_plans as $plan): 
            $week_response = $responses[$plan['id'] . '_' . $plan['week_number']] ?? null;
            $response_data = ($week_response && !empty($week_response['response_data'])) 
                ? json_decode($week_response['response_data'], true) 
                : [];
            
            $sections = (!empty($plan['sections_json'])) 
                ? json_decode($plan['sections_json'], true) 
                : [];
            
            // Calculate lock status and time remaining (1 minute = 60 seconds)
            $is_locked = false;
            $time_remaining = 0;
            $has_submitted = false;
            
            if ($week_response) {
                $submission_time = strtotime($week_response['completed_at']);
                $time_elapsed = time() - $submission_time;
                $is_locked = ($time_elapsed > 60); // 1 minute
                $time_remaining = max(0, 60 - $time_elapsed);
                $has_submitted = true;
                
                // Skip displaying only if it's locked AND it's not the latest week
                // This ensures we always show the latest week (even if locked) but hide older locked weeks
                $is_latest_week = ($plan['week_number'] == max(array_column($user_plans, 'week_number')));
                if ($is_locked && !$is_latest_week) continue;
            }
        ?>
            <div class="plan-card">
                <div class="plan-header collapsed" data-bs-toggle="collapse" data-bs-target="#plan-<?= $plan['id'] ?>-<?= $plan['week_number'] ?>" id="plan-<?= $plan['id'] ?>">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start w-100">
                        <div class="mb-2 mb-md-0 flex-grow-1">
                            <h3 class="plan-title mb-1"><?= !empty($plan['plan_name']) ? htmlspecialchars($plan['plan_name']) : '' ?>

                                <span class="badge week-badge">Week <?= $plan['week_number'] ?></span>
                            </h3>
                            <div class="plan-meta">
                                <span>From: <?= htmlspecialchars($plan['sender_name']) ?></span>
                                <span class="mx-2">•</span>
                                <span><?= date('M d, Y H:i', strtotime($plan['sent_at'])) ?></span>
                            </div>
                        </div>
                        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center">
                            <?php if ($week_response): ?>
                                <span class="badge bg-success completed-badge me-md-2 mb-2 mb-md-0 align-self-start align-self-md-center">
                                    <i class="fas fa-check-circle me-1"></i> <?= date('M d, Y', strtotime($week_response['completed_at'])) ?>
                                </span>
                            <?php endif; ?>
                            <div class="d-flex flex-row">
                                <button class="btn btn-sm btn-outline-danger delete-plan-btn" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deletePlanModal"
                                        data-plan-id="<?= $plan['id'] ?>">
                                    <i class="fas fa-trash-alt"></i> <span class="d-none d-md-inline">Delete</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <i class="fas fa-chevron-down toggle-icon"></i>
                </div>
                
                <div class="collapse" id="plan-<?= $plan['id'] ?>-<?= $plan['week_number'] ?>">
                    <div class="p-4">
                        <form method="post" action="">
                            <input type="hidden" name="uplan_id" value="<?= $plan['id'] ?>">
                            <input type="hidden" name="week_number" value="<?= $plan['week_number'] ?>">
                            <input type="hidden" name="id" value="<?= $_GET['id'] ?? '' ?>">
                            
                            <?php foreach ($sections as $section_index => $section): ?>
                                <div class="section-title">
                                    <h4><?= htmlspecialchars(ucfirst($section['day_type'])) ?>
                                        <?php if (!empty($section['custom_day'])): ?>
                                            <small class="text-muted">(<?= htmlspecialchars($section['custom_day']) ?>)</small>
                                        <?php endif; ?>
                                    </h4>
                                </div>
                                
                                <div class="row mx-0" id="training_inner_section">
                                    <?php foreach ($section['exercises'] as $exercise_index => $exercise): 
                                        $exercise_id = "{$section_index}_{$exercise_index}";
                                        $current_response = $response_data[$exercise_id] ?? [];
                                        $is_completed = !empty($current_response['completed']);
                                        
                                        // Check which sets have values
                                        $has_set1 = !empty($exercise['set1']['value']) || !empty($exercise['set1']['from']);
                                        $has_set2 = !empty($exercise['set2']['value']) || !empty($exercise['set2']['from']);
                                        $has_set3 = !empty($exercise['set3']['value']) || !empty($exercise['set3']['from']);
                                        $has_set4 = !empty($exercise['set4']['value']) || !empty($exercise['set4']['from']);
                                    ?>
                                        <div class="exercise-column">
                                            <div class="exercise-card">
                                                <div class="exercise-header d-flex justify-content-between align-items-center mb-3">
                                                    <h5 class="exercise-title mb-0"><?= htmlspecialchars($exercise['name']) ?></h5>
                                                </div>
                                                
                                                <?php if (!empty($exercise['image'])): ?>
                                                    <img src="<?= htmlspecialchars($exercise['image']) ?>" class="exercise-image img-fluid mb-3" alt="<?= htmlspecialchars($exercise['name']) ?>" onerror="this.style.display='none'">
                                                <?php endif; ?>
                                                
                                                <div class="exercise-toggle collapsed" data-bs-toggle="collapse" data-bs-target="#exercise-details-<?= $plan['id'] ?>-<?= $section_index ?>-<?= $exercise_index ?>">
                                                    <div class="toggle-arrow">
                                                        <i class="fas fa-chevron-down"></i>
                                                    </div>
                                                </div>
                                                
                                                <div class="exercise-details-section collapse" id="exercise-details-<?= $plan['id'] ?>-<?= $section_index ?>-<?= $exercise_index ?>">
                                                    <div class="set-info">
                                                        <div class="set-box <?= !$has_set1 ? 'empty' : '' ?>">
                                                            <strong>Set 1 <span class="arabic-label">(المجموعة الاولي)</span></strong>
                                                            <span>
                                                                <?= !empty($exercise['set1']['value']) ? htmlspecialchars($exercise['set1']['value']) : 
                                                                    htmlspecialchars($exercise['set1']['from'] . '-' . $exercise['set1']['to']) ?>
                                                            </span>
                                                        </div>
                                                        <div class="set-box <?= !$has_set2 ? 'empty' : '' ?>">
                                                            <strong>Set 2 <span class="arabic-label">(المجموعة الثانية)</span></strong>
                                                            <span>
                                                                <?= !empty($exercise['set2']['value']) ? htmlspecialchars($exercise['set2']['value']) : 
                                                                    htmlspecialchars($exercise['set2']['from'] . '-' . $exercise['set2']['to']) ?>
                                                            </span>
                                                        </div>
                                                        <div class="set-box <?= !$has_set3 ? 'empty' : '' ?>">
                                                            <strong>Set 3 <span class="arabic-label">(المجموعة الثالثة)</span></strong>
                                                            <span>
                                                                <?= !empty($exercise['set3']['value']) ? htmlspecialchars($exercise['set3']['value']) : 
                                                                    htmlspecialchars($exercise['set3']['from'] . '-' . $exercise['set3']['to']) ?>
                                                            </span>
                                                        </div>
                                                        <div class="set-box <?= !$has_set4 ? 'empty' : '' ?>">
                                                            <strong>Set 4 <span class="arabic-label">(المجموعة الرابعة)</span></strong>
                                                            <span>
                                                                <?= !empty($exercise['set4']['value']) ? htmlspecialchars($exercise['set4']['value']) : 
                                                                    htmlspecialchars($exercise['set4']['from'] . '-' . $exercise['set4']['to']) ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="exercise-details">
                                                        <div class="detail-item">
                                                            <span class="detail-label">Rest <span class="arabic-label">(الراحة بين كل مجموعة)</span></span>
                                                            <span><?= htmlspecialchars($exercise['rest']) ?> sec</span>
                                                        </div>
                                                        
                                                        <?php if (!empty($exercise['technique'])): ?>
                                                            <div class="detail-item">
                                                                <span class="detail-label">Technique <span class="arabic-label">(التكنيك)</span></span>
                                                                <span><?= htmlspecialchars($exercise['technique']) ?></span>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                
                                                <div class="exchange-icon-container">
                                                    <div class="exchange-icon collapsed" data-bs-toggle="collapse" data-bs-target="#response-<?= $plan['id'] ?>-<?= $section_index ?>-<?= $exercise_index ?>">
                                                        <i class="fas fa-exchange-alt"></i>
                                                    </div>
                                                </div>
                                                
                                                <div class="response-section collapse" id="response-<?= $plan['id'] ?>-<?= $section_index ?>-<?= $exercise_index ?>">
                                                    <span class="close-response" onclick="closeResponseWidget(this)">
                                                        <i class="fas fa-times"></i>
                                                    </span>

                                                    <div class="form-check form-switch mb-3">
                                                        <input class="form-check-input completed-checkbox" type="checkbox" 
                                                               name="exercises[<?= $exercise_id ?>][completed]" 
                                                               id="completed_<?= $exercise_id ?>" 
                                                               value="1" <?= $is_completed ? 'checked' : '' ?>>
                                                        <label class="form-check-label" for="completed_<?= $exercise_id ?>">Completed</label>
                                                    </div>
                                                    
                                                    <div class="table-responsive">
                                                        <table class="progress-table table table-bordered">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>Set</th>
                                                                    <th>Reps <span class="arabic-label">(عدات)</span></th>
                                                                    <th>Weight (kg) <span class="arabic-label">(وزن)</span></th>
                                                                    <th>Rest (sec) <span class="arabic-label">(راحة)</span></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php if ($has_set1): ?>
                                                                <tr>
                                                                    <td>Set 1 <span class="arabic-label">(المجموعة الاولي)</span></td>
                                                                    <td>
                                                                        <input type="number" class="form-control form-control-sm" 
                                                                               name="exercises[<?= $exercise_id ?>][set1_reps]" 
                                                                               value="<?= $is_completed ? htmlspecialchars($current_response['set1_reps'] ?? '') : '' ?>"
                                                                               <?= !$is_completed ? 'disabled' : '' ?>>
                                                                    </td>
                                                                    <td>
                                                                        <input type="number" step="0.1" class="form-control form-control-sm" 
                                                                               name="exercises[<?= $exercise_id ?>][set1_weight]" 
                                                                               value="<?= $is_completed ? htmlspecialchars($current_response['set1_weight'] ?? '') : '' ?>"
                                                                               <?= !$is_completed ? 'disabled' : '' ?>>
                                                                    </td>
                                                                    <td>
                                                                        <input type="number" class="form-control form-control-sm" 
                                                                               name="exercises[<?= $exercise_id ?>][rest1]" 
                                                                               value="<?= $is_completed ? htmlspecialchars($current_response['rest1'] ?? '') : '' ?>"
                                                                               <?= !$is_completed ? 'disabled' : '' ?>>
                                                                    </td>
                                                                </tr>
                                                                <?php endif; ?>
                                                                <?php if ($has_set2): ?>
                                                                <tr>
                                                                    <td>Set 2 <span class="arabic-label">(المجموعة الثانية)</span></td>
                                                                    <td>
                                                                        <input type="number" class="form-control form-control-sm" 
                                                                               name="exercises[<?= $exercise_id ?>][set2_reps]" 
                                                                               value="<?= $is_completed ? htmlspecialchars($current_response['set2_reps'] ?? '') : '' ?>"
                                                                               <?= !$is_completed ? 'disabled' : '' ?>>
                                                                    </td>
                                                                    <td>
                                                                        <input type="number" step="0.1" class="form-control form-control-sm" 
                                                                               name="exercises[<?= $exercise_id ?>][set2_weight]" 
                                                                               value="<?= $is_completed ? htmlspecialchars($current_response['set2_weight'] ?? '') : '' ?>"
                                                                               <?= !$is_completed ? 'disabled' : '' ?>>
                                                                    </td>
                                                                    <td>
                                                                        <input type="number" class="form-control form-control-sm" 
                                                                               name="exercises[<?= $exercise_id ?>][rest2]" 
                                                                               value="<?= $is_completed ? htmlspecialchars($current_response['rest2'] ?? '') : '' ?>"
                                                                               <?= !$is_completed ? 'disabled' : '' ?>>
                                                                    </td>
                                                                </tr>
                                                                <?php endif; ?>
                                                                <?php if ($has_set3): ?>
                                                                <tr>
                                                                    <td>Set 3 <span class="arabic-label">(المجموعة الثالثة)</span></td>
                                                                    <td>
                                                                        <input type="number" class="form-control form-control-sm" 
                                                                               name="exercises[<?= $exercise_id ?>][set3_reps]" 
                                                                               value="<?= $is_completed ? htmlspecialchars($current_response['set3_reps'] ?? '') : '' ?>"
                                                                               <?= !$is_completed ? 'disabled' : '' ?>>
                                                                    </td>
                                                                    <td>
                                                                        <input type="number" step="0.1" class="form-control form-control-sm" 
                                                                               name="exercises[<?= $exercise_id ?>][set3_weight]" 
                                                                               value="<?= $is_completed ? htmlspecialchars($current_response['set3_weight'] ?? '') : '' ?>"
                                                                               <?= !$is_completed ? 'disabled' : '' ?>>
                                                                    </td>
                                                                    <td>
                                                                        <input type="number" class="form-control form-control-sm" 
                                                                               name="exercises[<?= $exercise_id ?>][rest3]" 
                                                                               value="<?= $is_completed ? htmlspecialchars($current_response['rest3'] ?? '') : '' ?>"
                                                                               <?= !$is_completed ? 'disabled' : '' ?>>
                                                                    </td>
                                                                </tr>
                                                                <?php endif; ?>
                                                                <?php if ($has_set4): ?>
                                                                <tr>
                                                                    <td>Set 4 <span class="arabic-label">(المجموعة الرابعة)</span></td>
                                                                    <td>
                                                                        <input type="number" class="form-control form-control-sm" 
                                                                               name="exercises[<?= $exercise_id ?>][set4_reps]" 
                                                                               value="<?= $is_completed ? htmlspecialchars($current_response['set4_reps'] ?? '') : '' ?>"
                                                                               <?= !$is_completed ? 'disabled' : '' ?>>
                                                                    </td>
                                                                    <td>
                                                                        <input type="number" step="0.1" class="form-control form-control-sm" 
                                                                               name="exercises[<?= $exercise_id ?>][set4_weight]" 
                                                                               value="<?= $is_completed ? htmlspecialchars($current_response['set4_weight'] ?? '') : '' ?>"
                                                                               <?= !$is_completed ? 'disabled' : '' ?>>
                                                                    </td>
                                                                    <td>-</td>
                                                                </tr>
                                                                <?php endif; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    
                                                    <div class="notes-container">
                                                        <label class="form-label">Notes</label>
                                                        <textarea class="form-control" 
                                                                  name="exercises[<?= $exercise_id ?>][notes]" 
                                                                  rows="2"
                                                                  <?= !$is_completed ? 'disabled' : '' ?>><?= $is_completed ? htmlspecialchars($current_response['notes'] ?? '') : '' ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                            
                            <div class="text-center mt-4">
                                <div class="d-flex flex-column flex-md-row justify-content-center align-items-center">
                                    <?php if ($has_submitted): ?>
                                        <button type="submit" name="save_plan_edits" class="btn btn-warning btn-lg px-5 me-md-3 mb-3 mb-md-0 save-edits-btn" id="saveEditsButton">
                                            <i class="fas fa-edit me-2"></i> Save Edits
                                        </button>

                                        <button type="submit" name="submit_plan_response" class="btn btn-primary btn-lg px-5 btn-disabled mb-3 mb-md-0" id="submitButton" disabled>
                                            <i class="fas fa-save me-2"></i> Save Week <?= $plan['week_number'] ?> Progress
                                            <span class="badge bg-warning ms-2" id="countdown-timer">Editable for <?= $time_remaining ?> seconds</span>
                                        </button>
                                    <?php else: ?>
                                        <button type="submit" name="submit_plan_response" class="btn btn-primary btn-lg px-5 mb-3" id="submitButton">
                                            <i class="fas fa-save me-2"></i> Save Week <?= $plan['week_number'] ?> Progress
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                                
                            <?php if ($has_submitted && $time_remaining > 0): ?>
                            <div class="timer-alert" id="timerAlert">
                                <i class="fas fa-clock me-2"></i> You have <?= floor($time_remaining / 60) ?> minutes and <?= $time_remaining % 60 ?> seconds left to edit this plan before it will be removed from this page!
                            </div>
                            
                            <script>
                            // Live countdown timer
                            let secondsLeft = <?= $time_remaining ?>;
                            const countdownElement = document.getElementById('countdown-timer');
                            const timerAlertElement = document.getElementById('timerAlert');
                            const planCardElement = document.querySelector('.plan-card');
                            
                            const countdownInterval = setInterval(() => {
                                secondsLeft--;
                                const minutes = Math.floor(secondsLeft / 60);
                                const seconds = secondsLeft % 60;
                                
                                if (countdownElement) {
                                    countdownElement.textContent = `Editable for ${secondsLeft} seconds`;
                                }
                                
                                if (timerAlertElement) {
                                    timerAlertElement.innerHTML = `<i class="fas fa-clock me-2"></i> You have ${minutes} minutes and ${seconds} seconds left to edit this plan before it will be removed from this page!`;
                                }
                                
                                if (secondsLeft <= 0) {
                                    clearInterval(countdownInterval);
                                    if (timerAlertElement) {
                                        timerAlertElement.remove();
                                    }
                                    if (planCardElement) {
                                        planCardElement.remove();
                                    }
                                }
                            }, 1000);
                            </script>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deletePlanModal" tabindex="-1" aria-labelledby="deletePlanModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deletePlanModalLabel">Confirm Deletion</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this plan? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deletePlanForm" method="post" action="">
                        <input type="hidden" name="plan_id" id="deletePlanId">
                        <button type="submit" name="delete_plan" class="btn btn-danger">Delete Plan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop" title="Go to top">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    <!-- Plans Navigation Button -->
    <div class="plans-navigation">
        <button class="plans-toggle" id="plansToggle">
            <i class="fas fa-list"></i>
        </button>
        <div class="plans-dropdown" id="plansDropdown">
            <h5>Your Plans</h5>
            <?php foreach ($user_plans as $plan): 
                $week_response = $responses[$plan['id'] . '_' . $plan['week_number']] ?? null;
                if ($week_response) {
                    $submission_time = strtotime($week_response['completed_at']);
                    $time_elapsed = time() - $submission_time;
                    if ($time_elapsed > 60) continue; // Skip locked plans (1 minute)
                }
            ?>
                <a href="#plan-<?= $plan['id'] ?>" class="plan-link">
                    <?= htmlspecialchars($plan['plan_name']) ?> (Week <?= $plan['week_number'] ?>)
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    
    
    <style>
        .timer-alert{display:none}
    </style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Delete plan confirmation handler
        document.querySelectorAll('.delete-plan-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const planId = this.getAttribute('data-plan-id');
                document.getElementById('deletePlanId').value = planId;
                document.getElementById('deletePlanForm').action = window.location.href;
            });
        });

        // 2. Auto-close alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        // 3. Initialize all completion checkboxes
        document.querySelectorAll('.completed-checkbox').forEach(checkbox => {
            const card = checkbox.closest('.exercise-card');
            const inputs = card.querySelectorAll('input:not(.completed-checkbox), textarea');
            
            inputs.forEach(input => {
                input.disabled = !checkbox.checked;
            });
            
            checkbox.addEventListener('change', function() {
                inputs.forEach(input => {
                    input.disabled = !this.checked;
                });
                
                if (this.checked) {
                    const setBoxes = card.querySelectorAll('.set-box');
                    
                    setBoxes.forEach((box, index) => {
                        const setNum = index + 1;
                        const repsInput = card.querySelector(`input[name*="[set${setNum}_reps]"]`);
                        const originalValue = box.querySelector('span').textContent;
                        const numericValue = originalValue.includes('-') ? 
                            originalValue.split('-')[0] : 
                            originalValue;
                            
                        if (repsInput && !repsInput.value) {
                            repsInput.value = numericValue.trim();
                        }
                    });
                }
            });
        });

        // 4. Back to top button functionality
        const backToTopButton = document.getElementById('backToTop');
        
        if (backToTopButton) {
            window.addEventListener('scroll', function() {
                backToTopButton.style.display = (window.pageYOffset > 300) ? 'flex' : 'none';
            });
            
            backToTopButton.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
        
        // 5. Plans navigation toggle
        const plansToggle = document.getElementById('plansToggle');
        const plansDropdown = document.getElementById('plansDropdown');
        
        if (plansToggle && plansDropdown) {
            plansToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                plansDropdown.classList.toggle('show');
            });
            
            document.addEventListener('click', function(event) {
                if (!plansToggle.contains(event.target) && !plansDropdown.contains(event.target)) {
                    plansDropdown.classList.remove('show');
                }
            });
        }

        // 6. Initialize exercise toggle arrows
        document.querySelectorAll('.exercise-toggle').forEach(toggle => {
            toggle.addEventListener('click', function() {
                this.classList.toggle('collapsed');
                const target = this.getAttribute('data-bs-target');
                const detailsSection = document.querySelector(target);
                detailsSection.classList.toggle('show');
                
                new bootstrap.Collapse(detailsSection, {
                    toggle: true
                });
            });
        });

        // 7. Floating submit button functionality
        const floatingSubmitBtn = document.getElementById('floatingSubmitBtn');
        if (floatingSubmitBtn) {
            floatingSubmitBtn.addEventListener('click', function() {
                const visibleSubmitButtons = Array.from(document.querySelectorAll('button[name="submit_plan_response"]'))
                    .filter(btn => {
                        const planSection = btn.closest('.collapse.show');
                        return planSection && planSection.style.display !== 'none';
                    });

                if (visibleSubmitButtons.length > 0) {
                    visibleSubmitButtons[0].scrollIntoView({ 
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            });
        }

        // 8. Plan headers - ensure only one can be open at a time
        document.querySelectorAll('.plan-header').forEach(header => {
            header.addEventListener('click', function() {
                // Only proceed if we're opening a collapsed header
                if (!this.classList.contains('collapsed')) return;

                // Close all other open plans first
                document.querySelectorAll('.plan-header').forEach(otherHeader => {
                    if (otherHeader !== this && !otherHeader.classList.contains('collapsed')) {
                        const targetId = otherHeader.getAttribute('data-bs-target');
                        if (targetId) {
                            const targetElement = document.querySelector(targetId);
                            if (targetElement) {
                                const bsCollapse = bootstrap.Collapse.getInstance(targetElement) || 
                                                new bootstrap.Collapse(targetElement, { toggle: false });
                                bsCollapse.hide();
                                otherHeader.classList.add('collapsed');
                                otherHeader.setAttribute('aria-expanded', 'false');
                            }
                        }
                    }
                });

                // Now open the clicked header
                this.classList.remove('collapsed');
                this.setAttribute('aria-expanded', 'true');
            });
        });

        // Initialize all plan headers to proper state
        document.querySelectorAll('.plan-header').forEach(header => {
            const targetId = header.getAttribute('data-bs-target');
            if (targetId) {
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    const isExpanded = targetElement.classList.contains('show');
                    header.classList.toggle('collapsed', !isExpanded);
                    header.setAttribute('aria-expanded', isExpanded.toString());
                }
            }
        });
    });

    // Function to close response widget
    function closeResponseWidget(element) {
        const responseSection = element.closest('.response-section');
        if (responseSection) {
            responseSection.classList.remove('show');
            const collapseInstance = bootstrap.Collapse.getInstance(responseSection);
            if (collapseInstance) {
                collapseInstance.hide();
            }
        }
    }
</script>
</body>
</html>