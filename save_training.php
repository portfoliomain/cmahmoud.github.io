<?php
header('Content-Type: application/json');

// ======== CONFIGURATION ======== //
define('DEBUG_MODE', true);
$debug_log = [];

// Database configuration
$db_config = [
    'host' => '127.0.0.1:3306',
    'user' => 'u615669111_cmahmoud',
    'pass' => 'Eldiary@01154365122',
    'name' => 'u615669111_cmahmoud',
    'timeout' => 30 // seconds
];

// Archive.org S3 API Configuration
define('ARCHIVE_ORG_ACCESS_KEY', 'PCNwOrtmC2kD0Br0');
define('ARCHIVE_ORG_SECRET_KEY', 'PF1nY1UPMxoXX1uG');

// ======== UTILITY FUNCTIONS ======== //
function log_debug($message) {
    global $debug_log;
    $timestamp = date('Y-m-d H:i:s.v');
    $debug_log[] = "$timestamp - $message";
    if (DEBUG_MODE) error_log("[$timestamp] $message");
}

function get_db_connection() {
    global $db_config;
    static $conn = null;
    
    // Return existing connection if still valid
    if ($conn && $conn->ping()) {
        return $conn;
    }
    
    // Close broken connection
    if ($conn) {
        $conn->close();
    }
    
    // Establish new connection
    log_debug("Establishing new MySQL connection");
    $conn = new mysqli(
        $db_config['host'],
        $db_config['user'],
        $db_config['pass'],
        $db_config['name']
    );
    
    if ($conn->connect_error) {
        throw new Exception("MySQL Connection failed: " . $conn->connect_error);
    }
    
    // Set timeout settings
    $conn->query("SET SESSION wait_timeout = " . $db_config['timeout']);
    $conn->query("SET SESSION interactive_timeout = " . $db_config['timeout']);
    
    return $conn;
}

function execute_query($query, $params = [], $types = '') {
    $conn = get_db_connection();
    
    log_debug("Preparing query: " . substr($query, 0, 100));
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    if (!$stmt->execute()) {
        $error = $stmt->error;
        $stmt->close();
        throw new Exception("Execute failed: $error");
    }
    
    $result = $stmt->insert_id ?: true;
    $stmt->close();
    
    return $result;
}

function upload_to_archive($tmp_path, $filename) {
    log_debug("Starting Archive.org upload: $filename");
    
    $identifier = uniqid('fitvid_');
    $clean_name = preg_replace('/[^a-zA-Z0-9\.\-_]/', '_', $filename);
    $upload_url = "https://s3.us.archive.org/$identifier/$clean_name";
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $upload_url,
        CURLOPT_PUT => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_INFILE => fopen($tmp_path, 'r'),
        CURLOPT_INFILESIZE => filesize($tmp_path),
        CURLOPT_TIMEOUT => 300, // 5 minutes
        CURLOPT_HTTPHEADER => [
            'Authorization: LOW ' . ARCHIVE_ORG_ACCESS_KEY . ':' . ARCHIVE_ORG_SECRET_KEY,
            'x-amz-auto-make-bucket: 1',
            'x-archive-meta-mediatype: movies',
            'x-archive-meta-title: ' . $clean_name
        ]
    ]);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($http_code !== 200) {
        throw new Exception("Archive.org upload failed ($http_code): $error");
    }
    
    return "https://archive.org/download/$identifier/$clean_name";
}

