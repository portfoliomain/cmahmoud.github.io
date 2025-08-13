<?php
header('Content-Type: application/json');

// DB setup
$servername = "127.0.0.1:3306";
$username = "u397573888_nutrition";
$password = "Eldiary@01154365122";
$dbname = "u397573888_nutrition";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => '❌ DB connection failed']);
    exit;
}

// Read POST JSON
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Validate
if (!$data || !isset($data['client_id']) || !isset($data['plan_data']) || !is_array($data['plan_data'])) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => '❌ Invalid JSON or missing fields',
        'debug' => [
            'raw_input' => $json,
            'decoded_data' => $data
        ]
    ]);
    exit;
}

$client_id = intval($data['client_id']);
$training_type = $conn->real_escape_string($data['training_type'] ?? 'Custom Plan');
$plan_data = $data['plan_data'];

$conn->begin_transaction();

try {
    foreach ($plan_data as $section) {
        $day = $conn->real_escape_string($section['day'] ?? 'Day 1');
        $exercise_type = $conn->real_escape_string($section['exercise'] ?? 'General');
        $extra = $conn->real_escape_string($section['extra'] ?? '');

        foreach ($section['data'] as $exercise) {
            if (!isset($exercise['exercise']) || !isset($exercise['sets']) || !isset($exercise['reps'])) {
                continue;
            }

            $exercise_name = $conn->real_escape_string($exercise['exercise']);
            $image = $conn->real_escape_string($exercise['image'] ?? '');
            $video = $conn->real_escape_string($exercise['video'] ?? '');
            $sets = is_numeric($exercise['sets']) ? intval($exercise['sets']) : 0;
            $reps = is_numeric($exercise['reps']) ? intval($exercise['reps']) : 0;
            $rpe = isset($exercise['rpe']) && is_numeric($exercise['rpe']) ? floatval($exercise['rpe']) : null;
            $rest = $conn->real_escape_string($exercise['rest'] ?? '');
            $technique = $conn->real_escape_string($exercise['technique'] ?? '');

            $stmt = $conn->prepare("INSERT INTO training_plan 
                (client_id, training_type, day, exercise, extra, exercise_name, image, video, sets, reps, rpe, rest, technique, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

            if (!$stmt) {
                throw new Exception("❌ Prepare failed: " . $conn->error);
            }

            $stmt->bind_param("isssssssiidss",
                $client_id, $training_type, $day, $exercise_type, $extra,
                $exercise_name, $image, $video, $sets, $reps, $rpe, $rest, $technique
            );

            if (!$stmt->execute()) {
                throw new Exception("❌ Execute failed: " . $stmt->error);
            }

            $stmt->close();
        }
    }

    $conn->commit();
    echo json_encode(['status' => 'success', 'message' => '✅ Plan saved successfully']);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

$conn->close();
?>
