<?php
// Ensure session starts before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include necessary files
include 'db.php';

if ($_SESSION['role'] !== 'admin') {
    header('Location: login.php');
}

// Fetch the user_id from the session
$user_id = $_SESSION['user_id'];

// Update the link to include the user_id as a query parameter
$link_with_user_id = "http://localhost:81/nutsis/meal_plan.php?id=" . $user_id;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plan_name = $_POST['plan_name'];
    
    // Get selected plan items from JSON input
    $selected_plan = isset($_POST['selected_plan']) ? json_decode($_POST['selected_plan'], true) : [];

    $all_items_data = [];

    // Loop through each selected item to save in the database
    foreach ($selected_plan as $item) {
        $item_name = mysqli_real_escape_string($conn, $item['name']);
        $item_day = mysqli_real_escape_string($conn, $item['day']);
        $item_time = mysqli_real_escape_string($conn, $item['time']);
        $item_weight = mysqli_real_escape_string($conn, $item['weight']);
        $item_quantity = mysqli_real_escape_string($conn, $item['quantity']);
        $item_calories = mysqli_real_escape_string($conn, $item['calories']); // Capture calories input
        $image_url = mysqli_real_escape_string($conn, $item['image']);

        // Add to array
        $item_data = [
            'name' => $item_name,
            'day' => $item_day,
            'time' => $item_time,
            'weight' => $item_weight,
            'quantity' => $item_quantity,
            'calories' => $item_calories, // Include calories
            'image_url' => $image_url
        ];

        $all_items_data[] = $item_data;
    }

    // Convert items data to JSON
    $plan_data_json = json_encode($all_items_data);

    // Insert into database
    $query = "INSERT INTO meal_plans (name, user_id, plan_data) VALUES ('$plan_name', '$user_id', '$plan_data_json')";
    mysqli_query($conn, $query);

    header('Location: plan.php');
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meal Plan</title>
    <!----===== Iconscout CSS ===== -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

    <link rel="stylesheet" href="css/style.css">




    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>


    <!-- Add custom CSS if needed -->
    <style>
         @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&display=swap');

        body{  font-family: "Montserrat", sans-serif!important;}
        p{ font-family: "Oswald", sans-serif!important}

        h1 {
            margin-bottom: 30px;
        }
        h3 {
            margin-top: 20px;
        }
        .plan-section {
            margin-bottom: 20px;
        }
        .item {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            text-align: center;
            margin-bottom: 15px;
            transition: background-color 0.3s;
        }
        .added {
            background-color: #d4edda;
        }

        .item img{max-width: 90%;
            border-radius: 2%;}




            /* animations */ 

@keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-15px);
            }
            60% {
                transform: translateY(-7px);
            }
        }

        .bounce:hover {
            animation: bounce 2s infinite;
        }


        .required::after {
    content: " *"; /* Adds an asterisk after the label */
    color: red;    /* Change color as needed */
}

.plan_name{max-width:30%; margin-bottom:20px}
.profile_container {
            max-width: 100%;
            margin: auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 80px;
            padding-left: 150px;
    padding-right: 150px;
    width: 100%;
    margin-left: 8%;
        }

        input.form-control.weight-input{    margin: auto;
            text-align: center;     width: 97%;
            height: 34px;     margin-bottom: 20px;}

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




<br> 


<div class="container profile_container">
    
    
<!-- Floating Custom Item Button -->
<div id="custom-item-float-btn">
  <div class="float-btn-content" onclick="scrollToCustomItem()">
    <i class="uil uil-plus-circle"></i>
  </div>
</div>



<style>
    /* Floating Custom Item Button Styles */
#custom-item-float-btn {
  position: fixed;
  left: 20px;
  top: 20%;
  transform: translateY(-50%);
  z-index: 1000;
  opacity: 0.8;
}

.float-btn-content {
  background: #1a3e72;
  color: white;
  padding: 12px 15px;
  border-radius: 30px;
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  box-shadow: 0 4px 8px rgba(0,0,0,0.2);
  transition: all 0.3s ease;
}

.float-btn-content:hover {
  background: #0d2b57;
  transform: scale(1.05);
}

.float-btn-content i {
  font-size: 20px;
}

.float-btn-content span {
  font-weight: 500;
  font-family: "Montserrat", sans-serif;
}

/* Hide on mobile */
@media (max-width: 768px) {
  #custom-item-float-btn {
    display: none;
  }
}
</style>
    
    
    
<script>
    // Scroll to custom item function
function scrollToCustomItem() {
  const customItem = document.getElementById('custom-item-col');
  if (customItem) {
    customItem.scrollIntoView({
      behavior: 'smooth',
      block: 'start'
    });
    
    // Highlight animation
    customItem.style.animation = 'highlight 1s';
    setTimeout(() => {
      customItem.style.animation = '';
    }, 1000);
  }
}

// Add highlight animation to your CSS if not present
/*
@keyframes highlight {
  0% { box-shadow: 0 0 0 0 rgba(26, 62, 114, 0.4); }
  50% { box-shadow: 0 0 0 10px rgba(26, 62, 114, 0); }
  100% { box-shadow: 0 0 0 0 rgba(26, 62, 114, 0); }
}
*/
</script>
    
    
<div class="row"> 
<div class="col-sm-9" id="mealplan_sec" style="float:right;"> 


       


    <h1>Create Meal Plan</h1>
    
    <!-- Form start -->
    <form method="POST" id="mealPlanForm">
        <div class="mb-3" id="plan_name">
        <label for="plan_name" class="form-label required">Plan Name</label>
            <input type="text" name="plan_name" class="form-control plan_name" id="plan_name" placeholder="Enter plan name" required>
        </div>

        <!-- Hidden field for selected items -->
        <input type="hidden" name="selected_plan" id="selected_plan_input">




        <div class="plan-section">

            <h3 class="section_heading">Vegetables</h3>
            <div class="row">
                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Potato for Frying - بطاطس للقلي">
                        <img src="https://cdn.mafrservices.com/sys-master-root/hb2/h51/35139573841950/157967_main.jpg?im=Resize=400" alt="Artichoke">
                        <p>Potato for Frying - بطاطس للقلي</p>

                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                        <br>

