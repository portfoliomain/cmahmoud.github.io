<?php
session_start();
include 'db.php';
require_once __DIR__ . '/navbar.php';


if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$chat_user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
if ($chat_user_id <= 0) {
    die("Invalid user ID");
}

$query = "SELECT * FROM messages WHERE user_id = ? ORDER BY timestamp ASC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $chat_user_id);
$stmt->execute();
$result = $stmt->get_result();

$chatHistory = [];
while ($row = $result->fetch_assoc()) {
    $chatHistory[] = [
        'id' => $row['id'],
        'message' => $row['message'],
        'timestamp' => $row['timestamp'],
        'sender' => 'user'
    ];
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat with User #<?= $chat_user_id ?></title>
    
    


    <!----===== Iconscout CSS ===== -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    
    
    <style>
        .chat-container { max-width: 800px; margin: 20px auto; }
        .chat-box { height: 500px; overflow-y: auto; border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; }
        .message { margin-bottom: 10px; padding: 10px; border-radius: 5px; }
        .message.user { background-color: #f1f1f1; }
        .message.admin { background-color: #d4edff; text-align: right; }
        .timestamp { font-size: 0.75rem; color: #666; }
    </style>
</head>
<body>
<br>
    
    
    
    
    
<div class="chat-container">
    <h2 class="text-center mb-4">Chat with User #<?= $chat_user_id ?></h2>
    
    <div class="chat-box bg-light" id="chatBox">
        <?php if (empty($chatHistory)): ?>
            <div class="text-center text-muted">No messages yet</div>
        <?php else: ?>
            <?php foreach ($chatHistory as $msg): ?>
                <div class="message <?= $msg['sender'] ?>" data-message-id="<?= $msg['id'] ?>">
                    <div><?= nl2br(htmlspecialchars($msg['message'])) ?></div>
                    <div class="timestamp"><?= date('H:i', strtotime($msg['timestamp'])) ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <div class="input-group">
        <input type="text" id="messageInput" class="form-control" placeholder="Type your message...">
        <button id="sendMessageBtn" class="btn btn-primary">Send</button>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    const chatBox = $('#chatBox');
    chatBox.scrollTop(chatBox[0].scrollHeight);
    
    // Track pending messages to prevent duplicates
    const pendingMessages = new Set();
    
    $('#sendMessageBtn').click(function() {
        const message = $('#messageInput').val().trim();
        if (!message) return;
        
        // Generate unique client-side ID
        const tempId = 'temp-' + Date.now();
        pendingMessages.add(tempId);
        
        // Show message immediately
        const now = new Date();
        const timestamp = now.getHours().toString().padStart(2, '0') + ':' + 
                         now.getMinutes().toString().padStart(2, '0');
        
        chatBox.append(`
            <div class="message admin" data-temp-id="${tempId}">
                <div>${message.replace(/\n/g, '<br>')}</div>
                <div class="timestamp">${timestamp}</div>
            </div>
        `);
        chatBox.scrollTop(chatBox[0].scrollHeight);
        $('#messageInput').val('');
        
        // Send to server
        $.ajax({
            url: 'send_message.php',
            type: 'POST',
            data: {
                user_id: <?= $chat_user_id ?>,
                message: message
            },
            dataType: 'json',
            success: function(response) {
                pendingMessages.delete(tempId);
                if (response.success) {
                    // Update with server-assigned ID
                    $(`[data-temp-id="${tempId}"]`)
                        .removeAttr('data-temp-id')
                        .attr('data-message-id', response.message_id);
                } else {
                    alert('Error: ' + (response.message || 'Failed to send'));
                }
            },
            error: function() {
                pendingMessages.delete(tempId);
                alert('Server error occurred');
            }
        });
    });
    
    // Fetch new messages from user
    function fetchNewMessages() {
        const messageElements = $('.message[data-message-id]');
        const messageIds = messageElements.map(function() {
            return parseInt($(this).attr('data-message-id'));
        }).get();
        
        const lastMessageId = messageIds.length > 0 ? Math.max(...messageIds) : 0;
        
        $.getJSON('fetch_messages.php?user_id=<?= $chat_user_id ?>&last_id=' + lastMessageId, function(messages) {
            if (messages && messages.length > 0) {
                messages.forEach(function(msg) {
                    if (!$(`[data-message-id="${msg.id}"]`).length) {
                        chatBox.append(`
                            <div class="message user" data-message-id="${msg.id}">
                                <div>${msg.message.replace(/\n/g, '<br>')}</div>
                                <div class="timestamp">${msg.timestamp}</div>
                            </div>
                        `);
                        chatBox.scrollTop(chatBox[0].scrollHeight);
                    }
                });
            }
        }).fail(function() {
            console.log("Failed to fetch messages");
        });
    }
    
    // Fetch new messages every second
    setInterval(fetchNewMessages, 1000);
});
</script>
</body>
</html>