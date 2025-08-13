<?php
if (!isset($_GET['q'])) {
    echo json_encode(['error' => 'Missing query']);
    exit;
}

$query = urlencode($_GET['q']);
$url = "https://www.bing.com/images/search?q=$query&form=HDRSC2";

$context = stream_context_create([
    'http' => [
        'header' => "User-Agent: Mozilla/5.0\r\n"
    ]
]);

$html = @file_get_contents($url, false, $context);

if (!$html) {
    echo json_encode(['error' => 'Failed to fetch content']);
    exit;
}

// Match image URLs
preg_match_all('/<img[^>]+src="([^"]+)"[^>]*>/i', $html, $matches);
$images = array_filter($matches[1], function($src) {
    return strpos($src, 'https') === 0;
});

echo json_encode(['results' => array_values(array_slice($images, 0, 10))]);