<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <br>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Arugula">
                        <img src="https://thefreshandnatural.com/wp-content/uploads/2020/05/ROUCKET-BUNCH.jpg" alt="Arugula">
                        <p>Arugula - الجرجير</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                        <br>

<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <br>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>



                <div class="col-md-3 col-sm-12" id="item-col">
                    <div class="item" data-name="Asparagus">
                        <img src="https://cdn.mafrservices.com/sys-master-root/h7c/heb/35139576823838/32762_main.jpg?im=Resize=400" alt="Red Onions">
                        <p>Red Onions - احمر بصل</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                        <br>

<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <br>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>



                <div class="col-md-3 col-sm-12" id="item-col">
                    <div class="item" data-name="Beetroot">
                        <img src="https://images.unsplash.com/photo-1587486912758-4367d2015d6c?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YmVldHJvb3QlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D
" alt="Beetroot">
                        <p>Beetroot - الشمندر</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                        <br>

<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <br>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>




                                <!-- row 2 vegetables -->
                                <div class="col-md-3 col-sm-124" id="item-col">
                    <div class="item" data-name="Bell Pepper">
                        <img src="https://images.unsplash.com/photo-1572721794563-b799a41226ac?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8YmVsbCUyMHBlcHBlciUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Bell Pepper">
                        <p>Bell Pepper - الفلفل الحلو</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                        <br>

<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <br>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-12" id="item-col">
                    <div class="item" data-name="Bok Choy">
                        <img src="https://cdn.mafrservices.com/sys-master-root/h48/hc2/35139577151518/32613_main.jpg?im=Resize=400" alt="فلفل اصفر">
                        <p>Yellow Bell Pepper - فلفل اصفر</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                        <br>

<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <br>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-12" id="item-col">
                    <div class="item" data-name="Broccoli">
                        <img src="https://images.unsplash.com/photo-1459411621453-7b03977f4bfc?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8YnJvY2NvbGklMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D" alt="Broccoli">
                        <p>Broccoli - البروكلي</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                        <br>

<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <br>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-12" id="item-col">
                    <div class="item" data-name="Brussels Sprouts">
                        <img src="https://cdn.mafrservices.com/sys-master-root/h07/hf0/10197368897566/32621_1.jpg?im=Resize=400" alt="Green Chili Pepper">
                        <p>Green Chili Pepper - فلفل اخضر حار</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                        <br>

<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <br>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                                                           <!-- row 3 vegetables -->
     



                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Cabbage">
                    <img src="https://images.unsplash.com/photo-1486328228599-85db4443971f?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Y2FiYmFnZSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Cabbage">

                    <p>Cabbage - الكرُنب</p>
                    <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                        <br>

