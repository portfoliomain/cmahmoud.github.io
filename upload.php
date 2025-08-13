<?php
header('Content-Type: application/json');

// Create directory if it doesn't exist
$uploadDir = 'images/';

if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (isset($_FILES['file'])) {
    $file = $_FILES['file'];
    
    // Validate file size (10MB max for images)
    $maxSize = 10 * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        die(json_encode(['success' => false, 'message' => 'File too large']));
    }
    
    // Generate unique filename
    $fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = uniqid() . '_' . bin2hex(random_bytes(8)) . '.' . $fileExt;
    $filePath = $uploadDir . $fileName;

    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        echo json_encode(['success' => true, 'filePath' => $filePath]);
    } else {
        echo json_encode(['success' => false, 'message' => 'File upload failed']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No file uploaded']);
}
?>