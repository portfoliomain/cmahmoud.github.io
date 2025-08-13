<?php
session_start();

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check authentication
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    $_SESSION['error'] = 'Unauthorized access';
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    $_SESSION['error'] = 'Invalid request method';
    header("Location: plans-.php");
    exit();
}

// Database configuration
$db_host = '127.0.0.1:3306';
$db_user = 'u615669111_cmahmoud';
$db_pass = 'Eldiary@01154365122';
$db_name = 'u615669111_cmahmoud';

// Database connection with retry logic
function getDBConnection() {
    global $db_host, $db_user, $db_pass, $db_name;
    
    $max_retries = 3;
    $retry_count = 0;
    $conn = null;
    
    while ($retry_count < $max_retries) {
        try {
            $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
            
            if ($conn->connect_errno) {
                throw new Exception("Connection failed: " . $conn->connect_error);
            }
            
            $conn->query("SET SESSION wait_timeout = 60");
            $conn->query("SET SESSION interactive_timeout = 60");
            
            return $conn;
        } catch (Exception $e) {
            $retry_count++;
            if ($retry_count >= $max_retries) {
                $_SESSION['error'] = "Database connection failed after $max_retries attempts";
                header("Location: planedit.php?id=".$_POST['plan_id']);
                exit();
            }
            usleep(500000);
        }
    }
    
    return false;
}

// Get POST data
$plan_id = intval($_POST['plan_id'] ?? 0);
$plan_name = trim($_POST['plan_name'] ?? '');
$sections = $_POST['sections'] ?? [];

if (empty($plan_name) || empty($sections) || $plan_id <= 0) {
    $_SESSION['error'] = 'Invalid input data';
    header("Location: planedit.php?id=".$plan_id);
    exit();
}

// Process video uploads if any
$uploaded_files = [];
if (!empty($_FILES['video_uploads'])) {
    foreach ($_FILES['video_uploads']['tmp_name'] as $sectionIndex => $sectionFiles) {
        if (!is_array($sectionFiles)) continue;
        
        foreach ($sectionFiles as $exerciseIndex => $fileData) {
            if (is_array($fileData)) {
                // Process alternatives
                foreach ($fileData as $altIndex => $altFile) {
                    if ($_FILES['video_uploads']['error'][$sectionIndex][$exerciseIndex][$altIndex] === UPLOAD_ERR_OK) {
                        $uploadResult = handleVideoUpload(
                            $_FILES['video_uploads']['tmp_name'][$sectionIndex][$exerciseIndex][$altIndex],
                            $_FILES['video_uploads']['name'][$sectionIndex][$exerciseIndex][$altIndex]
                        );
                        if ($uploadResult) {
                            $uploaded_files[$sectionIndex][$exerciseIndex]['alternatives'][$altIndex] = $uploadResult;
                        }
                    }
                }
            } elseif ($_FILES['video_uploads']['error'][$sectionIndex][$exerciseIndex] === UPLOAD_ERR_OK) {
                $uploadResult = handleVideoUpload(
                    $_FILES['video_uploads']['tmp_name'][$sectionIndex][$exerciseIndex],
                    $_FILES['video_uploads']['name'][$sectionIndex][$exerciseIndex]
                );
                if ($uploadResult) {
                    $uploaded_files[$sectionIndex][$exerciseIndex] = $uploadResult;
                }
            }
        }
    }
}

// Update sections with uploaded videos
foreach ($sections as $sectionIndex => &$section) {
    if (!isset($section['exercises'])) continue;
    
    foreach ($section['exercises'] as $exerciseIndex => &$exercise) {
        // Update main exercise video
        if (isset($uploaded_files[$sectionIndex][$exerciseIndex])) {
            if (is_array($uploaded_files[$sectionIndex][$exerciseIndex])) {
                foreach ($uploaded_files[$sectionIndex][$exerciseIndex]['alternatives'] as $altIndex => $videoUrl) {
                    if (isset($exercise['alternatives'][$altIndex])) {
                        $exercise['alternatives'][$altIndex]['uploaded_video'] = $videoUrl;
                    }
                }
            } else {
                $exercise['uploaded_video'] = $uploaded_files[$sectionIndex][$exerciseIndex];
            }
        }
    }
}

// Prepare the sections data
$sections_json = json_encode($sections, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
if ($sections_json === false) {
    $_SESSION['error'] = 'Failed to encode plan data';
    header("Location: planedit.php?id=".$plan_id);
    exit();
}

// Database operations
$conn = getDBConnection();
if (!$conn) {
    $_SESSION['error'] = 'Database connection failed';
    header("Location: planedit.php?id=".$plan_id);
    exit();
}

try {
    $conn->autocommit(false);
    
    $stmt = $conn->prepare("UPDATE ftraining SET plan_name = ?, sections_json = ? WHERE id = ?");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    if (!$stmt->bind_param("ssi", $plan_name, $sections_json, $plan_id)) {
        throw new Exception("Bind failed: " . $stmt->error);
    }
    
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    $conn->commit();
    $_SESSION['success'] = 'Plan updated successfully';
    header("Location: planedit.php?id=".$plan_id);
    exit();
    
} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['error'] = 'Database error: ' . $e->getMessage();
    header("Location: planedit.php?id=".$plan_id);
    exit();
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
}

function handleVideoUpload($tmp_path, $filename) {
    if (!file_exists($tmp_path)) {
        return null;
    }

    $accessKey = 'PCNwOrtmC2kD0Br0';
    $secretKey = 'PF1nY1UPMxoXX1uG';
    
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
        CURLOPT_TIMEOUT => 300,
        CURLOPT_HTTPHEADER => [
            'Authorization: LOW ' . $accessKey . ':' . $secretKey,
            'x-amz-auto-make-bucket: 1',
            'x-archive-meta-mediatype: movies',
            'x-archive-meta-title: ' . $clean_name
        ]
    ]);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return ($http_code === 200) ? "https://archive.org/download/$identifier/$clean_name" : null;
}
?>