<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Carrot">
                        <img src="https://images.unsplash.com/photo-1445282768818-728615cc910a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Y2Fycm90JTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Carrot" width="100">
                        <p>Carrot - الجزر</p>

                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                        <br>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Cauliflower">
                        <img src="https://images.unsplash.com/photo-1510627498534-cf7e9002facc?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Y2F1bGlmbG93ZXIlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D" alt="Carrot" >
                        <p>Cauliflower -القرنبيط</p>

                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                        <br>
                    
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Celery">
                        <img src="https://images.unsplash.com/photo-1580391564590-aeca65c5e2d3?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8Y2VsZXJ5JTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Celery">
                        <p>Celery-  الكرفس</p>

                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                        <br>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                                                           <!-- row 4 vegetables -->

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Chard">
                        <img src="https://cdn.mafrservices.com/sys-master-root/hd3/heb/35139576856606/32614_main.jpg?im=Resize=400" alt="Green Bell Pepper">
                       
                        <p>Green Bell Pepper - فلفل اخضر</p>

                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                        <br>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Chicory">
                        <img src="https://cdn.mafrservices.com/sys-master-root/h63/h07/10197366243358/32652_1.jpg?im=Resize=400" alt="Balady Bell Peppers">
                        <p>Balady Bell Peppers - فلفل رومي بلدي</p>

                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                        <br>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Collard Greens">
                        <img src="https://images.unsplash.com/photo-1504945005722-33670dcaf685?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Y29sbGFyZCUyMGdyZWVucyUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Collard Greens">
                        <p>Collard Greens - الفجل</p>

                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                        <br>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Corn">
                        <img src="https://images.unsplash.com/photo-1529358183242-45c61f3e1628?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Y29ybiUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Corn">
                        <p>Corn - الذرة</p>

                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                        <br>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                                                 
                
                                                <!-- row 4 vegetables -->
                                

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Cucumber">
                        <img src="https://images.unsplash.com/photo-1531170887152-6b21ba4ce8ae?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Y3VjdW1iZXIlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D" alt="Cucumber">
                        <p>Cucumber - الخيار</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>





                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Eggplant">
                        <img src="https://images.unsplash.com/photo-1528825950832-560a4a11473a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8ZWdncGxhbnQlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D" alt="Eggplant">
                        <p>Eggplant - الباذنجان</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Garlic">
                        <img src="https://images.unsplash.com/photo-1501420193726-1f65acd36cda?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Z2FybGljJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Garlic">
                        <p>Garlic - الثوم</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                    </div>


                                                <!-- row 5 vegetables -->

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Ginger">
                        <img src="https://images.unsplash.com/photo-1599940859674-a7fef05b94ae?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Z2luZ2VyJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Ginger">
                        <p>Ginger - الزنجبيل</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
      
                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Green Beans">
                        <img src="https://images.unsplash.com/photo-1531857475897-48f2102b7566?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Z3JlZW4lMjBiZWFucyUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Green Beans">
                        <p>Green Beans - الفاصوليا الخضراء</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
      



                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Kohlrabi">
                        <img src="https://images.unsplash.com/photo-1637426456082-e0b7c02daec5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTV8fGtvaGxyYWJpJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Kohlrabi">
                        <p>Kohlrabi - اللفت </p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>




                                                <!-- row 6 vegetables -->

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Lettuce">
                        <img src="https://images.unsplash.com/photo-1589469224608-c84d02c71b94?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTN8fGxldHR1Y2UlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D" alt="Lettuce">
                        <p>Lettuce - الخس</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Mushrooms">
                        <img src="https://images.unsplash.com/photo-1504545102780-26774c1bb073?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8bXVzaHJvb21zJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Mushrooms">
                        <p>Mushrooms - المشروم</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Okra">
                        <img src="https://images.unsplash.com/photo-1596119414117-b68577440d99?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8b2tyYSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Okra">
                        <p>Okra - البامية</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>



                                                <!-- row 7 vegetables -->
                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Onion">
                        <img src="https://images.unsplash.com/photo-1585849834908-3481231155e8?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8b25pb24lMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D" alt="Onion">
                        <p>Onion - البصل</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Parsnip">
                        <img src="https://images.unsplash.com/photo-1689585190611-2c5934aa6e97?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8cGFyc25pcCUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Parsnip">
                        <p>Parsnip - فجل ابيض</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Potato">
                        <img src="https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8cG90YXRvJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Potato">
                        <p>Potato - البطاطا</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Pumpkin">
                        <img src="https://cdn.mafrservices.com/sys-master-root/h52/h11/9294199554078/32591_1.jpg?im=Resize=400" alt="Red Beets">
                        <p>Red Beets - بنجر احمر</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>




                                                <!-- row 8 vegetables -->


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Spinach">
                        <img src="https://images.unsplash.com/photo-1576045057995-568f588f82fb?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8c3BpbmFjaCUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Spinach">
                        <p>Spinach - السبانخ</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Tomato">
                        <img src="https://images.unsplash.com/photo-1517666005606-69dea9b54865?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8dG9tYXRvJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Tomato">
                        <p>Tomato - الطماطم
                        </p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
                                                <!-- row 9 vegetables -->


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Zucchini">
                        <img src="https://images.unsplash.com/photo-1691480291894-75229c2bfd44?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8enVjY2hpbmklMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D" alt="Zucchini">
                        <p>Zucchini - الكوسة</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
                <div class="col-md-3 col-sm-4" id="item-col">
                <div class="item" data-name="Zucchini">
                        <img src="https://cdn.mafrservices.com/sys-master-root/h3b/h28/9342411440158/32642_main.jpg?im=Resize=400" alt="Spring Onion">
                        <p>Spring Onion - كراث</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>

                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                </div>

                </div>



                                                <!-- row 1 Fruits -->
                                <h3 class="section_heading"> Fruits </h3> 

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Strawberry">
                        <img src="https://images.unsplash.com/photo-1686370641627-b024e0562d6e?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8c3RyYXdiZXJyeSUyMGZydWl0fGVufDB8fDB8fHwy" alt="Strawberry">
                        <p>Strawberry - الفراولة </p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Banana">
                        <img src="https://images.unsplash.com/photo-1528825871115-3581a5387919?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8YmFuYW5hJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="Banana">
                        <p>Banana - الموز</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Apple">
                        <img src="https://images.unsplash.com/photo-1688023665981-a00957459e0d?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTV8fGFwcGxlJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="Apple">
                        <p>Apple - التفاح</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Lemon">
                        <img src="https://images.unsplash.com/photo-1519625149185-7626ff3a86bf?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8bGVtb24lMjBmcnVpdHxlbnwwfHwwfHx8Mg%3D%3D" alt="Lemon">
                        <p>Lemon - الليمون</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                                                <!-- row 2 Fruits -->

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Fig">
                        <img src="https://images.unsplash.com/photo-1571337547740-a56ef4b5aa05?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8ZmlnJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="Fig">
                        <p>Fig - التين </p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Orange">
                        <img src="https://images.unsplash.com/photo-1643996317182-5b01f9725953?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8b3JhbmdlJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="Orange">
                        <p>Orange - البرتقال</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Hass Avocado">
                        <img src="https://images.unsplash.com/photo-1526318472351-c75fcf070305?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTR8fGhhc3MlMjBhdm9jYWRvJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="Hass Avocado">
                        <p> Avocado - الأفوكادو</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Peach">
                        <img src="https://images.unsplash.com/photo-1627523363384-ac19030e7158?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8cGVhY2glMjBmcnVpdHxlbnwwfHwwfHx8Mg%3D%3D" alt="Peach">
                        <p>Peach - الخوخ</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>



                                                <!-- row 3 Fruits -->


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Pineapple">
                        <img src="https://images.unsplash.com/photo-1715896809746-8644dbf797f9?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8cGluZWFwcGxlJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="Pineapple">
                        <p>Pineapple - الأناناس</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Watermelon">
                        <img src="https://images.unsplash.com/photo-1589984662646-e7b2e4962f18?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8d2F0ZXJtZWxvbiUyMGZydWl0fGVufDB8fDB8fHwy" alt="Watermelon">
                        <p>Watermelon - البطيخ</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Hazelnut">
                        <img src="https://images.unsplash.com/photo-1635843130314-c0b5cc832b79?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8aGF6ZWxudXQlMjBmcnVpdHxlbnwwfHwwfHx8Mg%3D%3D" alt="Hazelnut">
                        <p>Hazelnut - البندق </p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>



                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Berry">
                        <img src="https://images.unsplash.com/photo-1723110568072-b6d53460e5d8?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8YmVycnklMjBmcnVpdHxlbnwwfHwwfHx8Mg%3D%3D" alt="Berry">
                        <p>Berry - التوت</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                </div>


                                                <!-- row 4 Fruits -->

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Guava">
                        <img src="https://images.unsplash.com/photo-1689996647099-a7a0b67fd2f6?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8Z3VhdmElMjBmcnVpdHxlbnwwfHwwfHx8Mg%3D%3D" alt="Guava">
                        <p>Guava - الجوافة</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Olive">
                        <img src="https://images.unsplash.com/photo-1511861637852-61a9afdf3a26?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8b2xpdmUlMjBmcnVpdHxlbnwwfHwwfHx8Mg%3D%3D" alt="Olive">
                        <p>Olive - الزيتون</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Pear">
                        <img src="https://images.unsplash.com/photo-1601876819102-99560f772713?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTR8fHBlYXIlMjBmcnVpdHxlbnwwfHwwfHx8Mg%3D%3D" alt="Pear">
                        <p>Pear - كمثري</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Apricot">
                        <img src="https://images.unsplash.com/photo-1686172203236-e90399fcc1cc?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8YXByaWNvdCUyMGZydWl0fGVufDB8fDB8fHwy" alt="Apricot">
                        <p>Apricot - مشمش</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                                                <!-- row 5 Fruits -->

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Mango">
                        <img src="https://images.unsplash.com/photo-1620878439719-0348b19e4d5a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTF8fG1hbmdvJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="Mango">
                        <p>Mango - مانجا</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Pomegranate">
                        <img src="https://images.unsplash.com/photo-1617460179348-023bbee0b8b5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8cG9tZWdyYW5hdGUlMjBmcnVpdHxlbnwwfHwwfHx8Mg%3D%3D" alt="Pomegranate">
                        <p>Pomegranate - رمان</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Persimmon">
                        <img src="https://images.unsplash.com/photo-1604872831875-26cba17467a8?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8cGVyc2ltbW9uJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="Persimmon">
                        <p>Persimmon - الكاكا</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                                                <!-- row 6 Fruits -->

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="kiwi">
                        <img src="https://images.unsplash.com/photo-1699029330848-335e7e2c073f?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8a2l3aSUyMGZydWl0fGVufDB8fDB8fHwy" alt="kiwi">
                        <p>kiwi - الكيوي</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="grapes">
                        <img src="https://images.unsplash.com/photo-1615485925763-86786288908a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8cmFpc2luJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="grapes">
                        <p>grapes - العنب</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="black grapes">
                        <img src="https://images.unsplash.com/photo-1423483641154-5411ec9c0ddf?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8cmFpc2luJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="black grapes">
                        <p>black grapes - العنب السوداء</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="black grapes">
                        <img src="https://cdn.mafrservices.com/sys-master-root/ha6/hcd/31332707237918/155938_main.jpg?im=Resize=400" alt="Golden Apple">
                        <p>Golden Apple - تفاح اصفر </p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
                                
                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="black grapes">
                        <img src="https://cdn.mafrservices.com/sys-master-root/h39/h52/61762496593950/626474_main.jpg?im=Resize=400" alt="Dates">
                        <p>Dates - تمر </p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>



                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="black grapes">
                        <img src="https://cdn.mafrservices.com/sys-master-root/h62/hcb/14569482453022/32550_main.jpg?im=Resize=400" alt="Melon">
                        <p>Melon - شمام </p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="black grapes">
                        <img src="https://cdn.mafrservices.com/sys-master-root/hbf/h0d/35139574530078/32501_main.jpg?im=Resize=400" alt="plum">
                        <p>Plum - برقوق </p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                            </div>




                                                           <!-- row 1 Proteins -->
                            <h3 class="section_heading"> proteins </h3>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Chicken Breast">
                        <img src="https://images.unsplash.com/photo-1667819576336-e78d61b5f2e2?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Y2hpY2tlbiUyMGJyZWFzdCUyMHByb3RlaW58ZW58MHx8MHx8fDI%3D" alt="Chicken Breast">
                        <p>Chicken Breast - صدر دجاج</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Salmon">
                        <img src="images/salmon.jpg" alt="Salmon">
                        <p>Salmon - سالمون</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>



                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Tuna">
                        <img src="images/tuna.jpg" alt="Tuna">
                        <p>Tuna - تونة</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>




                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Shrimp">
                        <img src="https://images.unsplash.com/photo-1578069744397-2f3942a02a7b?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fHNocmltcCUyMHByb3RlaW58ZW58MHx8MHx8fDI%3D" alt="Shrimp">
                        <p>Shrimp - الجمبري</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                                                                           <!-- row 2 Proteins -->

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Eggs">
                        <img src="https://images.unsplash.com/photo-1708319789534-88bde042833d?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTN8fGVnZ3MlMjBwcm90ZWlufGVufDB8fDB8fHwy" alt="Eggs">
                        <p>Eggs - البيض</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Egg Whites">
                        <img src="https://images.unsplash.com/photo-1713176679386-fc0ad35e56f8?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTd8fGVnZ3MlMjBwcm90ZWlufGVufDB8fDB8fHwy" alt="Egg Whites">
                        <p>Egg Whites - البيض الابيض</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Beef (lean cuts)">
                        <img src="https://images.unsplash.com/photo-1695683948382-868cd8d516fe?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTR8fGJlZWYlMjAobGVhbiUyMGN1dHMpJTIwcHJvdGVpbnxlbnwwfHwwfHx8Mg%3D%3D" alt="Beef (lean cuts)">
                        <p>Beef (lean cuts) - لحم بقر - خالي من الدهن</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Cottage Cheese">
                        <img src="images/cheese.jpg" alt="Cottage Cheese">
                        <p>Cottage Cheese - الجبن القريش</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
                                                                        
                
                                                <!-- row 3 Proteins -->

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Greek Yogurt">
                        <img src="https://images.unsplash.com/photo-1571212515416-fef01fc43637?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fGdyZWVrJTIweW9ndXJ0fGVufDB8fDB8fHwy" alt="Greek Yogurt">
                        <p>Greek Yogurt - زبادي يوناني</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Skim Milk">
                        <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8c2tpbSUyMG1pbGslMjBwcm90ZWlufGVufDB8fDB8fHwy" alt="Skim Milk">
                        <p>Skim Milk - حليب خالي الدسم</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>



                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Whey Protein Powder">
                        <img src="https://images.unsplash.com/photo-1693996046506-b6571eaa8259?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8d2hleSUyMHByb3RlaW4lMjBwb3dkZXIlMjBwcm90ZWlufGVufDB8fDB8fHwy" alt="Whey Protein Powder">
                        <p>Whey Protein Powder - واي بروتين</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>



                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Lentils">
                        <img src="images/lentils.jpg" alt="Lentils">
                        <p>Lentils - عدس</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                                                <!-- row 4 Proteins -->

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Chickpeas">
                        <img src="https://images.unsplash.com/photo-1600841909485-03146c24b014?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8Y2hpY2twZWFzJTIwcHJvdGVpbnxlbnwwfHwwfHx8Mg%3D%3D" alt="Chickpeas">
                        <p>Chickpeas - حمص</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
        

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Almonds">
                        <img src="https://images.unsplash.com/photo-1622296620653-6f431117c62d?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YWxtb25kcyUyMHByb3RlaW58ZW58MHx8MHx8fDI%3D" alt="Almonds">
                        <p>Almonds - لوز </p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Walnuts">
                        <img src="images/walnuts.jpg" alt="Walnuts">
                        <p>Walnuts - جوز</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Peanuts">
                        <img src="https://images.unsplash.com/photo-1635843122601-f09e510f17f7?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8cGVhbnV0cyUyMHByb3RlaW58ZW58MHx8MHx8fDI%3D" alt="Peanuts">
                        <p>Peanuts - فول سوداني</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>



                                                <!-- row 5 Proteins -->

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="BroPeanut Butterccoli">
                        <img src="https://images.unsplash.com/photo-1624684244440-1130c3b65783?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8cGVhbnV0JTIwYnV0dGVyfGVufDB8fDB8fHwy" alt="Peanut Butter">
                        <p>Peanut Butter - زبدة فول سوداني</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Almond Butter">
                        <img src="images/almondButter.jpg" alt="Almond Butter">
                        <p>Almond Butter - زبدة اللوز</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Hazelnuts">
                        <img src="images/hazelnuts.jpg" alt="Hazelnuts">
                        <p>Hazelnuts - بندق </p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Cashews">
                        <img src="images/cashews.jpg" alt="cashews">
                        <p>Cashews - كاجو</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
                </div>


            
                                                           <!-- row 1 Dairy -->
                                                           <h3 class="section_heading"> Dairy </h3>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Milk">
                        <img src="images/milk.jpg" alt="Milk">
                        <p>Milk - لبن</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Cheese">
                        <img src="images/chees.jpg" alt="Cheese">
                        <p>Cheese - جبنة رومي</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Yogurt">
                        <img src="images/Yogurt.jpg" alt="Yogurt">
                        <p>Yogurt - زبادي</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>


                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Butter">
                        <img src="images/Butter.jpg" alt="Butter">
                        <p>Butter - زبدة</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>



                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Cream">
                        <img src="images/cream.jpg" alt="Cream">
                        <p>Cream - كريم</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
                
                
                                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="rise">
                        <img src="images/rise.jpg" alt="rise">
                        <p>rice - أرز</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>




                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Potato">
                        <img src="images/potato.jpg" alt="potato">
                        <p>Potato - بطاطا</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>



                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Oats">
                        <img src="images/oats.jpg" alt="Oats">
                        <p>Oats - شوفان</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>

                
                


             
             
             
             
             
             
             
             
             
                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="Cerelac">
                        <img src="images/cerelac.jpg" alt="Cerelac">
                        <p>Cerelac - سيريلاك</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>
                
                
                                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="toast">
                        <img src="images/toast.jpg" alt="toast">
                        <p>Toast - توست اسمر</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>




                <div class="col-md-3 col-sm-4" id="item-col">
                    <div class="item" data-name="cake">
                        <img src="images/cake.jpg" alt="cake">
                        <p> rice cake - رايس كيك</p>
                        <select name="day" class="form-select">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
