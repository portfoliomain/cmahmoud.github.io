<?php
header('Content-Type: application/json');

$host = "127.0.0.1:3306"; 
$user = "u397573888_nutrition"; 
$pass = "Eldiary@01154365122"; 
$db = "u397573888_nutrition";

try {
    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    if (!isset($_POST['data'])) {
        throw new Exception("No data received");
    }

    $data = json_decode($_POST['data'], true);
    if (!$data) {
        throw new Exception("Invalid JSON data received");
    }

    if (!isset($data['plan_name']) || !isset($data['plan']) || !isset($data['sections'])) {
        throw new Exception("Missing required fields in data");
    }

    $plan_name = $conn->real_escape_string(trim($data['plan_name']));
    $plan = $conn->real_escape_string(trim($data['plan']));
    
    if (empty($plan_name) || empty($plan)) {
        throw new Exception("Plan name and plan cannot be empty");
    }

    if (!is_array($data['sections']) || empty($data['sections'])) {
        throw new Exception("No training sections provided");
    }

    $upload_dir = 'videos/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $uploaded_files = [];
    if (isset($_FILES['video_uploads'])) {
        $file_index = 0;
        foreach ($_FILES['video_uploads']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['video_uploads']['error'][$key] === UPLOAD_ERR_OK) {
                $video_name = basename($_FILES['video_uploads']['name'][$key]);
                $video_path = $upload_dir . uniqid() . '_' . $video_name;
                
                if (move_uploaded_file($tmp_name, $video_path)) {
                    $uploaded_files[$file_index] = $video_path;
                }
                $file_index++;
            }
        }
    }

    $cleanedSections = [];
    $file_counter = 0;
    
    foreach ($data['sections'] as $section) {
        if (!isset($section['day_type']) || empty($section['day_type'])) {
            throw new Exception("Missing day_type in section");
        }

        $cleanedSection = [
            'day_type' => $section['day_type'],
            'custom_day' => $section['custom_day'] ?? null,
            'exercises' => []
        ];

        if (!isset($section['exercises']) || !is_array($section['exercises'])) {
            $cleanedSection['exercises'] = [];
        } else {
            foreach ($section['exercises'] as $exercise) {
                if (!isset($exercise['name']) || empty($exercise['name'])) {
                    continue;
                }

                $uploaded_video = '';
                if (isset($uploaded_files[$file_counter])) {
                    $uploaded_video = $uploaded_files[$file_counter];
                    $file_counter++;
                } elseif (isset($exercise['uploaded_video']) && !empty($exercise['uploaded_video'])) {
                    $uploaded_video = $exercise['uploaded_video'];
                }

                $cleanedExercise = [
                    'name' => $exercise['name'],
                    'image' => $exercise['image'] ?? '',
                    'set1' => $exercise['set1'] ?? ['value' => '', 'from' => '', 'to' => ''],
                    'set2' => $exercise['set2'] ?? ['value' => '', 'from' => '', 'to' => ''],
                    'set3' => $exercise['set3'] ?? ['value' => '', 'from' => '', 'to' => ''],
                    'set4' => $exercise['set4'] ?? ['value' => '', 'from' => '', 'to' => ''],
                    'rest' => $exercise['rest'] ?? '',
                    'technique' => $exercise['technique'] ?? '',
                    'videoLink' => $exercise['videoLink'] ?? '',
                    'uploaded_video' => $uploaded_video,
                    'alternatives' => []
                ];

                if (isset($exercise['alternatives']) && is_array($exercise['alternatives'])) {
                    foreach ($exercise['alternatives'] as $alternative) {
                        if (!isset($alternative['name']) || empty($alternative['name'])) {
                            continue;
                        }

                        $alt_uploaded_video = '';
                        if (isset($uploaded_files[$file_counter])) {
                            $alt_uploaded_video = $uploaded_files[$file_counter];
                            $file_counter++;
                        } elseif (isset($alternative['uploaded_video']) && !empty($alternative['uploaded_video'])) {
                            $alt_uploaded_video = $alternative['uploaded_video'];
                        }

                        $cleanedAlternative = [
                            'name' => $alternative['name'],
                            'image' => $alternative['image'] ?? '',
                            'set1' => [
                                'value' => $alternative['set1']['value'] ?? '',
                                'from' => $alternative['set1']['from'] ?? '',
                                'to' => $alternative['set1']['to'] ?? ''
                            ],
                            'set2' => [
                                'value' => $alternative['set2']['value'] ?? '',
                                'from' => $alternative['set2']['from'] ?? '',
                                'to' => $alternative['set2']['to'] ?? ''
                            ],
                            'set3' => [
                                'value' => $alternative['set3']['value'] ?? '',
                                'from' => $alternative['set3']['from'] ?? '',
                                'to' => $alternative['set3']['to'] ?? ''
                            ],
                            'set4' => [
                                'value' => $alternative['set4']['value'] ?? '',
                                'from' => $alternative['set4']['from'] ?? '',
                                'to' => $alternative['set4']['to'] ?? ''
                            ],
                            'rest' => $alternative['rest'] ?? '',
                            'technique' => $alternative['technique'] ?? '',
                            'videoLink' => $alternative['videoLink'] ?? '',
                            'uploaded_video' => $alt_uploaded_video
                        ];
                        $cleanedExercise['alternatives'][] = $cleanedAlternative;
                    }
                }

                $cleanedSection['exercises'][] = $cleanedExercise;
            }
        }

        $cleanedSections[] = $cleanedSection;
    }

    $sections_json = json_encode($cleanedSections, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    
    if ($sections_json === false) {
        throw new Exception("Failed to encode sections data as JSON");
    }

    $query = "INSERT INTO ftraining (plan_name, plan, sections_json) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sss", $plan_name, $plan, $sections_json);
    
    if (!$stmt->execute()) {
        throw new Exception("Database error: " . $stmt->error);
    }

    $response = [
        'success' => true,
        'message' => 'Plan saved successfully!',
        'insert_id' => $stmt->insert_id,
        'redirect' => 'created_plans.php'
    ];

    echo json_encode($response);
    $stmt->close();

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>