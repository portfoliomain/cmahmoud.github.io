<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "nutrition";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if id and plan_id are set in the URL
if (!isset($_GET['id']) || !isset($_GET['plan_id'])) {
    die("ID and Plan ID are required");
}

$user_id = $_GET['id']; // User ID from the URL
$session_id = $_GET['plan_id']; // Session ID from the URL

// Fetch session details
$session_query = "SELECT * FROM sessions WHERE id = ?";
$stmt = $conn->prepare($session_query);
$stmt->bind_param("i", $session_id);
$stmt->execute();
$session_result = $stmt->get_result();

if ($session_result->num_rows > 0) {
    $session_data = $session_result->fetch_assoc();
} else {
    die("Session not found.");
}

// Fetch all users
$users_query = "SELECT * FROM users";
$users_result = $conn->query($users_query);

// Handle sending session to user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected_user_id'])) {
    $selected_user_id = $_POST['selected_user_id'];

    // Insert a new record into the sessions table
    $insert_query = "INSERT INTO sessions (coach_name, location, training_details, date, time, notes, session_rec) SELECT coach_name, location, training_details, date, time, notes, ? FROM sessions WHERE id = ?";
    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bind_param("ii", $selected_user_id, $session_id);
    $insert_stmt->execute();
    $insert_stmt->close();

    // Redirect to prevent form resubmission
    header("Location: session.php?id={$user_id}&plan_id={$session_id}");
    exit();
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

<link rel="stylesheet" href="css/style.css">



<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <title>Session Details</title>
    <style>
        .selected-user {
            border: 2px solid green !important;
        }
        .user-selector {
            display: none;
        }
        .user-card img {
            width: 100%;
            height: auto;
            max-height: 150px; /* Set max height to prevent stretching */
            object-fit: cover; /* Maintain aspect ratio */
        }
    </style>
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
</a>
  </li>


  <li><a href="clients.php">
      <i class="uil uil-users-alt"></i>
      <span class="link-name">Clients</span>
</a>
  </li>

      <li class="dropdown ">

        <a class="dropdown-toggle" data-toggle="dropdown" href="#">         <i class="uil uil-utensils"></i>
        Nutrition <span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li><a href="plan.php">Nutrition Plans</a></li>
          <li><a href="meal_plan.php">Create New Plan</a></li>
        </ul>
      </li>

      <li class="dropdown">

<a class="dropdown-toggle" data-toggle="dropdown" href="#">     <i class="uil uil-dumbbell"></i>
Gym Training <span class="caret"></span></a>
<ul class="dropdown-menu">
<li><a href="trainingplan.php">Training Plans</a></li>
          <li><a href="send.php">Create Training Plan</a></li>
</ul>
</li>


<li ><a href="chat.php">
      <i class="uil uil-comments-alt"></i>
      <span class="link-name">Live Chat</span>
</a>
  </li>

  <li class="dropdown active">

<a class="dropdown-toggle" data-toggle="dropdown" href="#">     <i class="uil uil-utensils"></i>
Sessions <span class="caret"></span></a>
<ul class="dropdown-menu">
<li><a href="view_sessions.php">View Sessions</a></li>
          <li><a href="sessions.php">Create New Session</a></li>
</ul>
</li>

<li><a href="help.php">
      <i class="uil uil-question-circle"></i>
      <span class="link-name">Help</span>
</a>
  </li>

  <li><a href="logout.php">
      <i class="uil uil-signout"></i>
      <span class="link-name">Logout</span>
</a>
  </li>


  </ul>
  </div>
</div>
</nav>




<div class="container">
    <h1 class="mt-5">Session Details</h1>
    <table class="table table-bordered mt-3">
        <tr>
            <th>Coach Name</th>
            <td><?php echo htmlspecialchars($session_data['coach_name']); ?></td>
        </tr>
        <tr>
            <th>Location</th>
            <td><?php echo htmlspecialchars($session_data['location']); ?></td>
        </tr>
        <tr>
            <th>Training Details</th>
            <td><?php echo htmlspecialchars($session_data['training_details']); ?></td>
        </tr>
        <tr>
            <th>Date</th>
            <td><?php echo htmlspecialchars($session_data['date']); ?></td>
        </tr>
        <tr>
            <th>Time</th>
            <td><?php echo htmlspecialchars($session_data['time']); ?></td>
        </tr>
        <tr>
            <th>Notes</th>
            <td><?php echo htmlspecialchars($session_data['notes']); ?></td>
        </tr>
    </table>

    <h2>Send Session to User?</h2>
    <button id="toggleUserSelector" class="btn btn-primary mt-3">Select User</button>
    <div class="user-selector mt-3">
        <form method="POST" action="">
            <div class="row">
                <?php while ($user = $users_result->fetch_assoc()): ?>
                    <div class="col-md-3 text-center">
                        <div class="user-card" id="user_<?php echo $user['id']; ?>" style="border: 1px solid #ddd; padding: 10px; margin-bottom: 15px; cursor: pointer;" onclick="selectUser(<?php echo $user['id']; ?>)">
                            <img src="<?php echo (strpos($user['image'], 'images/') === false) ? 'images/' . htmlspecialchars($user['image']) : htmlspecialchars($user['image']); ?>" alt="User Image">
                            <h4><?php echo htmlspecialchars($user['username']); ?></h4>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <input type="hidden" name="selected_user_id" id="selected_user_id" value="">
            <button type="submit" id="sendSessionButton" class="btn btn-success mt-3" disabled>Send Session</button>
        </form>
    </div>
</div>

<script>
    let selectedUserId = null;

    function selectUser(userId) {
        // Remove green border from any previously selected user
        const previouslySelected = document.querySelector('.selected-user');
        if (previouslySelected) {
            previouslySelected.classList.remove('selected-user');
        }

        // Add green border to the selected user
        const userCard = document.getElementById('user_' + userId);
        userCard.classList.add('selected-user');
        selectedUserId = userId;

        // Set the hidden input value
        document.getElementById('selected_user_id').value = selectedUserId;

        // Enable the send session button
        document.getElementById('sendSessionButton').disabled = false;
    }

    document.getElementById('toggleUserSelector').addEventListener('click', function() {
        const userSelector = document.querySelector('.user-selector');
        userSelector.style.display = (userSelector.style.display === 'none' || userSelector.style.display === '') ? 'block' : 'none';
    });
</script>

</body>
</html>