<select name="time" class="form-select">
    <option value="breakfast">Breakfast</option>
    <option value="Pre-breakfast">Pre-breakfast</option>
    <option value="Lunch">Lunch</option>
    <option value="Dinner">Dinner</option>
    <option value="Snack">Snack</option>
    <option value="Pre-workout">Pre-workout</option>
    <option value="Post-workout">Post-workout</option>
</select>
                        <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
                    </div>
                </div>



<div class="col-md-3 col-sm-4" id="custom-item-col">
  <div class="item" id="custom-food-item">
    <h3>Add Custom Food Item</h3>
    
<div class="form-group">
  <label>Food Name:</label>
  <input type="text" id="customFoodName" class="form-control" placeholder="Enter food name">
  <div id="calorieInfo" style="margin-top: 5px; font-size: 14px;"></div>
</div>

<script>
document.getElementById('customFoodName').addEventListener('blur', async function() {
    const foodName = this.value.trim();
    if (!foodName) return;
    
    const calorieInfo = document.getElementById('calorieInfo');
    calorieInfo.textContent = "Fetching calorie data...";
    
    try {
        // Using Edamam Nutrition API (free tier available)
        const response = await fetch(`https://api.edamam.com/api/nutrition-data?app_id=YOUR_APP_ID&app_key=YOUR_APP_KEY&ingr=${encodeURIComponent(foodName)}`);
        const data = await response.json();
        
        if (data.calories) {
            const caloriesPer100g = Math.round(data.calories / (data.totalWeight / 100));
            calorieInfo.innerHTML = `Calories per 100g: <strong>${caloriesPer100g || 'N/A'}</strong>`;
            
            // Auto-calculate when weight is entered
            document.querySelector('#custom-food-item input[name="weight"]')?.addEventListener('input', function() {
                const weight = parseFloat(this.value) || 0;
                const caloriesInput = document.querySelector('#custom-food-item input[name="calories"]');
                if (caloriesInput && caloriesPer100g) {
                    caloriesInput.value = Math.round((weight * caloriesPer100g) / 100);
                }
            });
        } else {
            calorieInfo.textContent = "Calorie data not found";
        }
    } catch (error) {
        console.error("Error fetching calories:", error);
        calorieInfo.textContent = "Error fetching calorie data";
    }
});
</script>
    
    <div class="form-group">
      <label>Search Image:</label>
      <input type="text" id="searchInput" class="form-control" placeholder="مثال: دجاج or chicken">
      <button type="button" class="btn btn-primary" onclick="searchImages(event)" style="margin-top: 10px;">Search Images</button>
    </div>

    <div id="results" class="image-results"></div>
    
    <div class="form-group">
      <label>Selected Image:</label>
      <div id="selectedContainer" class="selected-image"></div>
    </div>
    
    <!-- Only one set of inputs now -->

    <select name="day" class="form-select">
      <?php for ($i = 1; $i <= 10; $i++) { ?>
        <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
      <?php } ?>
    </select>
    
    <select name="time" class="form-select">
      <option value="breakfast">Breakfast</option>
      <option value="Pre-breakfast">Pre-breakfast</option>
      <option value="Lunch">Lunch</option>
      <option value="Dinner">Dinner</option>
      <option value="Snack">Snack</option>
      <option value="Pre-workout">Pre-workout</option>
      <option value="Post-workout">Post-workout</option>
    </select>
    
    <button type="button" class="btn btn-success addToPlanBtn" style="margin-top: 15px;">Add Custom Item to Plan</button>
  </div>
