<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id']; // Logged-in user ID

$servername = "127.0.0.1:3306";
$username = "u397573888_nutrition";
$password = "Eldiary@01154365122";
$dbname = "u397573888_nutrition";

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
    <title>Training Plans</title>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

<link rel="stylesheet" href="css/style.css">



<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>



<style>
        @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&display=swap');

        body{  font-family: "Montserrat", sans-serif!important;}
        p{ font-family: "Oswald", sans-serif!important}

        .training-table { margin-top: 20px; }
        .training-table th, .training-table td { text-align: center; }

        .profile_container {
            margin: auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 80px;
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

      <li class="dropdown active">

<a class="dropdown-toggle" data-toggle="dropdown" href="#">     <i class="uil uil-dumbbell"></i>
Gym Training <span class="caret"></span></a>
<ul class="dropdown-menu">
<li><a href="trainingplan.php">Training Plans</a></li>
          <li><a href="send.php">Create Training Plan</a></li>
</ul>
</li>


<li><a href="chat.php">
      <i class="uil uil-comments-alt"></i>
      <span class="link-name">Live Chat</span>
</a>
  </li>

  <li class="dropdown">

<a class="dropdown-toggle" data-toggle="dropdown" href="#">     <i class="uil uil-utensils"></i>
Sessions <span class="caret"></span></a>
<ul class="dropdown-menu">
<li><a href="view_sessions.php">View Sessions</a></li>
          <li><a href="sessions.php">Create New Session</a></li>
</ul>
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








    <div class="container profile_container">


    <div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="trainingplan-sec"> 





        <h1 class="text-center mt-4">All Training Plans</h1>

        <table class="table table-bordered training-table">
            <thead class="thead-dark">
                <tr>
                    <th>Name</th>
                    <th id="column_responsive">Image</th>
                    </tr>
            </thead>
            <tbody>
                <?php foreach ($training_plans as $training_plan): ?>
                <tr>
                    <td><?php echo htmlspecialchars($training_plan['username']); ?></td>
                    <td id="column_responsive">
                        <?php 
                        // Prefix image path if not already prefixed
                        $image_src = htmlspecialchars($training_plan['image']);
                        if (!preg_match('/^images\//', $image_src)) {
                            $image_src = 'images/' . $image_src;
                        }
                        ?>
<img src="<?php 
    $image_src = (!empty($image_src) && file_exists($image_src)) ? 
                $image_src : 
                'images/avatar.png';
    echo htmlspecialchars($image_src); 
?>" alt="User Image" width="100">
</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    </div>
    </div>


<style>
    



@media only screen and (max-width: 450px) {

#column_responsive{display:none}
}

@media only screen and (max-width: 350px) {

#trainingplan-sec h1{font-size:21px}
}

</style>



    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
