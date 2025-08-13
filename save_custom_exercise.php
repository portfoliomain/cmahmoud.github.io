<?php
header('Content-Type: application/json');

// Database configuration
$servername = "127.0.0.1:3306";
$username = "u397573888_nutrition";
$password = "Eldiary@01154365122";
$dbname = "u397573888_nutrition";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'Database connection failed']));
}

// File upload directory
$uploadDir = 'uploads/';
$imagePath = '';
$videoPath = '';

// Process image upload
if (!empty($_FILES['image']['name'])) {
    $imageName = time() . '_' . basename($_FILES['image']['name']);
    $targetFile = $uploadDir . $imageName;
    
    // Check if image file is an actual image
    $check = getimagesize($_FILES['image']['tmp_name']);
    if ($check === false) {
        echo json_encode(['status' => 'error', 'message' => 'File is not an image']);
        exit;
    }
    
    // Try to upload file
    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
        $imagePath = $targetFile;
    }
}

// Process video upload
if (!empty($_FILES['video']['name'])) {
    $videoName = time() . '_' . basename($_FILES['video']['name']);
    $targetFile = $uploadDir . $videoName;
    
    // Check file size (50MB max)
    if ($_FILES['video']['size'] > 50 * 1024 * 1024) {
        echo json_encode(['status' => 'error', 'message' => 'Video file is too large']);
        exit;
    }
    
    // Try to upload file
    if (move_uploaded_file($_FILES['video']['tmp_name'], $targetFile)) {
        $videoPath = $targetFile;
    }
}

// Get form data
$category = $_POST['category'];
$name = $_POST['name'];
$video_url = $_POST['video_url'] ?? '';
$sets = (int)$_POST['sets'];
$reps = (int)$_POST['reps'];
$rpe = (int)$_POST['rpe'];
$rest = (float)$_POST['rest'];
$technique = $_POST['technique'] ?? '';

// Validate required fields
if (empty($category) || empty($name) || empty($sets) || empty($reps) || empty($rpe) || empty($rest)) {
    echo json_encode(['status' => 'error', 'message' => 'All required fields must be filled']);
    exit;
}

// Insert into database
$stmt = $conn->prepare("INSERT INTO citems (category, name, video_url, video_path, image_path, sets, reps, rpe, rest, technique) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssiiids", $category, $name, $video_url, $videoPath, $imagePath, $sets, $reps, $rpe, $rest, $technique);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Exercise saved successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>