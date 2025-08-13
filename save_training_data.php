<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

// Display errors for debugging purposes
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized access']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$data = $input['data'] ?? null;
$user_id = $input['user_id'] ?? null;

if (!$data || !$user_id) {
    echo json_encode(['success' => false, 'error' => 'Missing data or user ID']);
    exit();
}

// Assuming 'training_plan' table structure
try {
    foreach ($data as $dayEntry) {
        foreach ($dayEntry['data'] as $exercise) {
            $stmt = $db->prepare("INSERT INTO training_plan (user_id, day, exercise, image, sets, reps, rpe, rest, technique) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param(
                "isssiiiss",
                $user_id,
                $dayEntry['day'],
                $exercise['exercise'],
                $exercise['image'],
                $exercise['SETS'],
                $exercise['REPS'],
                $exercise['RPE'],
                $exercise['REST'],
                $exercise['TECHNIQUE']
            );
            $stmt->execute();
        }
    }

    echo json_encode(['success' => true]);
    exit();  // Add exit here to prevent unintended output

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
