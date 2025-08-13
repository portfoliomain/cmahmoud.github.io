<?php
// Ensure session starts before any output
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get the user ID from session
$user_id = $_SESSION['user_id'];

// Redirect to include the user ID in the URL if not present
if (!isset($_GET['id'])) {
    header("Location: sessions.php?id=" . $user_id);
    exit;
}

// Database connection
$servername = "127.0.0.1:3306";
$username = "u397573888_nutrition";
$password = "Eldiary@01154365122";
$dbname = "u397573888_nutrition";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $session_rec = $user_id; // Using user_id as session_rec
    $coach_name = $_POST['coach_name'];
    $location = $_POST['location'];
    $training_details = $_POST['training_details'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $notes = $_POST['notes'] ?? null; // Notes can be NULL

    // SQL query to insert the new session
    $sql = "INSERT INTO sessions (session_rec, coach_name, location, training_details, date, time, notes) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssss", $session_rec, $coach_name, $location, $training_details, $date, $time, $notes);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Session added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error adding session: " . $stmt->error . "</div>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Sessions</title>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>

<nav class="navbar navbar-inverse">
    <div class="container-fluid">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>                        
            </button>
        </div>
        <div class="collapse navbar-collapse" id="myNavbar">
            <ul class="nav navbar-nav">
                <li><a href="admin_dashboard.php">
                    <i class="uil uil-user"></i>
                    <span class="link-name">Profile</span>
                </a></li>
                <li><a href="clients.php">
                    <i class="uil uil-users-alt"></i>
                    <span class="link-name">Clients</span>
                </a></li>
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="uil uil-utensils"></i>
                        Nutrition <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="plan.php">Nutrition Plans</a></li>
                        <li><a href="meal_plan.php">Create New Plan</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="uil uil-dumbbell"></i>
                        Gym Training <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="created_plans.php">Training Plans</a></li>
                        <li><a href="gym-.php">Create Training Plan</a></li>
                    </ul>
                </li>
                <li><a href="chat.php">
                    <i class="uil uil-comments-alt"></i>
                    <span class="link-name">Live Chat</span>
                </a></li>
                <li class="dropdown active">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="uil uil-utensils"></i>
                        Sessions <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="view_sessions.php">View Sessions</a></li>
                        <li><a href="sessions.php">Create New Session</a></li>
                    </ul>
                </li>
                <li><a href="logout.php">
                    <i class="uil uil-signout"></i>
                    <span class="link-name">Logout</span>
                </a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="sessions_sec"> 
            <h1 class="mt-5">Create New Session</h1>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="coach_name">Coach Name</label>
                    <input type="text" class="form-control" id="coach_name" name="coach_name" required>
                </div>
                
                <div class="form-group">
                    <label for="location">Location</label>
                    <select class="form-control" id="location" name="location" required>
                        <option value="">Select Location</option>
                        <option value="Home">Home</option>
                        <option value="Gym">Gym</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="training_details">Training Details</label>
                    <textarea class="form-control" id="training_details" name="training_details" required></textarea>
                </div>

                <div class="form-group">
                    <label for="date">Date</label>
                    <input type="date" class="form-control" id="date" name="date" required>
                </div>

                <div class="form-group">
                    <label for="time">Time</label>
                    <input type="time" class="form-control" id="time" name="time" required>
                </div>

                <div class="form-group">
                    <label for="notes">Notes</label>
                    <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Add Session</button>
                <a href="view_sessions.php?id=<?php echo $user_id; ?>" class="btn btn-orange mt-3">View Sessions</a>
            </form>
        </div>
    </div>
</div>

<style>
    .btn-orange {
        background-color: orange;
        color: white;
        border-color: orange;
    }

    #sessions_sec h1 {
        text-align: center;
        margin-top: 75px;
        font-size: 24px;
    }
    
    .form-group {
        margin-bottom: 15px;
    }
    
    textarea.form-control {
        min-height: 100px;
    }
</style>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>