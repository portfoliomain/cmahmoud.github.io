<?php
session_start();
// Check if user is logged in and has admin role
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    exit("Unauthorized access.");
}

$servername = "localhost:3307";
$username = "root"; 
$password = ""; 
$dbname = "nutrition";                     

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if necessary POST variables are set
    if (isset($_POST['id']) && 
        isset($_POST['day']) && 
        isset($_POST['exercise']) && 
        isset($_POST['extra']) && 
        isset($_POST['exercise_name']) && 
        isset($_POST['sets']) && 
        isset($_POST['reps']) && 
        isset($_POST['rpe']) && 
        isset($_POST['rest']) && 
        isset($_POST['technique'])) {
        
        // Fetch values from POST request
        $id = $_POST['id'];
        $day = $_POST['day'];
        $exercise = $_POST['exercise'];
        $extra = $_POST['extra'];
        $exercise_name = $_POST['exercise_name'];
        $sets = $_POST['sets'];
        $reps = $_POST['reps'];
        $rpe = $_POST['rpe'];
        $rest = $_POST['rest'];
        $technique = $_POST['technique'];
        
        // Handle image upload
        $image_path = ''; // Initialize image path variable
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "uploads/"; // Ensure this directory exists and is writable
            $target_file = $target_dir . basename($_FILES["image"]["name"]);
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_path = $target_file; // Set the path if upload is successful
            } else {
                echo "Error uploading image.";
                exit; // Exit if image upload fails
            }
        }

        // Update the training plan in the database
        $query = "UPDATE training_plan SET day = ?, exercise = ?, extra = ?, exercise_name = ?, image = ?, sets = ?, reps = ?, rpe = ?, rest = ?, technique = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        
        // Check if prepare() fails
        if (!$stmt) {
            echo "Prepare failed: (" . $conn->errno . ") " . $conn->error;
            exit; // Exit if preparing statement fails
        }

        // Bind parameters and execute
        $stmt->bind_param("sssssisiisi", $day, $exercise, $extra, $exercise_name, $image_path, $sets, $reps, $rpe, $rest, $technique, $id);
        
        if ($stmt->execute()) {
            echo "Training plan updated successfully.";
        } else {
            echo "Error updating record: " . $stmt->error; // Use $stmt->error to get error from statement
        }

        $stmt->close();
    } else {
        echo "Error: Required fields are missing.";
    }
}

$conn->close();
?>
