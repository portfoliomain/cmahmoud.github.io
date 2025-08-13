<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id']; // Get user ID from session

$servername = "127.0.0.1:3306";
$username = "u397573888_nutrition";
$password = "Eldiary@01154365122";
$dbname = "u397573888_nutrition";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch sessions where session_rec matches the user ID
$session_query = "SELECT * FROM sessions WHERE session_rec = ?";
$stmt = $conn->prepare($session_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$session_result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat History</title>
                <!----===== Iconscout CSS ===== -->
                <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">


    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <style>
        .chat-container { display: flex; flex-direction: column; height: 80vh; border: 1px solid #ddd; background-color: #f8f9fa; }
        .chat-box { flex: 1; overflow-y: auto; padding: 10px; border-bottom: 1px solid #ddd; background-color: #ffffff; }
        .message { margin-bottom: 10px; padding: 8px; border-radius: 5px; max-width: 70%; }
        .message.admin { background-color: #007bff; color: white; margin-left: auto; text-align: right; }
        .message.user { background-color: #28a745; color: white; margin-right: auto; text-align: left; }
        .input-group { padding: 10px; }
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
      <a class="navbar-brand" href="#"></a>
    </div>
    <div class="collapse navbar-collapse" id="myNavbar">
    <ul class="nav navbar-nav">
    <li ><a href="profile.php">
        
        <i class="uil uil-user"></i>
        <span class="link-name">Profile</span>
</a>
    </li>




    <li ><a href="view_user_plan.php">
        
        <i class="uil uil-utensils"></i>
        <span class="link-name">Nutrition Plans</span>
</a>
    </li>



    <li><a href="uplan.php">
        <i class="uil uil-clipboard-alt"></i>
        <span class="link-name">Training Plans</span>
</a>
    </li>

    <li><a href="auto_plan.php">
        <i class="uil uil-utensils"></i>
        <span class="link-name">Auto Generated Plans</span>
</a>
    </li>



    <li><a href="show_chat.php">
                    <i class="uil uil-comments-alt"></i>
                    <span class="link-name">Live Chat</span>
                </a></li>

                <li class="active"><a href="session_details.php">
                    <i class="uil uil-comments-alt"></i>
                    <span class="link-name">Sessions</span>
                </a></li>

                <li><a href="help.php">
                    <i class="uil uil-question-circle"></i>
                    <span class="link-name">Help</span>
                </a></li>

                <li><a href="logout.php">
                    <i class="uil uil-signout"></i>
                    <span class="link-name">Logout</span>
                </a></li>





    </ul>
    </div>
  </div>
</nav>




<div class="container">
    <h1 class="mt-5" style="text-align:center; margin-bottom:30px">Upcoming Sessions</h1>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Coach Name</th>
                <th>Location</th>
                <th>Training Details</th>
                <th>Date</th>
                <th>Time</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($session_result->num_rows > 0): ?>
                <?php while ($row = $session_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['coach_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['location']); ?></td>
                        <td><?php echo htmlspecialchars($row['training_details']); ?></td>
                        <td><?php echo htmlspecialchars($row['date']); ?></td>
                        <td><?php echo htmlspecialchars($row['time']); ?></td>
                        <td><?php echo htmlspecialchars($row['notes']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">No sessions found for this user.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<style>

@media (max-width: 600px) {
    .table thead {
        display: none;
    }

    .table tr {
        display: flex;
        flex-direction: column;
        border-bottom: 1px solid #ddd;
        margin-bottom: 10px;
        padding: 10px;
    }

    .table td {
        display: flex;
        justify-content: unset;
        padding: 8px 0;
    }

    /* Add labels for each column in the responsive layout */
    .table td:nth-child(1)::before { content: "Coach Name"; }
    .table td:nth-child(2)::before { content: "Location"; }
    .table td:nth-child(3)::before { content: "Training Details"; }
    .table td:nth-child(4)::before { content: "Date"; }
    .table td:nth-child(5)::before { content: "Time"; }
    .table td:nth-child(6)::before { content: "Notes"; }

    .table td::before {
        font-weight: bold;
        flex-basis: 50%;
    }
}

/* Style for the sessions table */
.table {
    background-color: #f5f5f5; /* Light gray background */
}

.table th {
    background-color: #4CAF50; /* Green header color */
    color: white;
    padding: 15px;
    text-align: center;
}

.table td {
    padding: 15px;
    text-align: center;
}

/* Additional row hover effect */
.table tbody tr:hover {
    background-color: #e9f5e9; /* Light green on hover */
}


</style>
</body>
</html>

