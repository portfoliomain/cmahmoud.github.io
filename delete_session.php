<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$servername = "127.0.0.1:3306";
$username = "u397573888_nutrition";
$password = "Eldiary@01154365122";
$dbname = "u397573888_nutrition";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $session_id = $_GET['id'];

    // Delete the session
    $delete_query = "DELETE FROM sessions WHERE id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $session_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        // Redirect to view_sessions.php after deletion
        header("Location: view_sessions.php?id=" . $_SESSION['user_id']);
        exit;
    } else {
        echo "Error deleting session.";
    }
} else {
    echo "ID is required.";
}

$conn->close();
?>
