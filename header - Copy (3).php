<?php
// Ensure session starts before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id']; // Logged-in user ID

$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "nutrition";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch the user's role
$user_query = "SELECT role FROM users WHERE id = ?";
$stmt = $conn->prepare($user_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_role = $result->fetch_assoc()['role'];

// Fetch all training plans for all users
$plan_query = "SELECT tp.*, u.username, u.image FROM training_plan tp JOIN users u ON tp.client_id = u.id";
$plan_result = $conn->query($plan_query);

if ($plan_result->num_rows === 0) {
    echo "<div class='alert alert-danger'>No training plans found!</div>";
    exit;
}

$training_plans = [];
while ($row = $plan_result->fetch_assoc()) {
    $training_plans[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!----======== CSS ======== -->
    <link rel="stylesheet" href="style.css">
     
    <!----===== Iconscout CSS ===== -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    
    <title>View Plan</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    
    <!-- Load jQuery before Bootstrap JS -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&display=swap');

        body { font-family: "Montserrat", sans-serif!important; }
        p { font-family: "Oswald", sans-serif!important; }

        h1 {
            margin-bottom: 30px;
            color: #343a40; /* Darker text for the heading */
        }
        .alert {
            margin-top: 20px; /* Spacing for the alert */
        }
        .table {
            margin-top: 20px; /* Spacing for the table */
            background-color: #fff; /* White background for the table */
        }
        th {
            background-color: #007bff; /* Bootstrap primary color for the header */
            color: white; /* White text for the header */
        }
        td {
            vertical-align: middle; /* Aligns text vertically in the middle */
        }
        img {
            width: 150px;
            height: auto;
            margin: auto;
            display: table; /* Keep the aspect ratio */
        }
        tbody {
            margin: auto;
            text-align: center;
        }

        .logo {
            /* max-height: 50px; */
        }
        .header {
            padding: 20px 20px;
            background-color: #135495;
            border-bottom: 1px solid #dee2e6;
        }
        .footer {
            position: absolute; /* Position footer at the bottom */
            bottom: 0;
            width: 100%; /* Full width */
            padding: 20px 0; /* Add some padding */
            padding: 11px 0;
            background-color: #135495;
        }

        .footer-copyright {    
            line-height: 16px;
            margin-top: 12px; 
            color: white;
        }

        div#dashboard_form {
            margin: auto;
            max-width: 60%;
            padding-left: 30px;
            padding-right: 30px;

            max-width: 700px;
            margin-top: 50px;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            padding: 4px;
        }

        #dashboard_form h1 {
            text-align: center; 
            font-weight: 500; 
            margin-top: 30px; 
            margin-bottom: 30px;
        }

        body {            
            padding-bottom: 100px; /* Adjust this based on your footer height */
        }

        /* New styles for the fixed widget */
        .fixed-widget {
            position: fixed;
            top: 100px; /* Adjust this value for vertical positioning */
            left: 20px; /* Distance from the left */
            background-color: white; /* Background color for the widget */
            border: 1px solid #007bff; /* Border color */
            border-radius: 5px; /* Rounded corners */
            padding: 15px; /* Padding inside the widget */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Shadow for depth */
            z-index: 1000; /* Ensures it stays above other content */
        }
    </style>
</head>
<body>

<?php if ($user_role === 'client'): ?>
    <nav id="user_nav">
        <div class="logo-name">
            <div class="logo-image">
               <img src="images/logo.png" alt="">
            </div>
            <span class="logo_name">CodingLab</span>
        </div>
        <div class="menu-items">
            <ul class="nav-links">
                <li><a href="index.php">
                    <i class="uil uil-user"></i>
                    <span class="link-name">Profile</span>
                </a></li>
                <li><a href="view_user_plan.php">
                    <i class="uil uil-utensils"></i>
                    <span class="link-name">Nutrition Plans</span>
                </a></li>
                <li><a href="training.php">
                    <i class="uil uil-clipboard-alt"></i>
                    <span class="link-name">Training Plans</span>
                </a></li>
                <li><a href="auto_plan.php">
                    <i class="uil uil-utensils"></i>
                    <span class="link-name">Auto Generated Plans</span>
                </a></li>
                <li><a href="show_chat.php">
                    <i class="uil uil-comments-alt"></i>
                    <span class="link-name">Live Chat</span>
                </a></li>
                <li><a href="session_details.php">
                    <i class="uil uil-comments-alt"></i>
                    <span class="link-name">Sessions</span>
                </a></li>

                <li><a href="help.php">
                    <i class="uil uil-question-circle"></i>
                    <span class="link-name">Help</span>
                </a></li>
            </ul>
            <ul class="logout-mode">
                <li><a href="logout.php">
                    <i class="uil uil-signout"></i>
                    <span class="link-name">Logout</span>
                </a></li>
                <li class="mode">
                    <a href="#">
                        <i class="uil uil-moon"></i>
                        <span class="link-name">Dark Mode</span>
                    </a>
                    <div class="mode-toggle">
                        <span class="switch"></span>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
<?php elseif ($user_role === 'admin'): ?>
    <nav id="admin_nav">
        <div class="logo-name">
            <div class="logo-image">
               <img src="images/logo.png" alt="">
            </div>
            <span class="logo_name">CodingLabbbbb</span>
        </div>
        <div class="menu-items">
            <ul class="nav-links">
                <li><a href="admin_dashboard.php">
                    <i class="uil uil-user"></i>
                    <span class="link-name">Profile</span>
                </a></li>


                <li><a href="clients.php">
                    <i class="uil uil-users-alt"></i>
                    <span class="link-name">Clients</span>
                </a></li>


                <li>
        <a href="#" class="toggle-options">
            <i class="uil uil-utensils"></i>
            <span class="link-name">Nutrition</span>
        </a>
        <ul class="options" style="display: none;"> 
            <li><a href="plan.php">Nutrition Plans</a></li>
            <li><a href="meal_plan.php">Create New Plan</a></li>

        </ul>
    </li>


    <li>
        <a href="#" class="toggle-options">
            <i class="uil uil-dumbbell"></i>
            <span class="link-name">Gym Training</span>
        </a>
        <ul class="options" style="display: none;"> 
            <li><a href="trainingplan.php">Training Plans</a></li>
            <li><a href="send.php">Create Training Plan</a></li>
        </ul>
    </li>


                <li><a href="chat.php">
                    <i class="uil uil-comments-alt"></i>
                    <span class="link-name">Live Chat</span>
                </a></li>



                <li>
        <a href="#" class="toggle-options">
            <i class="uil uil-utensils"></i>
            <span class="link-name">Sessions</span>
        </a>
        <ul class="options" style="display: none;"> 
            <li><a href="view_sessions.php">View Sessions</a></li>
            <li><a href="sessions.php">Create New Session</a></li>

        </ul>
    </li>


                <li><a href="help.php">
                    <i class="uil uil-question-circle"></i>
                    <span class="link-name">Help</span>
                </a></li>
            </ul>
            <ul class="logout-mode">
                <li><a href="logout.php">
                    <i class="uil uil-signout"></i>
                    <span class="link-name">Logout</span>
                </a></li>
                <li class="mode">
                    <a href="#">
                        <i class="uil uil-moon"></i>
                        <span class="link-name">Dark Mode</span>
                    </a>
                    <div class="mode-toggle">
                        <span class="switch"></span>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
<?php endif; ?>

<section class="dashboard">
    <div class="top">
        <i class="uil uil-bars sidebar-toggle"></i>
    </div>
</section>


<style>

#admin_nav.close{background-color: #e8e8e8;}
#admin_nav{background-color: #e8e8e8;; z-index: 99999999999;}
.menu-items li a i{color:black}
</style>


<script>
$(document).ready(function() {
    $('.toggle-options').click(function(e) {
        e.preventDefault();
        // Ensure the next sibling is selected correctly
        $(this).siblings('.options').slideToggle();
    });
});
</script>

<script src="script.js"></script>
</body>
</html>
