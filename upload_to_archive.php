<?php
// ======== CONFIG ======== //
$ARCHIVE_ORG_ACCESS_KEY = "PCNwOrtmC2kD0Br0";  // YOUR KEY
$ARCHIVE_ORG_SECRET_KEY = "PF1nY1UPMxoXX1uG";  // YOUR SECRET
$MAX_FILE_SIZE = 500 * 1024 * 1024; // 500MB MAX
// ======================= //

// ======== UPLOAD FUNCTION ======== //
function uploadToArchive($tmp_path, $filename) {
    global $ARCHIVE_ORG_ACCESS_KEY, $ARCHIVE_ORG_SECRET_KEY;
    
    $clean_name = preg_replace('/[^a-zA-Z0-9\.\-_]/', '_', $filename);
    $identifier = uniqid('vid_');
    $upload_url = "https://s3.us.archive.org/$identifier/$clean_name";
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $upload_url,
        CURLOPT_PUT => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_INFILE => fopen($tmp_path, 'r'),
        CURLOPT_INFILESIZE => filesize($tmp_path),
        CURLOPT_HTTPHEADER => [
            "Authorization: LOW $ARCHIVE_ORG_ACCESS_KEY:$ARCHIVE_ORG_SECRET_KEY",
            "x-amz-auto-make-bucket: 1",
            "x-archive-meta-mediatype: movies",
            "x-archive-meta-title: $clean_name"
        ]
    ]);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code !== 200) {
        throw new Exception("Archive.org upload failed (HTTP $http_code)");
    }
    
    return [
        'direct_url' => "https://archive.org/download/$identifier/$clean_name",
        'embed_url' => "https://archive.org/embed/$identifier"
    ];
}

// ======== HANDLE FORM SUBMISSION ======== //
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['video'])) {
    header('Content-Type: application/json');
    
    try {
        // Validate upload
        if ($_FILES['video']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Upload error: " . $_FILES['video']['error']);
        }

        // Validate size
        if ($_FILES['video']['size'] > $MAX_FILE_SIZE) {
            throw new Exception("File too large (max 500MB)");
        }

        // Validate type
        $allowed_types = ['video/mp4', 'video/webm', 'video/ogg', 'video/quicktime'];
        if (!in_array($_FILES['video']['type'], $allowed_types)) {
            throw new Exception("Only MP4, WebM, OGG, MOV files allowed");
        }

        // Upload to Archive.org
        $result = uploadToArchive(
            $_FILES['video']['tmp_name'],
            $_FILES['video']['name']
        );

        echo json_encode([
            'success' => true,
            'url' => $result['direct_url'],
            'embed' => $result['embed_url']
        ]);
        exit;

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FUCKING VIDEO UPLOADER TO ARCHIVE.ORG</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; }
        .upload-form { border: 2px dashed #ccc; padding: 20px; text-align: center; }
        .upload-form input { margin: 10px 0; }
        #result { margin-top: 20px; padding: 10px; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <h1>UPLOAD VIDEO TO ARCHIVE.ORG</h1>
    
    <form id="uploadForm" class="upload-form" enctype="multipart/form-data">
        <input type="file" name="video" accept="video/*" required>
        <button type="submit">UPLOAD THAT SHIT</button>
    </form>
    
    <div id="result"></div>

    <script>
        document.getElementById('uploadForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const resultDiv = document.getElementById('result');
            
            try {
                const response = await fetch('', { // POST to same file
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    resultDiv.className = 'success';
                    resultDiv.innerHTML = `
                        <h3>SUCCESS!</h3>
                        <p><strong>Direct URL:</strong> <a href="${result.url}" target="_blank">${result.url}</a></p>
                        <p><strong>Embed URL:</strong> <a href="${result.embed}" target="_blank">${result.embed}</a></p>
                        <iframe width="560" height="315" src="${result.embed}" frameborder="0"></iframe>
                    `;
                } else {
                    resultDiv.className = 'error';
                    resultDiv.innerHTML = `<h3>ERROR:</h3><p>${result.error}</p>`;
                }
            } catch (error) {
                resultDiv.className = 'error';
                resultDiv.innerHTML = `<h3>FUCKING ERROR:</h3><p>${error.message}</p>`;
            }
        });
    </script>
</body>
</html>