// ======== MAIN PROCESSING ======== //
try {
    log_debug("=== STARTING REQUEST PROCESSING ===");
    
    // Validate input
    if (empty($_POST['data'])) {
        throw new Exception("No data received");
    }
    
    $data = json_decode($_POST['data'], true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Invalid JSON: " . json_last_error_msg());
    }
    
    // Validate required fields
    $required = ['plan_name', 'plan', 'sections'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }
    
    $plan_name = htmlspecialchars(trim($data['plan_name']));
    $plan = htmlspecialchars(trim($data['plan']));
    
    // Process video uploads
    $uploaded_files = [];
    if (!empty($_FILES['video_uploads'])) {
        log_debug("Processing " . count($_FILES['video_uploads']['name']) . " video uploads");
        
        foreach ($_FILES['video_uploads']['tmp_name'] as $i => $tmp_path) {
            if ($_FILES['video_uploads']['error'][$i] !== UPLOAD_ERR_OK) {
                log_debug("Skipping file with error code: " . $_FILES['video_uploads']['error'][$i]);
                continue;
            }
            
            try {
                $original_name = basename($_FILES['video_uploads']['name'][$i]);
                $cdn_url = upload_to_archive($tmp_path, $original_name);
                $uploaded_files[$i] = $cdn_url;
                log_debug("Uploaded $original_name to $cdn_url");
            } catch (Exception $e) {
                log_debug("Failed to upload video: " . $e->getMessage());
                $uploaded_files[$i] = '';
            }
        }
    }
    
    // Process sections data
    $file_counter = 0;
    $cleaned_sections = [];
    
    foreach ($data['sections'] as $section) {
        $cleaned_section = [
            'day_type' => $section['day_type'] ?? 'custom',
            'custom_day' => $section['custom_day'] ?? null,
            'exercises' => []
        ];
        
        if (empty($cleaned_section['day_type']) && !empty($cleaned_section['custom_day'])) {
            $cleaned_section['day_type'] = $cleaned_section['custom_day'];
        }
        
        foreach ($section['exercises'] ?? [] as $exercise) {
            if (empty($exercise['name'])) continue;
            
            $uploaded_video = $uploaded_files[$file_counter] ?? $exercise['uploaded_video'] ?? '';
            if (!empty($uploaded_files[$file_counter])) $file_counter++;
            
            $cleaned_exercise = [
                'name' => $exercise['name'],
                'image' => $exercise['image'] ?? ($exercise['customImage'] ?? ''),
                'set1' => $exercise['set1'] ?? ['value' => '', 'from' => '', 'to' => ''],
                'set2' => $exercise['set2'] ?? ['value' => '', 'from' => '', 'to' => ''],
                'set3' => $exercise['set3'] ?? ['value' => '', 'from' => '', 'to' => ''],
                'set4' => $exercise['set4'] ?? ['value' => '', 'from' => '', 'to' => ''],
                'rest' => $exercise['rest'] ?? '',
                'technique' => $exercise['technique'] ?? '',
                'videoLink' => $exercise['videoLink'] ?? '',
                'uploaded_video' => $uploaded_video,
                'alternatives' => [],
                'supersets' => []
            ];
            
            // Process alternatives and supersets
            foreach (['alternatives', 'supersets'] as $type) {
                foreach ($exercise[$type] ?? [] as $item) {
                    $item_video = $uploaded_files[$file_counter] ?? $item['uploaded_video'] ?? '';
                    if (!empty($uploaded_files[$file_counter])) $file_counter++;
                    
                    $cleaned_item = [
                        'name' => $item['name'] ?? '',
                        'image' => $item['image'] ?? ($item['customImage'] ?? ''),
                        'set1' => $item['set1'] ?? ['value' => '', 'from' => '', 'to' => ''],
                        'set2' => $item['set2'] ?? ['value' => '', 'from' => '', 'to' => ''],
                        'set3' => $item['set3'] ?? ['value' => '', 'from' => '', 'to' => ''],
                        'set4' => $item['set4'] ?? ['value' => '', 'from' => '', 'to' => ''],
                        'rest' => $item['rest'] ?? '',
                        'technique' => $item['technique'] ?? '',
                        'videoLink' => $item['videoLink'] ?? '',
                        'uploaded_video' => $item_video
                    ];
                    
                    $cleaned_exercise[$type][] = $cleaned_item;
                }
            }
            
            $cleaned_section['exercises'][] = $cleaned_exercise;
        }
        
        $cleaned_sections[] = $cleaned_section;
    }
    
    // JSON encode the data
    $sections_json = json_encode($cleaned_sections, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($sections_json === false) {
        throw new Exception("JSON encode failed: " . json_last_error_msg());
    }
    
    // Save to database with transaction
    $conn = get_db_connection();
    $conn->autocommit(false);
    
    try {
        log_debug("Starting database transaction");
        
        // First insert
        $insert1 = execute_query(
            "INSERT INTO ftraining (plan_name, plan, sections_json) VALUES (?, ?, ?)",
            [$plan_name, $plan, $sections_json],
            'sss'
        );
        
        // Second insert
        $insert2 = execute_query(
            "INSERT INTO ftraining_fixed (plan_name, plan, sections_json) VALUES (?, ?, ?)",
            [$plan_name, $plan, $sections_json],
            'sss'
        );
        
        $conn->commit();
        log_debug("Transaction committed successfully");
        
        // Success response
        echo json_encode([
            'success' => true,
            'message' => 'Plan saved successfully!',
            'insert_id' => $insert1,
            'redirect' => 'plans-.php',
            'debug' => DEBUG_MODE ? $debug_log : null
        ]);
        
    } catch (Exception $e) {
        $conn->rollback();
        throw new Exception("Database transaction failed: " . $e->getMessage());
    }
    
} catch (Exception $e) {
    log_debug("FATAL ERROR: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'debug_log' => $debug_log,
        'mysql_error' => isset($conn) ? $conn->error : null,
        'php_version' => phpversion(),
        'memory_usage' => memory_get_usage(true) / 1024 / 1024 . ' MB'
    ]);
    
} finally {
    if (isset($conn)) {
        $conn->close();
    }
    
    // Write debug log
    if (DEBUG_MODE && !empty($debug_log)) {
        file_put_contents(
            'save_training_debug.log',
            "=== " . date('Y-m-d H:i:s') . " ===\n" .
            implode("\n", $debug_log) . "\n\n",
            FILE_APPEND
        );
    }
}
?>