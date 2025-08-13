<?php
session_start();
require_once 'db.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized access'
    ]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['plan_id'])) {
    $plan_id = (int)$_POST['plan_id'];
    
    // Begin transaction
    mysqli_begin_transaction($conn);
    
    try {
        // First delete any related records in other tables if needed
        // Example: mysqli_query($conn, "DELETE FROM plan_assignments WHERE plan_id = $plan_id");
        
        // Then delete the plan
        $delete_stmt = $conn->prepare("DELETE FROM ftraining_fixed WHERE id = ?");
        $delete_stmt->bind_param("i", $plan_id);
        
        if ($delete_stmt->execute()) {
            mysqli_commit($conn);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => 'Plan deleted successfully'
            ]);
            exit();
        } else {
            throw new Exception("Failed to delete plan");
        }
    } catch (Exception $e) {
        mysqli_rollback($conn);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Failed to delete plan: ' . $e->getMessage()
        ]);
        exit();
    }
}

header('Content-Type: application/json');
echo json_encode([
    'success' => false,
    'message' => 'Invalid request'
]);
exit();
?>