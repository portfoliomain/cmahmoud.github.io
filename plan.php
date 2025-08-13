<?php
// Ensure session starts before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include necessary files
include 'db.php'; // Include your database connection file

// Check if the database connection is successful
if (!$conn) {
    die("Database connection error: " . mysqli_connect_error());
}

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch saved plans for the user
$query = "SELECT * FROM meal_plans WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Plans</title>
    <!----===== Iconscout CSS ===== -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

    <link rel="stylesheet" href="css/style.css">




    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>


    <style>
        @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&display=swap');
        body { font-family: "Montserrat", sans-serif !important; }
        p { font-family: "Oswald", sans-serif !important; }
        td { font-size: 18px; font-weight: 600; padding: 20px !important; }
        th { text-align: center; }
        .profile_container {
            max-width: 910px;
            margin: auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 80px;
        }
        .profile_container h1 { text-align: center; }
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

      <li class="dropdown active">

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
        <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9" id="plan_sec" style="float:right;"> 




        <h1>Your Meal Plans</h1>
        <table class="table">
            <thead>
                <tr>
                    <th>Plan Name</th>
                    <th id="col_responsive">Creation Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($plan = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($plan['name']); ?></td>
                        <td id="col_responsive"><?php echo htmlspecialchars($plan['created_at']); ?></td>
                        <td>
                            <a href="view_plan.php?id=<?php echo htmlspecialchars($plan['id']); ?>" class="btn btn-info">Open</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>


    </div>


    </div>
        </div>


        <style>
            #plan_sec{right:7%}
            @media only screen and (max-width: 600px) {

            #col_responsive{display:none}
            td {
  font-size: 11px;
  font-weight: 600;
  padding: 16px !important;
}
.btn{
padding: 5px 8px;
  font-size: 12px;
            }
        }
            
        </style>

</body>
</html>
