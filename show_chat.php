<?php
// Start session
session_start();


require_once __DIR__ . '/navbar_client.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Database connection
include 'db.php';

// Handle new message submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $message = $conn->real_escape_string($_POST['message']);
    $timestamp = date('Y-m-d H:i:s');
    
    // Insert new message
    $insert_query = "INSERT INTO messages (user_id, message, timestamp) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("iss", $user_id, $message, $timestamp);
    $stmt->execute();
    $stmt->close();
    
    echo json_encode(['success' => true]);
    exit;
}

// Fetch messages for this user
$query = "SELECT * FROM messages WHERE user_id = ? ORDER BY timestamp ASC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = [
        'sender' => 'user',
        'message' => $row['message'],
        'timestamp' => $row['timestamp']
    ];
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat</title>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        .chat-container { display: flex; flex-direction: column; height: 80vh; border: 1px solid #ddd; background-color: #f8f9fa; }
        .chat-box { flex: 1; overflow-y: auto; padding: 10px; border-bottom: 1px solid #ddd; background-color: #ffffff; }
        .message { margin-bottom: 10px; padding: 8px; border-radius: 5px; max-width: 70%; }
        .message.admin { background-color: #007bff; color: white; margin-left: auto; text-align: right; }
        .message.user { background-color: #28a745; color: white; margin-right: auto; text-align: left; }
        .input-group { padding: 10px; }
        .time_text { color: white !important; }
    </style>
</head>
<body>



<div class="container mt-4">
    <h2 class="mb-4">Chat</h2>
    <div class="chat-container">
        <div class="chat-box" id="chatBox">
            <?php foreach ($messages as $msg): ?>
                <div class="message <?php echo $msg['sender'] === 'admin' ? 'admin' : 'user'; ?>">
                    <strong><?php echo $msg['sender']; ?>:</strong> 
                    <?php echo htmlspecialchars($msg['message']); ?>
                    <small class="time_text">(<?php echo $msg['timestamp']; ?>)</small>
                </div>
            <?php endforeach; ?>
        </div>
        <form id="messageForm" method="POST" class="input-group">
            <input type="text" name="message" class="form-control" placeholder="Type a message..." required>
            <div class="input-group-append">
                <button class="btn btn-primary" type="submit">Send</button>
            </div>
        </form>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(document).ready(function() {
    $('#messageForm').submit(function(e) {
        e.preventDefault();
        var message = $('input[name="message"]').val();
        
        $.ajax({
            url: '',
            type: 'POST',
            data: { message: message },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    location.reload();
                }
            }
        });
    });
});
</script>
</body>
</html>