</div>

<script>
const selectedMealItems = [];
const USDA_API_KEY = '66J3aNq3qFEwsA5MI0HJigjuqVELnb63W3C8qD6F';

async function fetchCaloriesFromUSDA(foodName) {
    try {
        const response = await fetch(
            `https://api.nal.usda.gov/fdc/v1/foods/search?query=${encodeURIComponent(foodName)}&api_key=${USDA_API_KEY}`
        );
        const data = await response.json();
        if (!data.foods || data.foods.length === 0) return null;
        const food = data.foods[0];
        const caloriesInfo = food.foodNutrients.find(n => n.nutrientName === 'Energy');
        return caloriesInfo ? Math.round(caloriesInfo.value) : null;
    } catch (error) {
        console.error("Calorie API error:", error);
        return null;
    }
}

document.addEventListener('DOMContentLoaded', async function() {
    // 1. PROCESS REGULAR ITEMS
    const regularItems = document.querySelectorAll('.item:not(#custom-food-item)');
    
    for (const item of regularItems) {
        const foodName = item.getAttribute('data-name');
        const calories = await fetchCaloriesFromUSDA(foodName);
        
        const calorieDisplay = document.createElement('div');
        calorieDisplay.className = 'calorie-display';
        calorieDisplay.innerHTML = `<small>Calories per 100g: <strong>${calories || 'N/A'}</strong></small>`;
        
        const calorieInput = item.querySelector('input[name="calories"]');
        if (calorieInput) {
            calorieInput.before(calorieDisplay);
        }

        // Replace weight input with weight/volume inputs
        const weightInput = item.querySelector('input[name="weight"]');
        if (weightInput) {
            weightInput.parentNode.innerHTML = `
                <label>Weight/Volume:</label>
                <div style="display: flex; gap: 10px; margin-top: 5px;">
                    <input type="number" name="weight" class="form-control weight-input" placeholder="Weight (g)" style="flex: 1;">
                    <input type="number" name="volume" class="form-control volume-input" placeholder="Volume (ml)" style="flex: 1;">
                </div>
                <div style="margin-top: 5px;">
                    <small>Enter either weight or volume</small>
                </div>
            `;
        }

        const weightInputNew = item.querySelector('input[name="weight"]');
        if (weightInputNew && calorieInput && calories) {
            weightInputNew.addEventListener('input', function() {
                const weight = parseFloat(this.value);
                if (weight) {
                    calorieInput.value = Math.round((weight * calories) / 100);
                }
            });
        }
    }

    // 2. PROCESS CUSTOM ITEMS
    const customFoodNameInput = document.getElementById('customFoodName');
    const customItemDiv = document.getElementById('custom-food-item');
    
    // Add calorie display for custom item
    const customCalorieDisplay = document.createElement('div');
    customCalorieDisplay.className = 'calorie-display';
    customCalorieDisplay.id = 'custom-calorie-display';
    customFoodNameInput.parentNode.insertBefore(customCalorieDisplay, customFoodNameInput.nextSibling);
    
    // Add weight/volume and calories inputs
    const inputsDiv = document.createElement('div');
    inputsDiv.innerHTML = `
        <label>Weight/Volume:</label>
        <div style="display: flex; gap: 10px; margin-top: 5px;">
            <input type="number" name="weight" class="form-control weight-input" placeholder="Weight (g)" style="flex: 1;">
            <input type="number" name="volume" class="form-control volume-input" placeholder="Volume (ml)" style="flex: 1;">
        </div>
        <div style="margin-top: 5px;">
            <small>Enter either weight or volume</small>
        </div>
        <div style="margin-top: 15px;">
            <label>Calories:</label>
            <input type="number" name="calories" class="form-control calories-input" placeholder="Calories will auto-calculate">
        </div>
    `;
    customItemDiv.querySelector('.form-group').after(inputsDiv);

    // Fetch calories for custom items
    customFoodNameInput.addEventListener('blur', async function() {
        const foodName = this.value.trim();
        if (!foodName) return;
        
        customCalorieDisplay.textContent = "Fetching calorie data...";
        
        try {
            const calories = await fetchCaloriesFromUSDA(foodName);
            
            if (calories) {
                customCalorieDisplay.innerHTML = `<small>Calories per 100g: <strong>${calories}</strong></small>`;
                
                const weightInput = customItemDiv.querySelector('input[name="weight"]');
                const calorieInput = customItemDiv.querySelector('input[name="calories"]');
                
                weightInput.addEventListener('input', function() {
                    const weight = parseFloat(this.value) || 0;
                    if (calorieInput && calories) {
                        calorieInput.value = Math.round((weight * calories) / 100);
                    }
                });
            } else {
                customCalorieDisplay.textContent = "Calorie data not found";
            }
        } catch (error) {
            console.error("Error fetching calories:", error);
            customCalorieDisplay.textContent = "Error fetching calorie data";
        }
    });

    // 3. ITEM SELECTION HANDLER
    document.querySelectorAll('.addToPlanBtn').forEach(button => {
        button.addEventListener('click', function() {
            const itemDiv = this.closest('.item');
            const itemName = itemDiv.getAttribute('data-name') || 
                           (itemDiv.id === 'custom-food-item' ? document.getElementById('customFoodName').value : '');
            const day = itemDiv.querySelector('select[name="day"]').value;
            const time = itemDiv.querySelector('select[name="time"]').value;
            const weight = itemDiv.querySelector('input[name="weight"]')?.value || '0';
            const volume = itemDiv.querySelector('input[name="volume"]')?.value || '0';
            const quantity = itemDiv.querySelector('input[name="quantity"]')?.value || '1';
            const calories = itemDiv.querySelector('input[name="calories"]')?.value || '0';
            const image = itemDiv.querySelector('img')?.src || 
                          (itemDiv.id === 'custom-food-item' ? document.getElementById('selectedContainer').querySelector('img')?.src : '');
            
            const mealId = `${itemName}-${day}-${time}`;

            if (itemDiv.classList.contains('added')) {
                // Remove from selected items
                selectedMealItems = selectedMealItems.filter(item => 
                    `${item.name}-${item.day}-${item.time}` !== mealId
                );
                
                itemDiv.classList.remove('added');
                this.textContent = itemDiv.id === 'custom-food-item' ? 'Add Custom Item to Plan' : 'Add to Plan';
                this.style.backgroundColor = '#1a3e72';
            } else {
                // Add to selected items
                selectedMealItems.push({ 
                    name: itemName, 
                    day, 
                    time, 
                    weight, 
                    volume, 
                    quantity, 
                    calories, 
                    image 
                });
                
                itemDiv.classList.add('added');
                this.textContent = 'Added';
                this.style.backgroundColor = '#e74c3c';
            }
        });
    });

    // 4. FORM SUBMISSION
    document.getElementById('mealPlanForm').addEventListener('submit', function(e) {
        e.preventDefault();
        document.getElementById('selected_plan_input').value = JSON.stringify(selectedMealItems);
        this.submit();
    });
});

