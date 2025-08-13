<?php
session_start();
require_once 'db.php';

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Unauthorized access']);
    exit();
}

// Handle BMI data saving
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_bmi'])) {
    try {
        // Validate and sanitize inputs
        $userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
        $weight = filter_input(INPUT_POST, 'weight', FILTER_VALIDATE_FLOAT);
        $muscles = filter_input(INPUT_POST, 'muscles', FILTER_VALIDATE_FLOAT);
        $fats = filter_input(INPUT_POST, 'fats', FILTER_VALIDATE_FLOAT);
        
        if (!$userId || $weight === false || $muscles === false || $fats === false) {
            throw new Exception('Invalid input data');
        }
        
        // Handle images
        $images = [];
        if (!empty($_POST['images'])) {
            $images = json_decode($_POST['images'], true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('Invalid images data');
            }
        }

        $bmiData = [
            'weight' => $weight,
            'muscles' => $muscles,
            'fats' => $fats,
            'images' => $images
        ];

        $jsonData = json_encode($bmiData);
        if (!$jsonData) {
            throw new Exception('Failed to encode BMI data');
        }

        $stmt = $conn->prepare("UPDATE users SET user_bmi = ? WHERE id = ?");
        if (!$stmt) {
            throw new Exception('Database prepare error: ' . $conn->error);
        }
        
        $stmt->bind_param("si", $jsonData, $userId);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            throw new Exception('Database execute error: ' . $stmt->error);
        }
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
    exit();
}

// If not a POST request
http_response_code(405);
echo json_encode(['success' => false, 'error' => 'Method not allowed']);
?>