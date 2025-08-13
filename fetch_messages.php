<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
$last_id = isset($_GET['last_id']) ? (int)$_GET['last_id'] : 0;

if ($user_id <= 0) {
    echo json_encode([]);
    exit;
}

try {
    $query = "SELECT id, message, DATE_FORMAT(timestamp, '%H:%i') as timestamp 
              FROM messages 
              WHERE user_id = ? AND id > ?
              ORDER BY timestamp ASC";
              
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $user_id, $last_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $messages = [];
    while ($row = $result->fetch_assoc()) {
        $messages[] = [
            'id' => $row['id'],
            'message' => $row['message'],
            'timestamp' => $row['timestamp']
        ];
    }
    
    echo json_encode($messages);
} catch (Exception $e) {
    echo json_encode([]);
}
?>