function scrollToCustomItem() {
    const customItem = document.getElementById('custom-item-col');
    if (customItem) {
        customItem.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

function selectImage(src) {
    const selectedContainer = document.getElementById('selectedContainer');
    selectedContainer.innerHTML = "";
    const image = document.createElement('img');
    image.src = src;
    selectedContainer.appendChild(image);
}

function searchImages(event) {
    event.preventDefault();
    event.stopPropagation();

    const query = document.getElementById('searchInput').value.trim();
    if (!query) return;

    const container = document.getElementById('results');
    container.innerHTML = "<div class='loading'>Loading images...</div>";

    fetch(`proxy.php?q=${encodeURIComponent(query)}`)
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = `<div class="error">${data.error}</div>`;
                return;
            }
            container.innerHTML = "";
            data.results.forEach(src => {
                const img = document.createElement('img');
                img.src = src;
                img.onclick = (e) => {
                    e.preventDefault();
                    selectImage(src);
                };
                container.appendChild(img);
            });
        })
        .catch(err => {
            container.innerHTML = "<div class='error'>Failed to load images</div>";
            console.error("Image search error:", err);
        });
}
</script>


<style>
  /* CALORIE INPUT STATES */
  .calorie-status {
    font-size: 12px;
    margin-left: 5px;
    vertical-align: middle;
  }
  
  input[placeholder^="Enter weight"] {
    width: 70%;
    display: inline-block;
  }
  
  @keyframes highlight {
    0% { box-shadow: 0 0 0 0 rgba(26, 62, 114, 0.4); }
    50% { box-shadow: 0 0 0 10px rgba(26, 62, 114, 0); }
    100% { box-shadow: 0 0 0 0 rgba(26, 62, 114, 0); }
  }

  #custom-item-col .item {
    padding: 20px;
    background-color: #f8f9fa;
    border: 2px dashed #1a3e72;
  }
  
  #custom-item-col .form-group {
    margin-bottom: 15px;
  }
  
  #custom-item-col .image-results {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin: 15px 0;
    max-height: 300px;
    overflow-y: auto;
  }
  
  #custom-item-col .image-results img {
    height: 80px;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.3s;
  }
  
  #custom-item-col .image-results img:hover {
    border-color: #1a3e72;
    transform: scale(1.05);
  }
  
  #custom-item-col .selected-image img {
    max-width: 100%;
    max-height: 150px;
    margin-top: 10px;
    border: 2px solid #1a3e72;
    border-radius: 5px;
  }
  
  #custom-item-col .loading, 
  #custom-item-col .error {
    padding: 10px;
    text-align: center;
    color: #666;
  }
  
  #custom-item-col .error {
    color: #dc3545;
  }
