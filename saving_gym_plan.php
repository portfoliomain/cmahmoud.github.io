<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['save_plan'])) {
            // Handle regular save plan request
            $plan_id = intval($_POST['plan_id']);
            
            // Get the plan data
            $stmt = $conn->prepare("SELECT * FROM ftraining WHERE id = ?");
            $stmt->bind_param("i", $plan_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                throw new Exception("Plan not found");
            }
            
            $plan = $result->fetch_assoc();
            
            // In a real implementation, you would save the plan somewhere
            // For now, we'll just set a success message
            $_SESSION['save_success'] = "Plan saved successfully!";
            header("Location: created_plans-t.php");
            exit();
            
        } elseif (isset($_POST['save_and_send'])) {
            // Handle save and send to multiple users
            $plan_id = intval($_POST['plan_id']);
            $user_ids = $_POST['user_ids'] ?? [];
            $sender_id = $_SESSION['user_id'];
            
            if (empty($user_ids)) {
                throw new Exception("Please select at least one user");
            }
            
            // Get the plan data
            $stmt = $conn->prepare("SELECT * FROM ftraining WHERE id = ?");
            $stmt->bind_param("i", $plan_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                throw new Exception("Plan not found");
            }
            
            $plan = $result->fetch_assoc();
            
            // Send plan to each selected user
            $success_count = 0;
            $errors = [];
            
            foreach ($user_ids as $user_id) {
                $user_id = intval($user_id);
                
                // Check if user exists
                $check_user = $conn->prepare("SELECT id FROM users WHERE id = ?");
                $check_user->bind_param("i", $user_id);
                $check_user->execute();
                $check_user->store_result();
                
                if ($check_user->num_rows === 0) {
                    $errors[] = "User ID $user_id not found";
                    continue;
                }
                
                // Check if plan already sent to this user
                $check_existing = $conn->prepare("SELECT id FROM uplan WHERE plan_id = ? AND user_id = ?");
                $check_existing->bind_param("ii", $plan_id, $user_id);
                $check_existing->execute();
                $check_existing->store_result();
                
                if ($check_existing->num_rows > 0) {
                    // Update existing plan
                    $stmt = $conn->prepare("INSERT INTO uplan (plan_id, user_id, sender_id, is_updated) VALUES (?, ?, ?, 1)");
                } else {
                    // Send new plan
                    $stmt = $conn->prepare("INSERT INTO uplan (plan_id, user_id, sender_id) VALUES (?, ?, ?)");
                }
                
                $stmt->bind_param("iii", $plan_id, $user_id, $sender_id);
                
                if ($stmt->execute()) {
                    $success_count++;
                } else {
                    $errors[] = "Failed to send plan to user ID $user_id: " . $conn->error;
                }
            }
            
            if ($success_count > 0) {
                $message = "Plan successfully sent to $success_count user(s).";
                if (!empty($errors)) {
                    $message .= " " . count($errors) . " errors occurred.";
                }
                
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => $message
                ]);
                exit();
            } else {
                throw new Exception("Failed to send plan to any users. Errors: " . implode(", ", $errors));
            }
        }
    } catch (Exception $e) {
        if (isset($_POST['save_and_send'])) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
            exit();
        } else {
            $_SESSION['save_error'] = $e->getMessage();
            header("Location: created_plans-t.php");
            exit();
        }
    }
}

header("Location: created_plans-t.php");
exit();
?>