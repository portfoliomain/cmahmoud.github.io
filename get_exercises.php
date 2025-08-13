<?php
header('Content-Type: application/json');

$jsonFile = 'exercises.json';
$searchTerm = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$jsonData = file_get_contents($jsonFile);
$data = json_decode($jsonData, true);

if ($data === null || !isset($data['exercises'])) {
    echo json_encode([]);
    exit();
}

$exercises = $data['exercises'];

// Filter by category if specified
if (!empty($category)) {
    $exercises = array_filter($exercises, function($ex) use ($category) {
        return $ex['category'] === $category;
    });
}

// Filter by search term if specified
if (!empty($searchTerm)) {
    $searchTerm = strtolower($searchTerm);
    $exercises = array_filter($exercises, function($ex) use ($searchTerm) {
        return strpos(strtolower($ex['name']), $searchTerm) !== false;
    });
}

echo json_encode(array_values($exercises));