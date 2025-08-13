<?php
session_start();
require_once 'db.php';

// Check admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Get plan data
$plan_id = intval($_POST['plan_id']);
$stmt = $conn->prepare("SELECT * FROM ftraining WHERE id = ?");
$stmt->bind_param("i", $plan_id);
$stmt->execute();
$result = $stmt->get_result();
$plan = $result->fetch_assoc();
$sections = json_decode($plan['sections_json'], true);

// Get indices
$section_index = intval($_POST['section_index']);
$exercise_index = intval($_POST['exercise_index']);
$alt_index = isset($_POST['alt_index']) ? intval($_POST['alt_index']) : null;

// Handle video upload
$videoPath = '';
if (isset($_FILES['video_upload']) && $_FILES['video_upload']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = 'videos/';
    $fileName = time() . '_' . basename($_FILES['video_upload']['name']);
    $targetPath = $uploadDir . $fileName;
    
    if (move_uploaded_file($_FILES['video_upload']['tmp_name'], $targetPath)) {
        $videoPath = $targetPath;
    }
}

// Create new exercise data
$newExercise = [
    'name' => $_POST['name'],
    'image' => $_POST['image'],
    'set1' => [
        'value' => $_POST['set1_value'],
        'from' => $_POST['set1_from'],
        'to' => $_POST['set1_to']
    ],
    'set2' => [
        'value' => $_POST['set2_value'],
        'from' => $_POST['set2_from'],
        'to' => $_POST['set2_to']
    ],
    'set3' => [
        'value' => $_POST['set3_value'],
        'from' => $_POST['set3_from'],
        'to' => $_POST['set3_to']
    ],
    'set4' => [
        'value' => $_POST['set4_value'],
        'from' => $_POST['set4_from'],
        'to' => $_POST['set4_to']
    ],
    'rest' => $_POST['rest'],
    'technique' => $_POST['technique'],
    'videoLink' => $_POST['videoLink'] ?? '',
    'uploaded_video' => $videoPath
];

// Update the exercise
if ($alt_index !== null) {
    // Update alternative exercise
    $sections[$section_index]['exercises'][$exercise_index]['alternatives'][$alt_index] = $newExercise;
} else {
    // Update main exercise (keep existing alternatives)
    $newExercise['alternatives'] = $sections[$section_index]['exercises'][$exercise_index]['alternatives'] ?? [];
    $sections[$section_index]['exercises'][$exercise_index] = $newExercise;
}

// Save updated plan
$stmt = $conn->prepare("UPDATE ftraining SET sections_json = ? WHERE id = ?");
$json = json_encode($sections);
$stmt->bind_param("si", $json, $plan_id);
$stmt->execute();

// Redirect back to edit page with scroll target
$scrollTarget = '';
if ($alt_index !== null) {
    $scrollTarget = "alt_" . $section_index . "_" . $exercise_index . "_" . $alt_index;
} else {
    $scrollTarget = "ex_" . $section_index . "_" . $exercise_index;
}

header("Location: planedit.php?id=" . $plan_id . "#" . $scrollTarget);
exit();
?>