</style>






                </div>

                
                
                </div>
             
                             </div>

             
             
             
             

<br> <br>
        <div>
            <button type="submit" class="btn btn-primary" id="save_btn">Save Meal Plan</button>
        </div>
    </form>










    </div> 

</div>
    <style>
#item-col p{        font-size: 20px;
    margin-top: 17px;
    font-weight: 600;
}

select.form-select{width: 74%;
    padding: 5px;
    margin-bottom: 16px;}
.item img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 5%;
        }
        .section_heading{    text-align: center;
    margin-top: 20px;
    margin-bottom: 30px;
    font-size: 32px;
    font-weight: 600;}

    #save_btn{
    margin: auto;
    text-align: center;
    justify-content: center;
    display: table;
    padding: 17px;
    font-weight: 600;
    font-size: 20px;}


    label.form-label {
    margin-top: 14px;
}


#mealplan_sec{right: 8%; width:100%}

@media only screen and (max-width: 700px) {

.plan_name {
    max-width: 50%;}

}

@media only screen and (max-width: 500px) {

#mealplan_sec h1{font-size:22px}

.plan_name {
    max-width: 70%;}

}

@media only screen and (max-width: 520px) {

#item-col {
  width: 300px;
  right: 23px;}
}

@media only screen and (max-width: 430px) {

#item-col {
  width: 300px;
  right: 65px;}
}

@media only screen and (max-width: 380px) {

#item-col {
  right: 103px;}
}


@media only screen and (max-width: 340px) {

.section_heading{margin-left: -30px; font-size: 21px;}
}


@media only screen and (max-width: 350px) {

#item-col {
  right: 80px; width:230px}
  .section_heading {
  margin-left: -60px;
}
}



