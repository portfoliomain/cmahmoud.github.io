<?php
header('Content-Type: application/json');

// Path to your exercises JSON file
$jsonFile = 'exercises.json';

// Get the requested parameters
$category = $_GET['category'] ?? '';
$searchTerm = $_GET['search'] ?? '';

// Read the JSON file
$jsonData = file_get_contents($jsonFile);
$data = json_decode($jsonData, true);

if ($data === null) {
    echo json_encode([]);
    exit();
}

// Filter exercises
$filteredExercises = array_filter($data['exercises'], function($exercise) use ($category, $searchTerm) {
    $categoryMatch = empty($category) || $exercise['category'] === $category;
    $searchMatch = empty($searchTerm) || stripos($exercise['name'], $searchTerm) !== false;
    return $categoryMatch && $searchMatch;
});

// Return the filtered exercises as JSON
echo json_encode(array_values($filteredExercises));
?>