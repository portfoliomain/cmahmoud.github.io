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
<header class="header">
    <div class="container">
        <div class="row">
            <div class="col-xs-6">
                <a href="index.php"><img src="examplg.png" alt="Logo" class="logo"></a> <!-- Update logo path -->
            </div>
            <div class="col-xs-6">
                <div class="profile-widget">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="dropdown">
                            <button class="btn btn-default dropdown-toggle" type="button" id="profileDropdown" data-toggle="dropdown">
                                <span class="glyphicon glyphicon-user"></span> <!-- User icon -->
                            </button>
                            <ul class="dropdown-menu" role="menu" aria-labelledby="profileDropdown">
                                <li role="presentation">
                                    <a role="menuitem" tabindex="-1" href="profile.php?id=<?php echo $_SESSION['user_id']; ?>">Profile</a>
                                </li>
                                <li role="presentation">
                                    <a role="menuitem" tabindex="-1" href="logout.php">Logout</a>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-default">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Fixed Widget for Navigation -->

<nav>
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



    <!-- 

                <li>
        <a href="view_user_plan.php" class="toggle-options">
            <i class="uil uil-files-landscapes"></i>
            <span class="link-name">Nutrition Plans</span>
        </a>
        <ul class="options" style="display: none;"> 
            <li><a href="nutrition_plan1.php">Nutrition Plan 1</a></li>
            <li><a href="nutrition_plan2.php">Nutrition Plan 2</a></li>
        </ul>
    </li>

 -->
                <li><a href="training.php">
                    <i class="uil uil-clipboard-alt"></i>
                    <span class="link-name">Training Plans</span>
                </a></li>


                <li><a href="auto_plan.php">
                    <i class="uil uil-utensils"></i>
                    <span class="link-name">Auto Generated Plans</span>
                </a></li>


                <li><a href="chat.php">
                    <i class="uil uil-comments-alt"></i>
                    <span class="link-name">Live Chat</span>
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

    <section class="dashboard">
        <div class="top">
            <i class="uil uil-bars sidebar-toggle"></i>
        </div>
    </section>

    <script>
$(document).ready(function() {
    // Ensure jQuery is ready before executing
    $('.toggle-options').click(function(e) {
        e.preventDefault(); // Prevent the default link behavior
        $(this).next('.options').slideToggle(); // Toggle the options
    });
});
</script>

<script src="script.js"></script>
</body>
</html>