@media only screen and (max-width: 450px) {

#mealplan_sec h1 {
    font-size: 28px;
    white-space: nowrap;
    margin-left: -46px;}
    .plan_name {
    max-width: 100%;
  }
  }

  @media only screen and (max-width: 380px) {

#mealplan_sec h1 {    margin-left: -74px;}
  }



  @media only screen and (max-width: 350px) {

#mealplan_sec h1 {    margin-left: -99px;}

  }


  @media only screen and (max-width: 320px) {

#mealplan_sec h1 {    font-size:24px;}
  }


  @media only screen and (max-width: 380px) {

  #plan_name{
width: 200px;
  margin-left: -45px;
}

#plan_name input{width:100%}
  }



        </style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('select[name="day"]').forEach(daySelect => {
        let itemContainer = daySelect.closest('.item');

        // Quantity Input
        let quantityDiv = document.createElement('div');
        quantityDiv.innerHTML = `<label>Quantity (Units):</label>
            <input type="number" name="quantity" class="form-control quantity-input" placeholder="Enter quantity">`;
        itemContainer.insertBefore(quantityDiv, daySelect);

        // Weight Input
        let weightDiv = document.createElement('div');
        weightDiv.innerHTML = `<label>Weight (G):</label>
            <input type="number" name="weight" class="form-control weight-input" placeholder="Enter weight">`;
        itemContainer.insertBefore(weightDiv, daySelect);

        // Calories Input
        let caloriesDiv = document.createElement('div');
        caloriesDiv.innerHTML = `<label>Calories:</label>
            <input type="number" name="calories" class="form-control calories-input" placeholder="Enter calories">`;
        itemContainer.insertBefore(caloriesDiv, daySelect);
    });
});

let selectedItems = [];
document.querySelectorAll('.addToPlanBtn').forEach(button => {
    button.addEventListener('click', function() {
        let itemDiv = this.closest('.item');
        let itemName = itemDiv.getAttribute('data-name');
        let day = itemDiv.querySelector('select[name="day"]').value;
        let time = itemDiv.querySelector('select[name="time"]').value;
        let weight = itemDiv.querySelector('input[name="weight"]').value || '0';
        let quantity = itemDiv.querySelector('input[name="quantity"]').value || '1';
        let calories = itemDiv.querySelector('input[name="calories"]').value || '0';
        let image = itemDiv.querySelector('img').src;
        
        // Create unique identifier for this meal item
        const mealId = `${itemName}-${day}-${time}`;

        if (itemDiv.classList.contains('added')) {
            // Remove from selected items
            selectedItems = selectedItems.filter(item => 
                `${item.name}-${item.day}-${item.time}` !== mealId
            );
            
            itemDiv.classList.remove('added');
            this.textContent = 'Add to Plan';
            this.style.backgroundColor = '#1a3e72';
        } else {
            // Add to selected items
            selectedItems.push({ 
                name: itemName, 
                day, 
                time, 
                weight, 
                quantity, 
                calories, 
                image 
            });
            
            itemDiv.classList.add('added');
            this.textContent = 'Added';
            this.style.backgroundColor = '#e74c3c';
        }
        
        // Debug: Log current selected items
        console.log("Currently selected items:", selectedItems);
    });
});

document.getElementById('mealPlanForm').addEventListener('submit', function(e) {
    e.preventDefault();
    document.getElementById('selected_plan_input').value = JSON.stringify(selectedItems);
    console.log("Submitting:", selectedItems); // Debug
    this.submit();
});
document.getElementById('mealPlanForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Prevent default form submission
    
    // Update the hidden input with latest selected items
    document.getElementById('selected_plan_input').value = JSON.stringify(selectedItems);
    
    // Submit the form programmatically
    this.submit();
});

</script>
</div>


<style>
    :root {
        --primary-color: #1a3e72;
        --secondary-color: #e74c3c;
        --dark-color: #0d2b57;
    }

    .navbar-inverse .navbar-nav>.active>a {
        color: #1a3e72;
        background-color: white;
    }
    .navbar-inverse .navbar-nav>.active>a:hover {
        color: #1a3e72;
        background-color: white;
    }
    .navbar-inverse .navbar-nav > li > a:hover {
        color: white;
    }

    #save_btn {
        background-color: var(--primary-color);
        color: white;
        border: none;
        padding: 12px 30px;
        font-size: 18px;
        font-weight: 600;
        border-radius: 5px;
        margin: 30px auto;
        display: block;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s;
    }

    #save_btn:hover {
        background-color: var(--dark-color);
        transform: translateY(-2px);
    }

    .added {
        background-color: #e3f2fd;
        border-color: #bbdefb;
    }
    
        .btn-success{background-color:#1a3e72;}

    .btn-success:hover{background-color:#1a3e72;}
    
.navbar-inverse {
    background-color: #222;
    border-color: #080808;
    padding-left: 0;
    padding-right: 0;
}

.navbar-inverse .container-fluid {
    padding-left: 15px;
    padding-right: 15px;
}

.navbar-inverse .navbar-nav {
    margin: 0;
    float: left !important;
}

.navbar-inverse .navbar-nav > li {
    float: left;
}

.navbar-inverse .navbar-nav > li > a {
    padding: 15px;
}

.navbar-inverse .navbar-nav>.active>a {
    color: #1a3e72;
    background-color: white;
}
.navbar-inverse .navbar-nav>.active>a:hover {
    color: #1a3e72;
    background-color: white;
}
.navbar-inverse .navbar-nav > li > a:hover {
    color: white;
}

#save_btn {
    background-color: #1a3e72;
    color: white;
    border: none;
    padding: 12px 30px;
    font-size: 18px;
    font-weight: 600;
    border-radius: 5px;
    margin: 30px auto;
    display: block;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s;
}

#save_btn:hover {
    background-color: #0d2b57;
    transform: translateY(-2px);
}

.btn-success {
    background-color: #1a3e72;
    border-color: #1a3e72;
}

.btn-success:hover {
    background-color: #0d2b57;
    border-color: #0d2b57;
}

</style>

<!-- Include Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>

<?php include 'footer.php'; ?>

</body>
</html>

