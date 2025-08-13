<?php
session_start();
include 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Fetch clients from the users table
$query = "SELECT id, username, image FROM users";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clients</title>
    <link rel="stylesheet" href="css/style.css">

    <!----===== Iconscout CSS ===== -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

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
      <li ><a href="admin_dashboard.php">
      <i class="uil uil-user"></i>
      <span class="link-name">Profile</span>
</a>
  </li>



  <li class="active"><a href="clients.php">
      <i class="uil uil-users-alt"></i>
      <span class="link-name">Clients</span>
</a>
  </li>

      <li class="dropdown">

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
<li><a href="created_plans.php">Training Plans</a></li>
          <li><a href="gym-.php">Create Training Plan</a></li>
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
        <div class="col-xs-12" id="clients_sec"> 
            <h1 class="text-center">Our Clients</h1>
            <br>
            <div class="row">
                <?php 
                $count = 0;
                while ($client = mysqli_fetch_assoc($result)): 
                    // Check and prepend 'images/' if it's not part of the image path
                    $imagePath = $client['image'];
                    if (strpos($imagePath, 'images/') !== 0) {
                        $imagePath = 'images/' . $imagePath;
                    }

                    // Open a new row for every 4 columns
                    if ($count > 0 && $count % 4 == 0) {
                        echo '</div><div class="row">';
                    }
                ?>
                    <div class="col-xs-6 col-md-3 text-center">
                        <div class="thumbnail">
<img src="<?php 
    $imagePath = (!empty($client['image']) && file_exists('images/'.$client['image'])) ? 
                'images/'.$client['image'] : 
                'images/avatar.png';
    echo htmlspecialchars($imagePath); 
?>" class="img-responsive" alt="Client Image" style="height: 200px; object-fit: cover;">

                            <div class="caption">
                                <h5><?php echo htmlspecialchars($client['username']); ?></h5>
                                
                            </div>
                        </div>
                    </div>
                <?php 
                    $count++;
                endwhile; 
                ?>
            </div>
        </div>
    </div>
</div>




<style>
    .profile_container {
        max-width: 100%;
        padding: 20px;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        margin: auto; 
        width: 100%;
  margin-right: 0%;
  float: right;
  padding-left:120px; 
  padding-right:120px
}




@media only screen and (max-width: 340px) {

.card-img-top{height:146px}
}    
</style>

<!-- Use full version of jQuery instead of slim version -->
</body>
</html>
