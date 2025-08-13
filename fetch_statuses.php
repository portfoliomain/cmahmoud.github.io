<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

// Fetch user states from the database
$query = "SELECT id, state FROM users";
$result = mysqli_query($conn, $query);

// Check for query errors
if (!$result) {
    echo json_encode(['error' => 'Database query failed']);
    exit;
}

$statuses = [];
while ($user = mysqli_fetch_assoc($result)) {
    $statuses[] = [
        'id' => $user['id'],
        'state' => $user['state']
    ];
}

echo json_encode($statuses);
?>
