<?php
session_start();
require_once 'db.php';

// Enable error reporting and logging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create debug log function
function debugLog($message, $data = null) {
    $logEntry = '[' . date('Y-m-d H:i:s') . '] ' . $message . "\n";
    if ($data) {
        $logEntry .= 'Data: ' . print_r($data, true) . "\n";
    }
    file_put_contents('deleteplan_debug.log', $logEntry, FILE_APPEND);
}

debugLog('Script started', $_SERVER);

// Check if request is AJAX
if (empty($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
    debugLog('Invalid request - not AJAX');
    http_response_code(400);
    die(json_encode(['success' => false, 'message' => 'Invalid request']));
}

// Set content type to JSON
header('Content-Type: application/json');

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    debugLog('Unauthorized access attempt', ['user_id' => $_SESSION['user_id'] ?? null, 'role' => $_SESSION['role'] ?? null]);
    http_response_code(403);
    die(json_encode(['success' => false, 'message' => 'Unauthorized']));
}

// Get POST data
$json = file_get_contents('php://input');
if (empty($json)) {
    debugLog('No data received');
    http_response_code(400);
    die(json_encode(['success' => false, 'message' => 'No data received']));
}

$data = json_decode($json, true);
if (!$data || !isset($data['plan_id'])) {
    debugLog('Invalid data received', ['json' => $json, 'decoded' => $data]);
    http_response_code(400);
    die(json_encode(['success' => false, 'message' => 'Invalid data']));
}

$plan_id = intval($data['plan_id']);
debugLog('Processing request', ['plan_id' => $plan_id, 'data' => $data]);

// Start transaction
$conn->begin_transaction();

try {
    // Check if plan exists and has valid date
    $check_stmt = $conn->prepare("SELECT id, created_at, UNIX_TIMESTAMP(created_at) as timestamp FROM ftraining WHERE id = ?");
    if (!$check_stmt) {
        throw new Exception("Database prepare failed: " . $conn->error);
    }
    
    $check_stmt->bind_param("i", $plan_id);
    if (!$check_stmt->execute()) {
        throw new Exception("Database execute failed: " . $check_stmt->error);
    }
    
    $check_result = $check_stmt->get_result();
    if ($check_result->num_rows === 0) {
        throw new Exception("Plan not found");
    }

    $plan_data = $check_result->fetch_assoc();
    debugLog('Plan found', $plan_data);
    
    if ($plan_data['timestamp'] <= 0) {
        throw new Exception("Invalid plan date");
    }

    // Delete from uplan table first
    $delete_uplan = $conn->prepare("DELETE FROM uplan WHERE plan_id = ?");
    if (!$delete_uplan) {
        throw new Exception("Database prepare failed: " . $conn->error);
    }
    
    $delete_uplan->bind_param("i", $plan_id);
    if (!$delete_uplan->execute()) {
        throw new Exception("Database execute failed: " . $delete_uplan->error);
    }
    debugLog('Deleted from uplan', ['affected_rows' => $conn->affected_rows]);

    // Delete from ftraining table
    $delete_ftraining = $conn->prepare("DELETE FROM ftraining WHERE id = ?");
    if (!$delete_ftraining) {
        throw new Exception("Database prepare failed: " . $conn->error);
    }
    
    $delete_ftraining->bind_param("i", $plan_id);
    if (!$delete_ftraining->execute()) {
        throw new Exception("Database execute failed: " . $delete_ftraining->error);
    }
    debugLog('Deleted from ftraining', ['affected_rows' => $conn->affected_rows]);

    // Commit transaction
    $conn->commit();
    debugLog('Transaction committed successfully');
    echo json_encode([
        'success' => true, 
        'message' => 'Plan deleted successfully',
        'debug' => [
            'plan_id' => $plan_id,
            'deleted_at' => date('Y-m-d H:i:s')
        ]
    ]);

} catch (Exception $e) {
    $conn->rollback();
    debugLog('Error occurred', [
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => $e->getMessage(),
        'debug' => [
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]
    ]);
}

// Close connection
$conn->close();
debugLog('Script completed');
?>