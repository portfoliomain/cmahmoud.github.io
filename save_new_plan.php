<?php
header('Content-Type: application/json');

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// DB info
$host = '127.0.0.1';
$user = 'u397573888_nutrition';
$pass = 'Eldiary@01154365122';
$dbname = 'u397573888_nutrition';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'DB connection failed: ' . $conn->connect_error]);
    exit;
}

// Set charset to utf8
$conn->set_charset("utf8mb4");

$input = json_decode(file_get_contents("php://input"), true);

if (!isset($input['plan_name']) || !isset($input['day']) || !is_array($input['exercises'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request: Missing required fields']);
    exit;
}

$plan_name = $conn->real_escape_string(trim($input['plan_name']));
$day = $conn->real_escape_string(trim($input['day']));
$exercises = $input['exercises'];

if (empty($plan_name) || empty($day)) {
    echo json_encode(['status' => 'error', 'message' => 'Plan name and day cannot be empty']);
    exit;
}

$conn->begin_transaction();

try {
    foreach ($exercises as $ex) {
        // Skip if this is an alternative (they should be processed with their parent)
        if (isset($ex['is_alternative']) && $ex['is_alternative'] == 1) {
            continue;
        }

        // Validate and escape exercise data
        if (empty($ex['name'])) {
            throw new Exception("Exercise name cannot be empty");
        }
        
        $name = $conn->real_escape_string(trim($ex['name']));
        $img = isset($ex['image']) ? $conn->real_escape_string(trim($ex['image'])) : '';
        
        // Handle video field
        $video = '';
        if (!empty($ex['video'])) {
            if (filter_var($ex['video'], FILTER_VALIDATE_URL)) {
                $video = $conn->real_escape_string($ex['video']);
            } else if (is_string($ex['video'])) {
                $video = $conn->real_escape_string($ex['video']);
            }
        }
        
        $sets = isset($ex['sets']) ? intval($ex['sets']) : 0;
        $reps = isset($ex['reps']) ? intval($ex['reps']) : 0;
        $rpe = isset($ex['rpe']) ? floatval($ex['rpe']) : 0;
        $rest = isset($ex['rest']) ? $conn->real_escape_string(trim($ex['rest'])) : '';
        $technique = isset($ex['technique']) ? $conn->real_escape_string(trim($ex['technique'])) : '';
        $is_custom = isset($ex['is_custom']) ? intval($ex['is_custom']) : 0;
        $category = isset($ex['category']) ? $conn->real_escape_string(trim($ex['category'])) : null;

        // Insert main exercise
        $sql = "INSERT INTO new_training 
                (plan_name, day, exercise_name, image, video, sets, reps, rpe, rest, technique, is_custom, category_type, is_alternative, parent_exercise_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, NULL)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        $stmt->bind_param("sssssiiissis", 
            $plan_name, 
            $day, 
            $name, 
            $img, 
            $video,
            $sets, 
            $reps, 
            $rpe, 
            $rest, 
            $technique,
            $is_custom,
            $category
        );
        
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }
        
        $main_id = $stmt->insert_id;
        $stmt->close();

        // Handle alternatives if they exist
        if (!empty($ex['alternatives']) && is_array($ex['alternatives'])) {
            foreach ($ex['alternatives'] as $alt) {
                if (empty($alt['name'])) {
                    continue; // Skip if name is empty
                }
                
                $alt_name = $conn->real_escape_string(trim($alt['name']));
                $alt_img = isset($alt['image']) ? $conn->real_escape_string(trim($alt['image'])) : '';
                
                // Handle alternative video
                $alt_video = '';
                if (!empty($alt['video'])) {
                    if (filter_var($alt['video'], FILTER_VALIDATE_URL)) {
                        $alt_video = $conn->real_escape_string($alt['video']);
                    } else if (is_string($alt['video'])) {
                        $alt_video = $conn->real_escape_string($alt['video']);
                    }
                }
                
                $alt_sets = isset($alt['sets']) ? intval($alt['sets']) : 0;
                $alt_reps = isset($alt['reps']) ? intval($alt['reps']) : 0;
                $alt_rpe = isset($alt['rpe']) ? floatval($alt['rpe']) : 0;
                $alt_rest = isset($alt['rest']) ? $conn->real_escape_string(trim($alt['rest'])) : '';
                $alt_technique = isset($alt['technique']) ? $conn->real_escape_string(trim($alt['technique'])) : '';
                $alt_is_custom = isset($alt['is_custom']) ? intval($alt['is_custom']) : 0;

                $alt_sql = "INSERT INTO new_training 
                            (plan_name, day, exercise_name, image, video, sets, reps, rpe, rest, technique, is_alternative, parent_exercise_id, is_custom, category_type)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?)";
                $alt_stmt = $conn->prepare($alt_sql);
                if (!$alt_stmt) {
                    throw new Exception("Prepare failed for alternative: " . $conn->error);
                }
                
                $alt_stmt->bind_param("sssssiiissiis", 
                    $plan_name, 
                    $day, 
                    $alt_name, 
                    $alt_img, 
                    $alt_video,
                    $alt_sets, 
                    $alt_reps, 
                    $alt_rpe, 
                    $alt_rest, 
                    $alt_technique,
                    $main_id,
                    $alt_is_custom,
                    $category
                );
                
                if (!$alt_stmt->execute()) {
                    throw new Exception("Execute failed for alternative: " . $alt_stmt->error);
                }
                
                $alt_stmt->close();
            }
        }
    }

    $conn->commit();
    echo json_encode([
        'status' => 'success', 
        'message' => 'Plan saved successfully',
        'plan_name' => $plan_name,
        'day' => $day
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        'status' => 'error', 
        'message' => 'Failed to save plan: ' . $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);
}

$conn->close();
?>