<?php
header('Content-Type: application/json');

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if file was uploaded
if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['status' => 'error', 'message' => 'No file uploaded or upload error']);
    exit;
}

$file = $_FILES['file'];
$type = $_POST['type'] ?? 'file';

// Validate file type
$allowedTypes = [
    'image' => ['image/jpeg', 'image/png', 'image/gif'], 
    'video' => ['video/mp4', 'video/webm', 'video/quicktime']
];
$maxSize = $type === 'video' ? 50 * 1024 * 1024 : 5 * 1024 * 1024; // 50MB for video, 5MB for images

if (!in_array($file['type'], $allowedTypes[$type])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid file type for ' . $type]);
    exit;
}

if ($file['size'] > $maxSize) {
    echo json_encode(['status' => 'error', 'message' => 'File too large. Max size: ' . ($maxSize / (1024 * 1024)) . 'MB']);
    exit;
}

// Create upload directory if it doesn't exist
$uploadDir = $type === 'video' ? 'videos/' : 'images/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Generate unique filename
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = uniqid() . '.' . $ext;
$targetPath = $uploadDir . $filename;

// Move uploaded file
if (move_uploaded_file($file['tmp_name'], $targetPath)) {
    echo json_encode([
        'status' => 'success',
        'message' => 'File uploaded successfully',
        'path' => $targetPath,
        'dbPath' => $targetPath // This is what will be stored in the database
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to move uploaded file']);
}
?>