<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if (!isset($_GET['food']) || empty($_GET['food'])) {
    echo json_encode(['error' => 'No food item specified']);
    exit;
}

$food = trim($_GET['food']);
$cacheFile = 'calorie_cache/' . md5($food) . '.json';

// Check cache first
if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < 86400) {
    echo file_get_contents($cacheFile);
    exit;
}

// Build Google search URL
$searchQuery = urlencode($food . ' calories per 100g');
$googleUrl = "https://www.google.com/search?q={$searchQuery}";

// Configure HTTP request
$options = [
    'http' => [
        'method' => 'GET',
        'header' => implode("\r\n", [
            'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
            'Accept: text/html,application/xhtml+xml',
            'Accept-Language: en-US,en;q=0.9',
            'Referer: https://www.google.com/'
        ]),
        'timeout' => 10
    ]
];

$context = stream_context_create($options);
$html = @file_get_contents($googleUrl, false, $context);

if (!$html) {
    echo json_encode(['error' => 'Could not fetch data from Google']);
    exit;
}

// Parse calories from Google's knowledge panel
$calories = null;
if (preg_match('/>(\d+)\s*calories per 100g/i', $html, $matches)) {
    $calories = (int)$matches[1];
} elseif (preg_match('/>(\d+)\s*Calories<\/div>/', $html, $matches)) {
    $calories = (int)$matches[1];
}

// Cache result
$result = $calories ? ['calories' => $calories] : ['error' => 'Calorie data not found'];
file_put_contents($cacheFile, json_encode($result));

echo json_encode($result);
?>