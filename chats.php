<?php
// Start session if not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include necessary files
include 'db.php';

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$chat_id = $_GET['id'] ?? null;

if (!$chat_id) {
    die("Invalid user.");
}

// Handle message submission and update or create chat history in a single row in the `message` column
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Fetch existing chat history or create a new one
    $chat_query = "SELECT message FROM chats WHERE (sender_id = '$user_id' AND receiver_id = '$chat_id') OR (sender_id = '$chat_id' AND receiver_id = '$user_id')";
    $existing_chat = mysqli_query($conn, $chat_query);

    if (mysqli_num_rows($existing_chat) > 0) {
        // If chat history exists, decode and update it
        $chat_data = mysqli_fetch_assoc($existing_chat);
        $messages = json_decode($chat_data['message'], true);
    } else {
        // Initialize new chat history
        $messages = [];
    }

    // Append the new message to the chat history
    $messages[] = [
        'sender_id' => $user_id,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ];

    // Encode the messages to JSON format
    $json_messages = json_encode($messages);

    // Update or insert the chat record
    if (mysqli_num_rows($existing_chat) > 0) {
        $update_chat_query = "UPDATE chats SET message = '$json_messages' WHERE (sender_id = '$user_id' AND receiver_id = '$chat_id') OR (sender_id = '$chat_id' AND receiver_id = '$user_id')";
        mysqli_query($conn, $update_chat_query);
    } else {
        $insert_chat_query = "INSERT INTO chats (sender_id, receiver_id, message) VALUES ('$user_id', '$chat_id', '$json_messages')";
        mysqli_query($conn, $insert_chat_query);
    }
}

// Load chat messages from the `message` column for display
$messages = [];
$messages_query = "SELECT message FROM chats WHERE (sender_id = '$user_id' AND receiver_id = '$chat_id') OR (sender_id = '$chat_id' AND receiver_id = '$user_id')";
$messages_result = mysqli_query($conn, $messages_query);

if ($messages_result && mysqli_num_rows($messages_result) > 0) {
    $row = mysqli_fetch_assoc($messages_result);
    $messages = json_decode($row['message'], true);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chat History</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .chat-container { max-width: 800px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; background-color: #fff; }
        .message { margin-bottom: 10px; }
        .message.sent { text-align: right; }
        .message.received { text-align: left; }
        .user-online { color: green; }
        .user-offline { color: red; }
    </style>
</head>
<body>
    <div class="chat-container mt-5">
        <h2 class="text-center">Chat with User <?php echo htmlspecialchars($chat_id); ?></h2>

        <div class="messages mt-4">
            <?php if (!empty($messages)): ?>
                <?php foreach ($messages as $msg): ?>
                    <div class="message <?php echo $msg['sender_id'] == $user_id ? 'sent' : 'received'; ?>">
                        <strong><?php echo $msg['sender_id'] == $user_id ? 'You' : 'User ' . $msg['sender_id']; ?>:</strong> 
                        <?php echo htmlspecialchars($msg['message']); ?>
                        <br>
                        <small><?php echo $msg['timestamp']; ?></small>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center text-muted">No chat history available.</p>
            <?php endif; ?>
        </div>

        <form method="POST" class="mt-4">
            <div class="form-group">
                <textarea name="message" class="form-control" rows="3" placeholder="Type your message" required></textarea>
            </div>
            <button type="submit" class="btn btn-success">Send</button>
        </form>
    </div>
</body>
</html>
