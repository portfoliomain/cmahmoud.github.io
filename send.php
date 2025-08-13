<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Training Plan</title>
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
<li><a href="users_list.php">Training Plans</a></li>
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

<br> 

</div>






    <section id="first_day">
        <div class="container mt-5">



            <div id="trainingContainer">
                <div id="trainingSection1" class="trainingSection">
                    <div class="card-header">
                        
                        
                        
                        
                        <!-- Start: Day Selector -->
                        <input type="text" class="form-control daySelector" id="daySelector1" placeholder="Enter day name (e.g. First, Second)">
                        <!-- End: Day Selector -->

                        <h2 id="trainingHeader1">  <br> [Select Exercise]</h2>
                        <select class="form-control exerciseSelector" id="exerciseSelector1">
                            <option value="Choose Exercise" selected>Choose Exercise...</option>

                        <option value="Chest">Chest</option>
                        <option value="Triceps">Triceps</option>
                        <option value="Chest_Triceps">Chest + Triceps</option>
                        <option value="Back">Back</option>
                        <option value="Biceps">Biceps</option>
                        <option value="Back_Biceps">Back + Biceps</option> <!-- Combined option added -->
                        <option value="Legs">Legs</option>
                        <option value="Shoulders">Shoulders</option>
                        <option value="Shoulders_Legs">Shoulders + Legs</option> <!-- Combined option added -->
                        <option value="ABS">ABS</option>
                        <option value="WarmUp">Warm Up</option>
                    
                                            </select>
                    </div>
                    <div class="card-body" style="display:none">
                        <form id="trainingForm1">
                            <div id="imageGallery1" class="row">
                                <div class="col-12">
                                    <h3>Choose Exercises:</h3>
                                </div>


                                <div class="container-fluid exercise-content" data-exercise="Chest">
                                    <div class="row">
                                                                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                            <div class="card exercise-card" data-exercise="1"
                                                data-image="gifs\dumbbell-bench-press.png">



                                                <video class="card-img-top" autoplay muted loop playsinline>
                                                    <source
                                                        src="https://cdnl.iconscout.com/lottie/premium/thumb/man-doing-dumbbell-bench-press-exercise-for-chest-animation-download-in-lottie-json-gif-static-svg-file-formats--workout-men-gym-exercises-pack-fitness-animations-8798356.mp4?f=webm"
                                                        type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>






                                                <div class="card-body">
                                                    <h5 class="card-title">Dumbbell Bench Press</h5>
                                                    <a href="https://www.muscleandstrength.com/exercises/dumbbell-bench-press.html"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="1" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets1">SETS</label>
                                                        <input type="number" id="sets1" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps1">REPS</label>
                                                        <input type="number" id="reps1" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe1">RPE</label>
                                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest1">REST</label>
                                                        <input type="text" id="rest1" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique1">TECHNIQUE</label>
                                                        <input type="text" id="technique1" name="technique"
                                                            class="form-control">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                            <div class="card exercise-card" data-exercise="2"
                                                data-image="gifs/Incline-Dumbbell-Bench-Press.png">


                                                <video class="card-img-top" autoplay muted loop playsinline>

                                                    <source src="videos/Incline-Dumbbell-Bench-Press.mp4"
                                                        type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>


                                                <div class="card-body">
                                                    <h5 class="card-title">Incline Dumbbell Bench Press</h5>
                                                    <a href="https://www.muscleandstrength.com/exercises/chest-dip.html"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="2" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets2">SETS</label>
                                                        <input type="number" id="sets2" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps2">REPS</label>
                                                        <input type="number" id="reps2" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe2">RPE</label>
                                                        <input type="number" id="rpe2" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest2">REST</label>
                                                        <input type="text" id="rest2" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique2">TECHNIQUE</label>
                                                        <input type="text" id="technique2" name="technique"
                                                            class="form-control">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                            <div class="card exercise-card" data-exercise="3"
                                                data-image="gifs/Dumbbell-Pullover.png">


                                                <video class="card-img-top" autoplay muted loop playsinline>

                                                    <source src="videos/Dumbbell-Pullover.mp4" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>



                                                <div class="card-body">
                                                    <h5 class="card-title">Dumbbell Pullover</h5>
                                                    <a href="https://www.muscleandstrength.com/exercises/dumbbell-bench-press.html"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="3" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets3">SETS</label>
                                                        <input type="number" id="sets3" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps3">REPS</label>
                                                        <input type="number" id="reps3" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe3">RPE</label>
                                                        <input type="number" id="rpe3" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest3">REST</label>
                                                        <input type="text" id="rest3" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique3">TECHNIQUE</label>
                                                        <input type="text" id="technique3" name="technique"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">

                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                                                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="4"
                                                data-image="gifs/weighted-dips.png">

                                                <video class="card-img-top" autoplay muted loop playsinline>
                                                    <source src="videos/weighted-dips.mp4" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>


                                                <div class="card-body">
                                                    <h5 class="card-title">Weighted Dips</h5>
                                                    <a href="https://www.muscleandstrength.com/exercises/dumbbell-flys.html"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="4" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets4">SETS</label>
                                                        <input type="number" id="sets4" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps4">REPS</label>
                                                        <input type="number" id="reps4" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe4">RPE</label>
                                                        <input type="number" id="rpe4" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest4">REST</label>
                                                        <input type="text" id="rest4" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique4">TECHNIQUE</label>
                                                        <input type="text" id="technique4" name="technique"
                                                            class="form-control">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <br> <br>
                                    <!-- row2 - chest -->

                                    <div class="row">
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
    <div class="card exercise-card" data-exercise="5" data-image="gifs/Incline-Bench-Press.png">

        <video class="card-img-top" autoplay muted loop playsinline>
            <source src="videos/Incline-Bench-Press.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>

        <div class="card-body">
            <h5 class="card-title">Incline Bench Press</h5>
            <a href="https://www.muscleandstrength.com/exercises/incline-bench-press.html" class="btn btn-primary">Watch Video</a>
        </div>

        <!-- Nested exercise table -->
        <div class="exercise-table" data-exercise="5" style="display: none;">
            <div class="row">
                <div class="col-md-12">

                    <label for="sets1">SETS</label>
                    <input type="number" id="sets1" name="sets" class="form-control">
                </div>
                <div class="col-md-12">

                    <label for="reps1">REPS</label>
                    <input type="number" id="reps1" name="reps" class="form-control">
                </div>
                <div class="col-md-12">

                    <label for="rpe1">RPE</label>
                    <input type="number" id="rpe1" name="rpe" class="form-control">
                </div>
                <div class="col-md-12">

                    <label for="rest1">REST</label>
                    <input type="text" id="rest1" name="rest" class="form-control">
                </div>
                <div class="col-md-12">

                    <label for="technique1">TECHNIQUE</label>
                    <input type="text" id="technique1" name="technique" class="form-control">
                </div>
            </div>
        </div>
    </div>
</div>

                                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                            <div class="card exercise-card" data-exercise="6"
                                                data-image="gifs/Barbell-Bench-Press.png">


                                                <video class="card-img-top" autoplay muted loop playsinline>
                                                    <source src="videos/Barbell-Bench-Press.mp4" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>


                                                <div class="card-body">
                                                    <h5 class="card-title">Barbell Bench Press</h5>
                                                    <a href="https://www.muscleandstrength.com/exercises/barbell-bench-press.html"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="6" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets2">SETS</label>
                                                        <input type="number" id="sets2" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps2">REPS</label>
                                                        <input type="number" id="reps2" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe2">RPE</label>
                                                        <input type="number" id="rpe2" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest2">REST</label>
                                                        <input type="text" id="rest2" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique2">TECHNIQUE</label>
                                                        <input type="text" id="technique2" name="technique"
                                                            class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                                                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="8"
                                                data-image="gifs/Standing-Cable-Fly.png">

                                                <video class="card-img-top" autoplay muted loop playsinline>
                                                    <source src="videos/Standing-Cable-Fly.mp4" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>





                                                <div class="card-body">
                                                    <h5 class="card-title">Standing Cable Fly</h5>
                                                    <a href="https://www.muscleandstrength.com/exercises/cable-crossovers-%28mid-chest%29.html"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="8" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets4">SETS</label>
                                                        <input type="number" id="sets4" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps4">REPS</label>
                                                        <input type="number" id="reps4" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe4">RPE</label>
                                                        <input type="number" id="rpe4" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest4">REST</label>
                                                        <input type="text" id="rest4" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique4">TECHNIQUE</label>
                                                        <input type="text" id="technique4" name="technique"
                                                            class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>



                                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                            <div class="card exercise-card" data-exercise="9"
                                                data-image="gifs/Hammer-Strength-Bench-Press.png">

                                                <video class="card-img-top" autoplay muted loop playsinline>
                                                    <source src="videos/Hammer-Strength-Bench-Press.mp4"
                                                        type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>



                                                <div class="card-body">
                                                    <h5 class="card-title">Hammer Strength Bench Press</h5>
                                                    <a href="https://www.muscleandstrength.com/exercises/hammer-strength-bench-press.html"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="9" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets1">SETS</label>
                                                        <input type="number" id="sets1" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps1">REPS</label>
                                                        <input type="number" id="reps1" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe1">RPE</label>
                                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest1">REST</label>
                                                        <input type="text" id="rest1" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique1">TECHNIQUE</label>
                                                        <input type="text" id="technique1" name="technique"
                                                            class="form-control">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>







                                    </div>




                                    <br> <br>
                                    <!-- row3 - chest -->

                                    <div class="row">



                                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                            <div class="card exercise-card" data-exercise="12"
                                                data-image="gifs/Cable-Iron-Cross.png">



                                                <video class="card-img-top" autoplay muted loop playsinline>
                                                    <source src="videos/Cable-Iron-Cross.mp4" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>



                                                <div class="card-body">
                                                    <h5 class="card-title">Cable Iron Cross</h5>
                                                    <a href="https://www.muscleandstrength.com/exercises/cable-crossovers.html"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="12" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets4">SETS</label>
                                                        <input type="number" id="sets4" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps4">REPS</label>
                                                        <input type="number" id="reps4" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe4">RPE</label>
                                                        <input type="number" id="rpe4" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest4">REST</label>
                                                        <input type="text" id="rest4" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique4">TECHNIQUE</label>
                                                        <input type="text" id="technique4" name="technique"
                                                            class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>






                                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                            <div class="card exercise-card" data-exercise="17"
                                                data-image="gifs/Decline-Bench-Press.png">


                                                <video class="card-img-top" autoplay muted loop playsinline>
                                                    <source src="videos/Decline-Bench-Press.mp4" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>



                                                <div class="card-body">
                                                    <h5 class="card-title">Decline Bench Press</h5>
                                                    <a href="https://www.muscleandstrength.com/exercises/decline-bench-press.html"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="17" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets1">SETS</label>
                                                        <input type="number" id="sets1" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps1">REPS</label>
                                                        <input type="number" id="reps1" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe1">RPE</label>
                                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest1">REST</label>
                                                        <input type="text" id="rest1" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique1">TECHNIQUE</label>
                                                        <input type="text" id="technique1" name="technique"
                                                            class="form-control">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>



                                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                            <div class="card exercise-card" data-exercise="21"
                                                data-image="gifs/Smith-Machine-Incline-Bench-Press.png">


                                                <video class="card-img-top" autoplay muted loop playsinline>
                                                    <source src="videos/Smith-Machine-Incline-Bench-Press.mp4"
                                                        type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>


                                                <div class="card-body">
                                                    <h5 class="card-title">Smith Machine Incline Bench Press</h5>
                                                    <a href="https://www.muscleandstrength.com/exercises/incline-smith-machine-bench-press.html"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="21" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets1">SETS</label>
                                                        <input type="number" id="sets1" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps1">REPS</label>
                                                        <input type="number" id="reps1" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe1">RPE</label>
                                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest1">REST</label>
                                                        <input type="text" id="rest1" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique1">TECHNIQUE</label>
                                                        <input type="text" id="technique1" name="technique"
                                                            class="form-control">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>




                                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                            <div class="card exercise-card" data-exercise="23"
                                                data-image="gifs/Weighted-Chest-Dip.png">


                                                <video class="card-img-top" autoplay muted loop playsinline>
                                                    <source src="videos/Weighted-Chest-Dip.mp4" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>



                                                <div class="card-body">
                                                    <h5 class="card-title">Weighted Chest Dip</h5>
                                                    <a href="https://www.muscleandstrength.com/exercises/weighted-chest-dip.html"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="23" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets3">SETS</label>
                                                        <input type="number" id="sets3" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps3">REPS</label>
                                                        <input type="number" id="reps3" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe3">RPE</label>
                                                        <input type="number" id="rpe3" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest3">REST</label>
                                                        <input type="text" id="rest3" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique3">TECHNIQUE</label>
                                                        <input type="text" id="technique3" name="technique"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">

                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>



                                    </div>



                                    <br> <br>
                                    <!-- row6 - chest -->

                                    <div class="row">


                                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                    <div class="card exercise-card" data-exercise="24"
                                                data-image="gifs/Standing-High- to-Low-Cable-Fly.png">




                                                <video class="card-img-top" autoplay muted loop playsinline>
                                                    <source src="videos/Standing-High- to-Low-Cable-Fly.mp4"
                                                        type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>

                                                <div class="card-body">
                                                    <h5 class="card-title">Cable Chest Press</h5>
                 
                                                 <a href="https://www.muscleandstrength.com/exercises/cable-chest-press.html"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="24" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets4">SETS</label>
                                                        <input type="number" id="sets4" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps4">REPS</label>
                                                        <input type="number" id="reps4" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe4">RPE</label>
                                                        <input type="number" id="rpe4" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest4">REST</label>
                                                        <input type="text" id="rest4" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique4">TECHNIQUE</label>
                                                        <input type="text" id="technique4" name="technique"
                                                            class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>




                                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                            <div class="card exercise-card" data-exercise="31"
                                                data-image="gifs/Single-Arm-Dumbbell-Bench-Press.png">


                                                <video class="card-img-top" autoplay muted loop playsinline>
                                                    <source src="videos/Single-Arm-Dumbbell-Bench-Press.mp4"
                                                        type="video/mp4"> Your browser does not support the video tag.
                                                </video>



                                                <div class="card-body">
                                                    <h5 class="card-title"> Single Arm Dumbbell Bench Press </h5>
                                                    <a href="https://www.youtube.com/watch?v=d6Ba29xFBnw&pp=ygUfU2luZ2xlLUFybSBEdW1iYmVsbCBCZW5jaCBQcmVzcw%3D%3D"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="31" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets3">SETS</label>
                                                        <input type="number" id="sets3" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps3">REPS</label>
                                                        <input type="number" id="reps3" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe3">RPE</label>
                                                        <input type="number" id="rpe3" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest3">REST</label>
                                                        <input type="text" id="rest3" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique3">TECHNIQUE</label>
                                                        <input type="text" id="technique3" name="technique"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">

                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>



                                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                            <div class="card exercise-card" data-exercise="35"
                                                data-image="gifs/Dumbbell-Squeeze-Presss.png">



                                                <video class="card-img-top" autoplay muted loop playsinline>
                                                    <source src="videos/Dumbbell-Squeeze-Presss.mp4" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>





                                                <div class="card-body">
                                                    <h5 class="card-title">Dumbbell Squeeze Press</h5>
                                                    <a href="https://www.youtube.com/watch?v=Aq_wwRslKas&pp=ygUWRHVtYmJlbGwgU3F1ZWV6ZSBQcmVzcw%3D%3D"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="35" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets3">SETS</label>
                                                        <input type="number" id="sets3" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps3">REPS</label>
                                                        <input type="number" id="reps3" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe3">RPE</label>
                                                        <input type="number" id="rpe3" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest3">REST</label>
                                                        <input type="text" id="rest3" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique3">TECHNIQUE</label>
                                                        <input type="text" id="technique3" name="technique"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">

                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>






                                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                            <div class="card exercise-card" data-exercise="41"
                                                data-image="gifs/Chest-Press-Machine.png">

                                                <video class="card-img-top" autoplay muted loop playsinline>
                                                    <source src="videos/Chest-Press-Machine.mp4" type="video/mp4"> Your
                                                    browser does not support the video tag.
                                                </video>




                                                <div class="card-body">
                                                    <h5 class="card-title">Chest Press Machine</h5>
                                                    <a href="https://www.youtube.com/watch?v=sqNwDkUU_Ps&pp=ygUTTWFjaGluZSBDaGVzdCBQcmVzcw%3D%3D"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="41" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets1">SETS</label>
                                                        <input type="number" id="sets1" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps1">REPS</label>
                                                        <input type="number" id="reps1" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe1">RPE</label>
                                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest1">REST</label>
                                                        <input type="text" id="rest1" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique1">TECHNIQUE</label>
                                                        <input type="text" id="technique1" name="technique"
                                                            class="form-control">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        </div>



                                        <br> <br>
                                        <!-- row7 - chest -->

                                        <div class="row">

                                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                                <div class="card exercise-card" data-exercise="49"
                                                    data-image="gifs/Flat-Bench-Cable-Flys.png">

                                                    <video class="card-img-top" autoplay muted loop playsinline>
                                                        <source src="videos/Flat-Bench-Cable-Flys.mp4" type="video/mp4">
                                                        Your browser does not support the video tag.
                                                    </video>




                                                    <div class="card-body">
                                                        <h5 class="card-title"> Flat Bench Cable Flys</h5>
                                                        <a href="https://www.youtube.com/watch?v=D04sUKQi85Y&pp=ygUWRmxhdCBCZW5jaCBDYWJsZSBGbHllcw%3D%3D"
                                                            class="btn btn-primary">Watch Video</a>
                                                    </div>
                                                </div>
                                                <div class="exercise-table" data-exercise="49" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <label for="sets1">SETS</label>
                                                            <input type="number" id="sets1" name="sets"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="reps1">REPS</label>
                                                            <input type="number" id="reps1" name="reps"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="rpe1">RPE</label>
                                                            <input type="number" id="rpe1" name="rpe"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="rest1">REST</label>
                                                            <input type="text" id="rest1" name="rest"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="technique1">TECHNIQUE</label>
                                                            <input type="text" id="technique1" name="technique"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                                <div class="card exercise-card" data-exercise="69"
                                                    data-image="gifs/One-Arm-Chest-Press.png">

                                                    <video class="card-img-top" autoplay muted loop playsinline>
                                                        <source src="videos/One-Arm-Chest-Press.mp4" type="video/mp4">
                                                        Your browser does not support the video tag.
                                                    </video>



                                                    <div class="card-body">
                                                        <h5 class="card-title">One-Arm Chest Press standing</h5>
                                                        <a href="https://www.youtube.com/watch?v=-RAaYiU6E7U"
                                                            class="btn btn-primary">Watch Video</a>
                                                    </div>
                                                </div>
                                                <div class="exercise-table" data-exercise="69" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <label for="sets1">SETS</label>
                                                            <input type="number" id="sets1" name="sets"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="reps1">REPS</label>
                                                            <input type="number" id="reps1" name="reps"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="rpe1">RPE</label>
                                                            <input type="number" id="rpe1" name="rpe"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="rest1">REST</label>
                                                            <input type="text" id="rest1" name="rest"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="technique1">TECHNIQUE</label>
                                                            <input type="text" id="technique1" name="technique"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>





                                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                                <div class="card exercise-card" data-exercise="70"
                                                    data-image="gifs/Barbell-Bench-Press-Bar.png">

                                                    <video class="card-img-top" autoplay muted loop playsinline>
                                                        <source src="videos/Barbell-Bench-Press-Bar.mp4"
                                                            type="video/mp4"> Your browser does not support the video
                                                        tag.
                                                    </video>



                                                    <div class="card-body">
                                                        <h5 class="card-title">Barbell Bench Press Bar</h5>
                                                        <a href="https://www.youtube.com/watch?v=-RAaYiU6E7U"
                                                            class="btn btn-primary">Watch Video</a>
                                                    </div>
                                                </div>
                                                <div class="exercise-table" data-exercise="70" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <label for="sets1">SETS</label>
                                                            <input type="number" id="sets1" name="sets"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="reps1">REPS</label>
                                                            <input type="number" id="reps1" name="reps"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="rpe1">RPE</label>
                                                            <input type="number" id="rpe1" name="rpe"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="rest1">REST</label>
                                                            <input type="text" id="rest1" name="rest"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="technique1">TECHNIQUE</label>
                                                            <input type="text" id="technique1" name="technique"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>




                                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                                <div class="card exercise-card" data-exercise="71"
                                                    data-image="gifs/Cable-Bent-Over-Crossover.png">

                                                    <video class="card-img-top" autoplay muted loop playsinline>
                                                        <source src="videos/Cable-Bent-Over-Crossover.mp4"
                                                            type="video/mp4"> Your browser does not support the video
                                                        tag.
                                                    </video>



                                                    <div class="card-body">
                                                        <h5 class="card-title">Cable Bent Over Crossover</h5>
                                                        <a href="https://www.youtube.com/watch?v=-RAaYiU6E7U"
                                                            class="btn btn-primary">Watch Video</a>
                                                    </div>
                                                </div>
                                                <div class="exercise-table" data-exercise="71" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <label for="sets1">SETS</label>
                                                            <input type="number" id="sets1" name="sets"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="reps1">REPS</label>
                                                            <input type="number" id="reps1" name="reps"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="rpe1">RPE</label>
                                                            <input type="number" id="rpe1" name="rpe"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="rest1">REST</label>
                                                            <input type="text" id="rest1" name="rest"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="technique1">TECHNIQUE</label>
                                                            <input type="text" id="technique1" name="technique"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                        </div>





                                        <br> <br>
                                        <!-- row8 - chest -->

                                        <div class="row">
                                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                                <div class="card exercise-card" data-exercise="72"
                                                    data-image="gifs/Cable-Lying-Reverse-Fly.png">

                                                    <video class="card-img-top" autoplay muted loop playsinline>
                                                        <source src="videos/Cable-Lying-Reverse-Fly.mp4"
                                                            type="video/mp4"> Your browser does not support the video
                                                        tag.
                                                    </video>



                                                    <div class="card-body">
                                                        <h5 class="card-title">Cable Lying Reverse Fly</h5>
                                                        <a href="https://www.youtube.com/watch?v=-RAaYiU6E7U"
                                                            class="btn btn-primary">Watch Video</a>
                                                    </div>
                                                </div>
                                                <div class="exercise-table" data-exercise="72" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <label for="sets1">SETS</label>
                                                            <input type="number" id="sets1" name="sets"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="reps1">REPS</label>
                                                            <input type="number" id="reps1" name="reps"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="rpe1">RPE</label>
                                                            <input type="number" id="rpe1" name="rpe"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="rest1">REST</label>
                                                            <input type="text" id="rest1" name="rest"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label for="technique1">TECHNIQUE</label>
                                                            <input type="text" id="technique1" name="technique"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-12">
                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>




                                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                            </div>



                                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                            </div>



                                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                            </div>





                                        </div>
                                        
                                        
                                        
                                    </div>
                                </div>












                            <!-- Triceps -->

                            <br> <br>
                            <div class="container-fluid exercise-content" data-exercise="Triceps">

                                <!-- row1 - Triceps -->
                                <div class="row">





                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="142"
                                            data-image="gifs/Straight-Bar-Tricep.png">


                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/Straight-Bar-Tricep.mp4" type="video/mp4"> Your
                                                browser does not support the video tag.
                                            </video>


                                            <div class="card-body">
                                                <h5 class="card-title">Straight Bar Tricep Extension</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/tricep-extension.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="142" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="143"
                                            data-image="gifs/Lying-Dumbbell-Extension.png">

                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/Lying-Dumbbell-Extension.mp4" type="video/mp4"> Your
                                                browser does not support the video tag.
                                            </video>




                                            <div class="card-body">
                                                <h5 class="card-title">Lying Dumbbell Extension</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/lying-dumbbell-extension.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="143" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="144"
                                            data-image="gifs/Seated-Dumbbell-Tricep.png">

                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/Seated-Dumbbell-Tricep.mp4" type="video/mp4"> Your
                                                browser does not support the video tag.
                                            </video>



                                            <div class="card-body">
                                                <h5 class="card-title">Seated Dumbbell Tricep Extension</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/two-arm-dumbbell-extension.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="144" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="145"
                                            data-image="gifs/Rope-Tricep-Extension.png">


                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/Rope-Tricep-Extension.mp4" type="video/mp4"> Your
                                                browser does not support the video tag.
                                            </video>




                                            <div class="card-body">
                                                <h5 class="card-title">Rope Tricep Extension</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/rope-tricep-extension.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="145" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                </div>



                                <br> <br>
                                <!-- row2 - triceps -->
                                <div class="row">




                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="146"
                                            data-image="gifs/EZBar-Skullcrusher.png">

                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/EZBar-Skullcrusher.mp4" type="video/mp4"> Your
                                                browser does not support the video tag.
                                            </video>


                                            <div class="card-body">
                                                <h5 class="card-title">EZ Bar Skullcrusher</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/ez-bar-skullcrusher.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="146" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                           
                                            </div>
                                        </div>
                                    </div>



                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="147"
                                            data-image="gifs/Dumbbell-Floor-Press.png">


                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/Dumbbell-Floor-Press.mp4" type="video/mp4"> Your
                                                browser does not support the video tag.
                                            </video>

                                            <div class="card-body">
                                                <h5 class="card-title">Dumbbell Floor Press</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/dumbbell-floor-press.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="147" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                         
                                            </div>
                                        </div>
                                    </div>





                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="149"
                                            data-image="gifs/Tricep-Dip.png">

                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/Tricep-Dip.mp4" type="video/mp4"> Your browser does
                                                not support the video tag.
                                            </video>



                                            <div class="card-body">
                                                <h5 class="card-title">Tricep Dip</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/tricep-dip.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="149" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>




                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="150"
                                            data-image="gifs/BentOver-Dumbbell-Tricep-Kickback.png">

                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/BentOver-Dumbbell-Tricep-Kickback.mp4"
                                                    type="video/mp4"> Your browser does not support the video tag.
                                            </video>




                                            <div class="card-body">
                                                <h5 class="card-title">Bent Over Dumbbell Tricep Kickback</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/bent-over-dumbbell-kickback.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="150" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>






                                </div>






                                <br> <br>
                                <!-- row3 - triceps -->
                                <div class="row">



                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="151"
                                            data-image="gifs/Lying-Barbell-Tricep-Extension.png">


                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/Lying-Barbell-Tricep-Extension.mp4"
                                                    type="video/mp4"> Your browser does not support the video tag.
                                            </video>



                                            <div class="card-body">
                                                <h5 class="card-title">Lying Barbell Tricep Extension (Skull Crusher)
                                                </h5>
                                                <a href="https://www.muscleandstrength.com/exercises/lying-tricep-extension.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="151" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="152"
                                            data-image="gifs/TwoArm-Standing-Dumbbell.png">


                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/TwoArm-Standing-Dumbbell.mp4" type="video/mp4"> Your
                                                browser does not support the video tag.
                                            </video>




                                            <div class="card-body">
                                                <h5 class="card-title">Two Arm Standing Dumbbell Extension</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/two-arm-standing-dumbbell-extension.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="152" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>





                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="153" data-image="logo.jpg">
                                            <img src="https://cdn.muscleandstrength.com/sites/default/files/styles/800x500/public/french_press.jpg?itok=fKZUWI-u"
                                                class="card-img-top" alt="French Press">
                                            <div class="card-body">
                                                <h5 class="card-title">French Press</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/french-press.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="153" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="154"
                                            data-image="gifs/Close-Grip-Bench-Press.png">

                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/Close-Grip-Bench-Press.mp4" type="video/mp4"> Your
                                                browser does not support the video tag.
                                            </video>



                                            <div class="card-body">
                                                <h5 class="card-title">Close Grip Bench Press</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/close-grip-bench-press.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="154" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>







                                </div>




                                <br> <br>
                                <!-- row4 - triceps -->
                                <div class="row">



                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="155"
                                            data-image="gifs/Dumbbell-Tricep-Kickback.png">

                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/Dumbbell-Tricep-Kickback.mp4" type="video/mp4"> Your
                                                browser does not support the video tag.
                                            </video>



                                            <div class="card-body">
                                                <h5 class="card-title">Dumbbell Tricep Kickback</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/tricep-kickback.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="155" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="156"
                                            data-image="gifs/Weighted-Tricep-Dips.png">



                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/Weighted-Tricep-Dips.mp4" type="video/mp4"> Your
                                                browser does not support the video tag.
                                            </video>



                                            <div class="card-body">
                                                <h5 class="card-title">Weighted Tricep Dips</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/weighted-tricep-dips.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="156" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="158"
                                            data-image="gifs/OneArm-Standing-Dumbbell.png">


                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/OneArm-Standing-Dumbbell.mp4" type="video/mp4"> Your
                                                browser does not support the video tag.
                                            </video>





                                            <div class="card-body">
                                                <h5 class="card-title">One-Arm Standing Dumbbell Extension</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/one-arm-dumbbell-extension.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="158" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="160"
                                            data-image="gifs/One-Arm-Seated-Dumbbell.png">



                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/One-Arm-Seated-Dumbbell.mp4" type="video/mp4"> Your
                                                browser does not support the video tag.
                                            </video>



                                            <div class="card-body">
                                                <h5 class="card-title">One-Arm Seated Dumbbell Extension</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/one-arm-seated-dumbbell-extension.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="160" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>




                                </div>




                                <br> <br>
                                <!-- row5 - triceps -->
                                <div class="row">




                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="161"
                                            data-image="gifs/Standing-Overhead.png">


                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/Standing-Overhead.mp4" type="video/mp4"> Your
                                                browser does not support the video tag.
                                            </video>




                                            <div class="card-body">
                                                <h5 class="card-title">Standing Overhead EZ Bar Tricep Extension</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/standing-overhead-ez-bar-tricep-extension"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="161" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="163"
                                            data-image="gifs/Reverse-Grip-Cable.png">


                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/Reverse-Grip-Cable.mp4" type="video/mp4"> Your
                                                browser does not support the video tag.
                                            </video>




                                            <div class="card-body">
                                                <h5 class="card-title">Reverse Grip Cable Tricep Extension</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/reverse-grip-tricep-extension.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="163" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="164"
                                            data-image="gifs/Standing-Low-Pulley-Overhead.png">


                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/Standing-Low-Pulley-Overhead.mp4" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>



                                            <div class="card-body">
                                                <h5 class="card-title">Standing Low Pulley Overhead Tricep Extension
                                                    (Rope Extension)</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/standing-low-pulley-overhead-tricep-extension-%28rope-extension%29.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="164" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>





                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="165"
                                            data-image="gifs/High-Pulley-Overhead-Tricep.png">


                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/High-Pulley-Overhead-Tricep.mp4" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>




                                            <div class="card-body">
                                                <h5 class="card-title">High Pulley Overhead Tricep Extension (rope
                                                    extension)</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/overhead-tricep-extension.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="165" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>





                                </div>





                                <br> <br>
                                <!-- row7 - triceps -->
                                <div class="row">





                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                        <div class="card exercise-card" data-exercise="168"
                                            data-image="gifs/One-Arm-Cable-Tricep.png">


                                            <video class="card-img-top" autoplay muted loop playsinline>
                                                <source src="videos/One-Arm-Cable-Tricep.mp4" type="video/mp4"> Your
                                                browser does not support the video tag.
                                            </video>


                                            <div class="card-body">
                                                <h5 class="card-title">One-Arm Cable Tricep Extension</h5>
                                                <a href="https://www.muscleandstrength.com/exercises/one-arm-cable-extension.html"
                                                    class="btn btn-primary" target="_blank">Watch Video</a>
                                            </div>
                                        </div>
                                        <div class="exercise-table" data-exercise="168" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="sets1">SETS</label>
                                                    <input type="number" id="sets1" name="sets" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="reps1">REPS</label>
                                                    <input type="number" id="reps1" name="reps" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rpe1">RPE</label>
                                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="rest1">REST</label>
                                                    <input type="text" id="rest1" name="rest" class="form-control">
                                                </div>
                                                <div class="col-md-12">
                                                    <label for="technique1">TECHNIQUE</label>
                                                    <input type="text" id="technique1" name="technique"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>





                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                    </div>


                                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                    </div>
                                    
                                    
                                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">

                    </div>

                </div>
            </div>

                   

                    <!-- Backkkkkkkkkkkkkkkkkk -->
                    <div class="container-fluid exercise-content" data-exercise="Back">


                        <br> <br>
                        <!-- row1 - Back -->
                        <div class="row">
                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="183"
                                    data-image="gifs/weighted-pull-up.png">





                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/weighted-pull-up.mp4" type="video/mp4"> Your browser does
                                        not support the video tag.
                                    </video>


                                    <div class="card-body">
                                        <h5 class="card-title">Weighted Pull Up</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/one-arm-dumbbell-row.html"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="183" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>



                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="184"
                                    data-image="gifs/Bent-Over-Dumbbell-Row.png">


                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/Bent-Over-Dumbbell-Row.mp4" type="video/mp4"> Your browser
                                        does not support the video tag.
                                    </video>



                                    <div class="card-body">
                                        <h5 class="card-title">Bent Over Dumbbell Row</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/bent-over-dumbbell-row.html"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="184" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>


                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="185" data-image="gifs/Bent-Over-Row.png">


                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/Bent-Over-Row.mp4" type="video/mp4"> Your browser does not
                                        support the video tag.
                                    </video>


                                    <div class="card-body">
                                        <h5 class="card-title">Bent Over Row</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/bent-over-barbell-row.html"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="185" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>





                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="186"
                                    data-image="gifs/Seated-Cable-Row.png">


                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/Seated-Cable-Row.mp4" type="video/mp4"> Your browser does
                                        not support the video tag.
                                    </video>




                                    <div class="card-body">
                                        <h5 class="card-title">Seated Cable Row</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/seated-row.html"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="186" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>




                        <br> <br>
                        <!-- row2 - Back -->
                        <div class="row">
                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="187" data-image="logo.jpg">
                                    <img src="https://cdn.muscleandstrength.com/sites/default/files/chest-supported-dumbbell-row-1.jpg"
                                        class="card-img-top" alt="Neutral Grip Chest Supported Dumbbell Row">
                                    <div class="card-body">
                                        <h5 class="card-title">Neutral Grip Chest Supported Dumbbell Row</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/chest-supported-dumbbell-row"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="187" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>




                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="190" data-image="gifs/T-Bar-Row.png">


                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/T-Bar-Row.mp4" type="video/mp4"> Your browser does not
                                        support the video tag.
                                    </video>


                                    <div class="card-body">
                                        <h5 class="card-title">T-Bar Row</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/bent-over-row.html"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="190" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>



                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="191" data-image="gifs/Machine-Row.png">

                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/Machine-Row.mp4" type="video/mp4"> Your browser does not
                                        support the video tag.
                                    </video>




                                    <div class="card-body">
                                        <h5 class="card-title">Machine Row</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/machine-row.html"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="191" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>




                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="193"
                                    data-image="gifs/cable-standing-single-arm-pullover.png">



                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/cable-standing-single-arm-pullover.mp4" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>




                                    <div class="card-body">
                                        <h5 class="card-title">Incline Bench Two Arm Dumbbell Row</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/incline-bench-two-arm-dumbbell-row.html"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="193" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>





                        </div>




                        <br> <br>
                        <!-- row3 - Back -->
                        <div class="row">






                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="194"
                                    data-image="gifs/Smith-Machine-Bent-Over-Row.png">



                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/Smith-Machine-Bent-Over-Row.mp4" type="video/mp4"> Your
                                        browser does not support the video tag.
                                    </video>



                                    <div class="card-body">
                                        <h5 class="card-title">Smith Machine Bent-Over Row</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/smith-machine-bent-over-row.html"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="194" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>





                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="196"
                                    data-image="gifs/Reverse-Grip-Bent-Over-Row.png">



                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/Reverse-Grip-Bent-Over-Row.mp4" type="video/mp4"> Your
                                        browser does not support the video tag.
                                    </video>



                                    <div class="card-body">
                                        <h5 class="card-title">Reverse Grip Bent Over Row</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/reverse-grip-bent-over-row.html"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="196" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>


                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="200" data-image="gifs/Renegade-Row.png">



                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/Renegade-Row.mp4" type="video/mp4"> Your browser does not
                                        support the video tag.
                                    </video>




                                    <div class="card-body">
                                        <h5 class="card-title">Renegade Row</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/renegade-row"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="200" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>




                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="205"
                                    data-image="gifs/One-Arm Bent-Over-Row.png">


                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/One-Arm Bent-Over-Row.mp4" type="video/mp4"> Your browser
                                        does not support the video tag.
                                    </video>



                                    <div class="card-body">
                                        <h5 class="card-title">One-Arm Bent-Over Row</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/one-arm-bent-over-row.html"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="205" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>



                        </div>




                        <br> <br>
                        <!-- row6 - Back -->
                        <div class="row">



                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="206"
                                    data-image="gifs/Incline-Bench-Cable-Row.png">

                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/Incline-Bench-Cable-Row.mp4" type="video/mp4"> Your browser
                                        does not support the video tag.
                                    </video>




                                    <div class="card-body">
                                        <h5 class="card-title">Incline Bench Cable Row</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/incline-bench-cable-row.html"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="206" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>




                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="223" data-image="gifs/Lat-Pull-Down.png">

                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/Lat-Pull-Down.mp4" type="video/mp4"> Your browser does not
                                        support the video tag.
                                    </video>




                                    <div class="card-body">
                                        <h5 class="card-title">Lat Pull Down</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/lat-pull-down.html"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="223" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>



                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="224"
                                    data-image="gifs/Close-Grip-LatPull-Down.png">

                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/Close-Grip-LatPull-Down.mp4" type="video/mp4"> Your browser
                                        does not support the video tag.
                                    </video>


                                    <div class="card-body">
                                        <h5 class="card-title">Close Grip Lat Pull Down</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/close-grip-pull-down.html"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="224" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>




                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="225"
                                    data-image="gifs/Wide-Grip-PullUp.png">


                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/Wide-Grip-PullUp.mp4" type="video/mp4"> Your browser does
                                        not support the video tag.
                                    </video>




                                    <div class="card-body">
                                        <h5 class="card-title">Wide Grip Pull Up</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/wide-grip-pull-up.html"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="225" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>




                        </div>

                        <br> <br>




                        <!-- row11 - Back -->
                        <div class="row">



                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="226"
                                    data-image="gifs/Cable-Standing-Single-Arm.png">



                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/Cable-Standing-Single-Arm.mp4" type="video/mp4"> Your
                                        browser does not support the video tag.
                                    </video>



                                    <div class="card-body">
                                        <h5 class="card-title">Cable Standing Single Arm</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/straight-arm-lat-pull-down.html"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="226" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>



                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="231"
                                    data-image="gifs/V-Bar-Pull-Down.png">



                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/V-Bar-Pull-Down.mp4" type="video/mp4"> Your browser does not
                                        support the video tag.
                                    </video>




                                    <div class="card-body">
                                        <h5 class="card-title">V-Bar Pull Down</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/v-bar-pull-down"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="231" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>





                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="232"
                                    data-image="gifs/Single-Arm-Half-Kneeling.png">



                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/Single-Arm-Half-Kneeling.mp4" type="video/mp4"> Your browser
                                        does not support the video tag.
                                    </video>




                                    <div class="card-body">
                                        <h5 class="card-title">Single Arm Half Kneeling</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/v-bar-pull-down"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="232" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>







                                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                                <div class="card exercise-card" data-exercise="233"
                                    data-image="gifs/parallel-close-grip-pull-up.png">



                                    <video class="card-img-top" autoplay muted loop playsinline>
                                        <source src="videos/parallel-close-grip-pull-up.mp4" type="video/mp4"> Your
                                        browser does not support the video tag.
                                    </video>




                                    <div class="card-body">
                                        <h5 class="card-title">parallel close grip pull up</h5>
                                        <a href="https://www.muscleandstrength.com/exercises/v-bar-pull-down"
                                            class="btn btn-primary" target="_blank">Watch Video</a>
                                    </div>
                                </div>
                                <div class="exercise-table" data-exercise="233" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="sets1">SETS</label>
                                            <input type="number" id="sets1" name="sets" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="reps1">REPS</label>
                                            <input type="number" id="reps1" name="reps" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rpe1">RPE</label>
                                            <input type="number" id="rpe1" name="rpe" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="rest1">REST</label>
                                            <input type="text" id="rest1" name="rest" class="form-control">
                                        </div>
                                        <div class="col-md-12">
                                            <label for="technique1">TECHNIQUE</label>
                                            <input type="text" id="technique1" name="technique" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>





                        </div>


                    </div>

                <!-- Biceps -->
                <div class="container-fluid exercise-content" data-exercise="Biceps">





                    <br> <br>
                    <!-- row1 - Biceps -->
                    <div class="row">

                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="263"
                                data-image="gifs/Standing-Hammer-Curl.png">



                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/Standing-Hammer-Curl.mp4" type="video/mp4"> Your browser does
                                    not support the video tag.
                                </video>



                                <div class="card-body">
                                    <h5 class="card-title">Standing Hammer Curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/standing-hammer-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="263" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>

                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="264"
                                data-image="gifs/dumbbell-hammer-curl.png">



                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/dumbbell-hammer-curl.mp4" type="video/mp4"> Your browser does
                                    not support the video tag.
                                </video>





                                <div class="card-body">
                                    <h5 class="card-title">dumbbell hammer curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/standing-dumbbell-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="264" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                    </div>
                                </div>
                            </div>
                        </div>

                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="265"
                                data-image="gifs/Incline-Dumbbell-Curl.png">

                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/Incline-Dumbbell-Curl.mp4" type="video/mp4"> Your browser does
                                    not support the video tag.
                                </video>




                                <div class="card-body">
                                    <h5 class="card-title">Incline Dumbbell Curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/incline-dumbbell-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="265" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                    </div>
                                </div>
                            </div>
                        </div>

                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="266"
                                data-image="gifs/Standing-Barbell-Curl.png">

                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/Standing-Barbell-Curl.mp4" type="video/mp4"> Your browser does
                                    not support the video tag.
                                </video>




                                <div class="card-body">
                                    <h5 class="card-title">Standing Barbell Curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/standing-barbell-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="266" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <br> <br>
                    <!-- row2 - Biceps -->
                    <div class="row">



                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="268" data-image="logo.jpg">
                                <img src="https://cdn.muscleandstrength.com/sites/default/files/seated-concentration-curl.jpg"
                                    class="card-img-top" alt="Concentration Curl">
                                <div class="card-body">
                                    <h5 class="card-title">Concentration Curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/concentration-cur.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="268" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                    </div>
                                </div>
                            </div>
                        </div>


                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="270" data-image="gifs/Cable-Curl-bar.png">




                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/Cable-Curl-bar.mp4" type="video/mp4"> Your browser does not
                                    support the video tag.
                                </video>





                                <div class="card-body">
                                    <h5 class="card-title">Cable Curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/cable-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="270" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                        
                                    </div>
                                </div>
                            </div>
                        </div>



                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="271"
                                data-image="gifs/EZBar-Preacher-Curl.png">




                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/EZBar-Preacher-Curl.mp4" type="video/mp4"> Your browser does not
                                    support the video tag.
                                </video>





                                <div class="card-body">
                                    <h5 class="card-title">EZ Bar Preacher Curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/ez-bar-preacher-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="271" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                    </div>
                                </div>
                            </div>
                        </div>




                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="272"
                                data-image="gifs/Seated-Dumbbell-Curl.png">



                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/Seated-Dumbbell-Curl.mp4" type="video/mp4"> Your browser does
                                    not support the video tag.
                                </video>






                                <div class="card-body">
                                    <h5 class="card-title">Alternating Seated Dumbbell Curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/alternate-seated-dumbbell-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="272" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                    </div>
                                </div>
                            </div>
                        </div>







                    </div>

                    <br> <br>
                    <!-- row3 - Biceps -->
                    <div class="row">


                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="273" data-image="gifs/Cable-Curl.png">



                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/Cable-Curl.mp4" type="video/mp4"> Your browser does not support
                                    the video tag.
                                </video>




                                <div class="card-body">
                                    <h5 class="card-title">Cable Curl (Rope Extension)</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/rope-cable-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="273" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                    </div>
                                </div>
                            </div>
                        </div>

                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="274" data-image="gifs/Spider-Curl.png">



                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/Spider-Curl.mp4" type="video/mp4"> Your browser does not support
                                    the video tag.
                                </video>




                                <div class="card-body">
                                    <h5 class="card-title">Spider Curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/spider-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="274" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                    </div>
                                </div>
                            </div>
                        </div>


                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="275" data-image="logo.jpg">
                                <img src="https://cdn.muscleandstrength.com/sites/default/files/styles/800x500/public/alternating-standing-dumbbell-curl.jpg?itok=_Uqrr4ve"
                                    class="card-img-top" alt="Alternating Standing Dumbbell Curl">
                                <div class="card-body">
                                    <h5 class="card-title">Alternating Standing Dumbbell Curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/alternating-standing-dumbbell-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="275" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                    </div>
                                </div>
                            </div>
                        </div>



                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="278"
                                data-image="gifs/Machine-Bicep-Curl.png">



                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/Machine-Bicep-Curl.mp4" type="video/mp4"> Your browser does not
                                    support the video tag.
                                </video>


                                <div class="card-body">
                                    <h5 class="card-title">Machine Bicep Curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/bicep-machine-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="278" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                    </div>
                                </div>
                            </div>
                        </div>



                    </div>


                    <br> <br>
                    <!-- row5 - Biceps -->
                    <div class="row">

                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="279"
                                data-image="gifs/Standing-High-Pulley-Cable-Curl.png">


                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/Standing-High-Pulley-Cable-Curl.mp4" type="video/mp4"> Your
                                    browser does not support the video tag.
                                </video>




                                <div class="card-body">
                                    <h5 class="card-title">Standing High Pulley Cable Curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/standing-high-pulley-cable-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="279" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                    </div>
                                </div>
                            </div>
                        </div>

                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="280"
                                data-image="gifs/Cable-Preacher-Curl.png">


                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/Cable-Preacher-Curl.mp4" type="video/mp4"> Your browser does not
                                    support the video tag.
                                </video>




                                <div class="card-body">
                                    <h5 class="card-title">Cable Preacher Curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/preacher-cable-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="280" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                    </div>
                                </div>
                            </div>
                        </div>


                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="290" data-image="logo.jpg">
                                <img src="https://cdn.muscleandstrength.com/sites/default/files/styles/800x500/public/close-grip-ez-bar-curl.jpg?itok=5VOXrqr7"
                                    class="card-img-top" alt="Close Grip EZ Bar Curl">
                                <div class="card-body">
                                    <h5 class="card-title">Close Grip EZ Bar Curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/close-grip-ez-bar-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="290" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                    </div>
                                </div>
                            </div>
                        </div>




                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="293"
                                data-image="gifs/Seated-Barbell-Curl.png">



                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/Seated-Barbell-Curl.mp4" type="video/mp4"> Your browser does not
                                    support the video tag.
                                </video>



                                <div class="card-body">
                                    <h5 class="card-title">Seated Barbell Curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/seated-barbell-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="293" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                    </div>
                                </div>
                            </div>
                        </div>







                    </div>


                    <br> <br>
                    <!-- row8 - Biceps -->
                    <div class="row">




                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="294"
                                data-image="gifs/One-Arm-Dumbbell-Preacher-Curl.png">



                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/One-Arm-Dumbbell-Preacher-Curl.mp4" type="video/mp4"> Your
                                    browser does not support the video tag.
                                </video>




                                <div class="card-body">
                                    <h5 class="card-title">Incline Bench Dumbbell Curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/one-arm-preacher-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="294" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                    </div>
                                </div>
                            </div>
                        </div>




                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="295"
                                data-image="gifs/cable-squatting-bicep-curl.png">



                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/cable-squatting-bicep-curl.mp4" type="video/mp4"> Your browser
                                    does not support the video tag.
                                </video>




                                <div class="card-body">
                                    <h5 class="card-title">cable squatting bicep curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/one-arm-preacher-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="295" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                    </div>
                                </div>
                            </div>
                        </div>




                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="296"
                                data-image="gifs/cable-one-arm-overhead-bicep-curl.png">



                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/cable-one-arm-overhead-bicep-curl.mp4" type="video/mp4"> Your
                                    browser does not support the video tag.
                                </video>




                                <div class="card-body">
                                    <h5 class="card-title">cable one arm overhead bicep curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/one-arm-preacher-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="296" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        

                                    </div>
                                </div>
                            </div>
                        </div>



                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="297"
                                data-image="gifs/cable-preacher-hammer-curl.png">



                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/cable-preacher-hammer-curl.mp4" type="video/mp4"> Your browser
                                    does not support the video tag.
                                </video>




                                <div class="card-body">
                                    <h5 class="card-title">cable preacher hammer curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/one-arm-preacher-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="297" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        
                                        <input type="hidden" id="image1" name="image" value="logo.jpg"
                                            class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>




                    </div>

                    <br> <br>
                    <!-- row9 - Biceps -->
                    <div class="row">




                                                               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                            <div class="card exercise-card" data-exercise="298"
                                data-image="gifs/cable-bayesian-bicep-curl.png">



                                <video class="card-img-top" autoplay muted loop playsinline>
                                    <source src="videos/cable-bayesian-bicep-curl.mp4" type="video/mp4"> Your browser
                                    does not support the video tag.
                                </video>




                                <div class="card-body">
                                    <h5 class="card-title"> Cable Bayesian Bicep Curl</h5>
                                    <a href="https://www.muscleandstrength.com/exercises/one-arm-preacher-curl.html"
                                        class="btn btn-primary" target="_blank">Watch Video</a>
                                </div>
                            </div>
                            <div class="exercise-table" data-exercise="298" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="sets1">SETS</label>
                                        <input type="number" id="sets1" name="sets" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="reps1">REPS</label>
                                        <input type="number" id="reps1" name="reps" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rpe1">RPE</label>
                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="rest1">REST</label>
                                        <input type="text" id="rest1" name="rest" class="form-control">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="technique1">TECHNIQUE</label>
                                        <input type="text" id="technique1" name="technique" class="form-control">
                                    </div>
                                    <div class="col-md-12">
        

                                    </div>
                                </div>
                            </div>
                        </div>



                    </div>
                </div>





            <!-- Shoulder ********** -->



            <div class="container-fluid exercise-content" data-exercise="Shoulders">


                <br> <br>
                <!-- row14 - Shoulders -->
                <div class="row">

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="315"
                            data-image="gifs/Dumbbell-Lateral-Raise.png">


                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Dumbbell-Lateral-Raise.mp4" type="video/mp4"> Your browser does not
                                support the video tag.
                            </video>




                            <div class="card-body">
                                <h5 class="card-title">Dumbbell Lateral Raise</h5>
                                <a href="https://www.muscleandstrength.com/exercises/dumbbell-lateral-raise.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="315" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="316" data-image="gifs/Overhead-Press.png">


                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Overhead-Press.mp4" type="video/mp4"> Your browser does not support
                                the video tag.
                            </video>



                            <div class="card-body">
                                <h5 class="card-title">Military Press (AKA Overhead Press)</h5>
                                <a href="https://www.muscleandstrength.com/exercises/military-press.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="316" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="317" data-image="gifs/Bent-Over-Dumbbell-Reverse-Fly.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Bent-Over-Dumbbell-Reverse-Fly.mp4" type="video/mp4"> Your browser does not support
                                the video tag.
                            </video>


                            <div class="card-body">
                                <h5 class="card-title">Bent Over Dumbbell Reverse Fly</h5>
                                <a href="https://www.muscleandstrength.com/exercises/bent-over-dumbbell-reverse-fly.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="317" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="318"
                            data-image="gifs/Standing-Dumbbell-Shoulder-Press.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Standing-Dumbbell-Shoulder-Press.mp4" type="video/mp4"> Your browser
                                does not support the video tag.
                            </video>



                            <div class="card-body">
                                <h5 class="card-title">Standing Dumbbell Shoulder Press</h5>
                                <a href="https://www.muscleandstrength.com/exercises/standing-dumbbell-press.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="318" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <br> <br>
                <!-- row15 - Back -->
                <div class="row">

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="319"
                            data-image="gifs/barbell-incline-front-raise.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/barbell-incline-front-raise.mp4" type="video/mp4"> Your browser does
                                not support the video tag.
                            </video>


                            <div class="card-body">
                                <h5 class="card-title">Barbell Incline Front Raise </h5>
                                <a href="https://www.muscleandstrength.com/exercises/seated-arnold-press.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="319" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="320" data-image="gifs/Seated-Dumbbell-Press.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Seated-Dumbbell-Press.mp4" type="video/mp4"> Your browser does not
                                support the video tag.
                            </video>


                            <div class="card-body">
                                <h5 class="card-title">Seated Dumbbell Press</h5>
                                <a href="https://www.muscleandstrength.com/exercises/seated-dumbbell-press.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="320" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="321"
                            data-image="gifs/Smith-Machine-Shoulder.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Smith-Machine-Shoulder.mp4" type="video/mp4"> Your browser does not
                                support the video tag.
                            </video>


                            <div class="card-body">
                                <h5 class="card-title">Smith Machine Shoulder Press </h5>
                                <a href="https://www.muscleandstrength.com/exercises/seated-shoulder-press.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="321" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>




                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="323"
                            data-image="gifs/Seated-Bent-OverDumbbell.png">




                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Seated-Bent-OverDumbbell.mp4" type="video/mp4"> Your browser does
                                not support the video tag.
                            </video>



                            <div class="card-body">
                                <h5 class="card-title">Seated Bent Over Dumbbell Reverse Fly</h5>
                                <a href="https://www.muscleandstrength.com/exercises/dumbbell-reverse-fly.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="323" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>






                </div>

                <br> <br>
                <!-- row16 - Back -->
                <div class="row">


                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="324"
                            data-image="gifs/Seated-Dumbbell-Lateral.png">


                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Seated-Dumbbell-Laterall.mp4" type="video/mp4"> Your browser does
                                not support the video tag.
                            </video>



                            <div class="card-body">
                                <h5 class="card-title">Seated Dumbbell Lateral Raise</h5>
                                <a href="https://www.muscleandstrength.com/exercises/seated-dumbbell-lateral-raise.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="324" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="325" data-image="gifs/Cable-Face-Pull.png">




                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Cable-Face-Pull.mp4" type="video/mp4"> Your browser does not support
                                the video tag.
                            </video>


                            <div class="card-body">
                                <h5 class="card-title">Cable Face Pull</h5>
                                <a href="https://www.muscleandstrength.com/exercises/cable-face-pull"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="325" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="326"
                            data-image="gifs/Standing-Cable-Reverse-Fly.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Standing-Cable-Reverse-Fly.mp4" type="video/mp4"> Your browser does
                                not support the video tag.
                            </video>



                            <div class="card-body">
                                <h5 class="card-title">Standing Cable Reverse Fly</h5>
                                <a href="https://www.muscleandstrength.com/exercises/standing-cable-flys.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="326" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>



                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="327" data-image="logo.jpg">
                            <img src="https://cdn.muscleandstrength.com/sites/default/files/machine-reverse-fly.jpg"
                                class="card-img-top" alt="Machine Reverse Fly">
                            <div class="card-body">
                                <h5 class="card-title">Machine Reverse Fly</h5>
                                <a href="https://www.muscleandstrength.com/exercises/machine-reverse-fly"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="327" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>






                </div>

                <br> <br>
                <!-- row17 - Back -->
                <div class="row">


                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="328"
                            data-image="gifs/Machine-Shoulder-Press.png">




                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Machine-Shoulder-Press.mp4" type="video/mp4"> Your browser does not
                                support the video tag.
                            </video>



                            <div class="card-body">
                                <h5 class="card-title">Machine Shoulder Press</h5>
                                <a href="https://www.muscleandstrength.com/exercises/machine-shoulder-press"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="328" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="329" data-image="gifs/Cable-Lateral-Raise.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Cable-Lateral-Raise.mp4" type="video/mp4"> Your browser does not
                                support the video tag.
                            </video>


                            <div class="card-body">
                                <h5 class="card-title">Cable Lateral Raise</h5>
                                <a href="https://www.muscleandstrength.com/exercises/two-arm-cable-lateral-raise.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="329" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="330"
                            data-image="gifs/Single-Arm-Cable-Lateral-Raise.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Single-Arm-Cable-Lateral-Raise.mp4" type="video/mp4"> Your browser
                                does not support the video tag.
                            </video>



                            <div class="card-body">
                                <h5 class="card-title">Single Arm Cable Lateral Raise (Crossbody)</h5>
                                <a href="https://www.muscleandstrength.com/exercises/one-arm-cable-lateral-raise.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="330" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>




                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="331"
                            data-image="gifs/Standing-Dumbbell-Front-Raise.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Standing-Dumbbell-Front-Raise.mp4" type="video/mp4"> Your browser
                                does not support the video tag.
                            </video>



                            <div class="card-body">
                                <h5 class="card-title">Standing Dumbbell Front Raise</h5>
                                <a href="https://www.muscleandstrength.com/exercises/dumbbell-front-raise.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="331" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>




                </div>

                <br> <br>
                <!-- row18 - Back -->
                <div class="row">


                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="332" data-image="gifs/Cable-Face-Pull--.png">


                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Cable-Face-Pull--.mp4" type="video/mp4"> Your browser does not
                                support the video tag.
                            </video>


                            <div class="card-body">
                                <h5 class="card-title">Cable Face Pull 2</h5>
                                <a href="https://www.muscleandstrength.com/exercises/seated-barbell-press-behind-neck.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="332" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="333" data-image="gifs/Cable-Upright-Row.png">




                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Cable-Upright-Row.mp4" type="video/mp4"> Your browser does not
                                support the video tag.
                            </video>



                            <div class="card-body">
                                <h5 class="card-title">Cable Upright Row</h5>
                                <a href="https://www.muscleandstrength.com/exercises/cable-upright-row.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="333" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="334"
                            data-image="gifs/Smith-Machine-Upright-Row.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Smith-Machine-Upright-Row.mp4" type="video/mp4"> Your browser does
                                not support the video tag.
                            </video>


                            <div class="card-body">
                                <h5 class="card-title">Smith Machine Upright Row</h5>
                                <a href="https://www.muscleandstrength.com/exercises/smith-machine-upright-row.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="334" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>



                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="335" data-image="gifs/Barbell-Front-Raise.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Barbell-Front-Raise.mp4" type="video/mp4"> Your browser does not
                                support the video tag.
                            </video>


                            <div class="card-body">
                                <h5 class="card-title">Barbell Front Raise</h5>
                                <a href="https://www.muscleandstrength.com/exercises/barbell-front-raise.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="335" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>



                </div>

                <br> <br>
                <!-- row19 - Back -->
                <div class="row">


                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="336" data-image="gifs/Machine-Lateral-Raise.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Machine-Lateral-Raise.mp4" type="video/mp4"> Your browser does not
                                support the video tag.
                            </video>


                            <div class="card-body">
                                <h5 class="card-title">Machine Lateral Raise</h5>
                                <a href="https://www.muscleandstrength.com/exercises/machine-lateral-raise.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="336" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="337"
                            data-image="gifs/Weight-Plate-Front-Raise.png">


                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Weight-Plate-Front-Raise.mp4" type="video/mp4"> Your browser does
                                not support the video tag.
                            </video>

                            <div class="card-body">
                                <h5 class="card-title">Weight Plate Front Raise</h5>
                                <a href="https://www.muscleandstrength.com/exercises/weight-plate-front-raise.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="337" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="338" data-image="logo.jpg">
                            <img src="https://cdn.muscleandstrength.com/sites/default/files/styles/800x500/public/one-arm-dumbbell-lateral-raise.jpg?itok=EcNTbfVi"
                                class="card-img-top" alt="One-Arm Dumbbell Lateral Raise">
                            <div class="card-body">
                                <h5 class="card-title">One-Arm Dumbbell Lateral Raise</h5>
                                <a href="https://www.muscleandstrength.com/exercises/one-arm-dumbbell-lateral-raise.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="338" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>



                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="340" data-image="gifs/Dumbbell-Upright-Row.png">





                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Dumbbell-Upright-Row.mp4" type="video/mp4"> Your browser does not
                                support the video tag.
                            </video>


                            <div class="card-body">
                                <h5 class="card-title">Dumbbell Upright Row</h5>
                                <a href="https://www.muscleandstrength.com/exercises/dumbbell-upright-row.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="340" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>



                </div>

                <br> <br>
                <!-- row20 - Back -->
                <div class="row">


                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="342"
                            data-image="gifs/BentOver-Low-Pulley-Rear-Delt-Fly.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/BentOver-Low-Pulley-Rear-Delt-Fly.mp4" type="video/mp4"> Your
                                browser does not support the video tag.
                            </video>




                            <div class="card-body">
                                <h5 class="card-title">Bent Over Low Pulley Rear Delt Fly</h5>
                                <a href="https://www.muscleandstrength.com/exercises/bent-over-cable-rear-delt-fly"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="342" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>


                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="344" data-image="logo.jpg">
                            <img src="https://cdn.muscleandstrength.com/sites/default/files/kettlebell-halo.jpg"
                                class="card-img-top" alt="Kettlebell Halo">
                            <div class="card-body">
                                <h5 class="card-title">Kettlebell Halo</h5>
                                <a href="https://www.muscleandstrength.com/exercises/kettlebell-halo"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="344" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="345" data-image="logo.jpg">
                            <img src="https://cdn.muscleandstrength.com/sites/default/files/single-arm-landmine-press.jpg"
                                class="card-img-top" alt="Single Arm Landmine Press">
                            <div class="card-body">
                                <h5 class="card-title">Single Arm Landmine Press</h5>
                                <a href="https://www.muscleandstrength.com/exercises/single-arm-landmine-press"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="345" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="346" data-image="logo.jpg">
                            <img src="https://cdn.muscleandstrength.com/sites/default/files/push-press.jpg"
                                class="card-img-top" alt="Push Press">
                            <div class="card-body">
                                <h5 class="card-title">Push Press</h5>
                                <a href="https://www.muscleandstrength.com/exercises/push-press" class="btn btn-primary"
                                    target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="346" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>



                </div>


                <br> <br>
                <!-- row22 - Back -->
                <div class="row">

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="347" data-image="logo.jpg">
                            <img src="https://cdn.muscleandstrength.com/sites/default/files/styles/800x500/public/incline-reverse-dumbbell-fly.jpg?itok=fQnCMzcz"
                                class="card-img-top" alt="Incline Rear Delt Fly">
                            <div class="card-body">
                                <h5 class="card-title">Incline Rear Delt Fly</h5>
                                <a href="https://www.muscleandstrength.com/exercises/dumbbell-reverse-fly-on-incline-bench.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="347" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="348" data-image="logo.jpg">
                            <img src="https://cdn.muscleandstrength.com/sites/default/files/lateral-raise-partials.jpg"
                                class="card-img-top" alt="Lateral Raise Partials">
                            <div class="card-body">
                                <h5 class="card-title">Lateral Raise Partials</h5>
                                <a href="https://www.muscleandstrength.com/exercises/lateral-raise-partials"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="348" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="349" data-image="logo.jpg">
                            <img src="https://cdn.muscleandstrength.com/sites/default/files/seated-alternating-dumbbell-press-thumb.jpg"
                                class="card-img-top" alt="Alternate Seated Dumbbell Press">
                            <div class="card-body">
                                <h5 class="card-title">Alternate Seated Dumbbell Press</h5>
                                <a href="https://www.muscleandstrength.com/exercises/alternate-seated-dumbbell-press.html"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="349" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="350"
                            data-image="gifs/Half-Kneeling-Landmine-Press.png">





                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Half-Kneeling-Landmine-Press.mp4" type="video/mp4"> Your browser
                                does not support the video tag.
                            </video>




                            <div class="card-body">
                                <h5 class="card-title">Half Kneeling Landmine Press</h5>
                                <a href="https://www.muscleandstrength.com/exercises/half-kneeling-landmine-press"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="350" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <br> <br>
                <!-- row23 - Back -->
                <div class="row">


                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="353" data-image="gifs/Banded-Lateral-Raise.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/Banded-Lateral-Raise.mp4" type="video/mp4"> Your browser does not
                                support the video tag.
                            </video>




                            <div class="card-body">
                                <h5 class="card-title">Banded Lateral Raise</h5>
                                <a href="https://www.muscleandstrength.com/exercises/banded-lateral-raise"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="353" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>



                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="4000"
                            data-image="gifs/cable-standing-shoulders-press.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/cable-standing-shoulders-press.mp4" type="video/mp4"> Your browser
                                does not support the video tag.
                            </video>




                            <div class="card-body">
                                <h5 class="card-title">Cable Standing Shoulders Press</h5>
                                <a href="https://www.muscleandstrength.com/exercises/banded-lateral-raise"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="4000" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>




                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="4001"
                            data-image="gifs/cable-kneeling-shoulders-hammer.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/cable-kneeling-shoulders-hammer.mp4" type="video/mp4"> Your browser
                                does not support the video tag.
                            </video>




                            <div class="card-body">
                                <h5 class="card-title">Cable Kneeling Shoulders Hammer</h5>
                                <a href="https://www.muscleandstrength.com/exercises/banded-lateral-raise"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="4001" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>




                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="4002"
                            data-image="gifs/cable-shoulder-single-arm-front.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/cable-shoulder-single-arm-front.mp4" type="video/mp4"> Your browser
                                does not support the video tag.
                            </video>




                            <div class="card-body">
                                <h5 class="card-title">Cable Shoulder Single Arm Front Raise</h5>
                                <a href="https://www.muscleandstrength.com/exercises/banded-lateral-raise"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="4002" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>

                </div>




                <br> <br>
                <!-- row23 - Back -->
                <div class="row">



                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                        <div class="card exercise-card" data-exercise="4003"
                            data-image="gifs/cable-shoulder-90-degrees-internal-rotation.png">



                            <video class="card-img-top" autoplay muted loop playsinline>
                                <source src="videos/cable-shoulder-90-degrees-internal-rotation.mp4" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>




                            <div class="card-body">
                                <h5 class="card-title">Cable Shoulder 90 Degrees </h5>
                                <a href="https://www.muscleandstrength.com/exercises/banded-lateral-raise"
                                    class="btn btn-primary" target="_blank">Watch Video</a>
                            </div>
                        </div>
                        <div class="exercise-table" data-exercise="4003" style="display: none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="sets1">SETS</label>
                                    <input type="number" id="sets1" name="sets" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="reps1">REPS</label>
                                    <input type="number" id="reps1" name="reps" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rpe1">RPE</label>
                                    <input type="number" id="rpe1" name="rpe" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="rest1">REST</label>
                                    <input type="text" id="rest1" name="rest" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label for="technique1">TECHNIQUE</label>
                                    <input type="text" id="technique1" name="technique" class="form-control">
                                </div>
                                <div class="col-md-12">
    
    
                                </div>
                            </div>
                        </div>
                    </div>


                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    </div>

                                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    </div>






                </div>

            </div>







        <!-- Legs ********** -->



        <div class="container-fluid exercise-content" data-exercise="Legs">



            <br> <br>
            <!-- row1 - Leg -->
            <div class="row">

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="355" data-image="gifs/resistance-band-lying-leg.png">



                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/resistance-band-lying-leg.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>



                        <div class="card-body">
                            <h5 class="card-title">Resistance Band Lying Leg</h5>
                            <a href="https://www.muscleandstrength.com/workouts/the-butt-builder.html"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="355" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="356" data-image="gifs/Resistance-Band-Standing.png">


                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/Resistance-Band-Standing.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>


                        <div class="card-body">
                            <h5 class="card-title">Resistance Band Standing </h5>
                            <a href="https://www.muscleandstrength.com/workouts/booty-burner-courtney-king-full-glute-workout"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="356" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="357"
                        data-image="gifs/resistance-band-lying-one-leg-.png">





                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/resistance-band-lying-one-leg-.mp4" type="video/mp4"> Your browser does
                            not support the video tag.
                        </video>


                        <div class="card-body">
                            <h5 class="card-title">Resistance Band Lying on leg curl</h5>
                            <a href="https://www.muscleandstrength.com/workouts/rp-21-glute-workout-program"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="357" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="358" data-image="gifs/Lever-LegExtension.png">



                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/Lever-LegExtension.mp4" type="video/mp4"> Your browser does not support
                            the video tag.
                        </video>



                        <div class="card-body">
                            <h5 class="card-title">Lever Leg Extension </h5>
                            <a href="https://www.muscleandstrength.com/workouts/8-week-knee-friendly-quad-workout"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="358" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <br> <br>
            <!-- row2 - leg -->
            <div class="row">

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="359" data-image="gifs/sled-leg-press-exercise.png">


                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/sled-leg-press-exercise.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>



                        <div class="card-body">
                            <h5 class="card-title">Sled Leg Press Exercise </h5>
                            <a href="https://www.muscleandstrength.com/workouts/2-weekly-workouts-for-larger-legs"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="359" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="360" data-image="gifs/sled-horizontal-leg-press.png">


                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/sled-horizontal-leg-press.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>



                        <div class="card-body">
                            <h5 class="card-title">Sled Horizontal Leg Press</h5>
                            <a href="https://www.muscleandstrength.com/workouts/8-week-wheels-workout"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="360" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="361"
                        data-image="gifs/sled-horizontal-single-leg-press.png">


                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/sled-horizontal-single-leg-press.mp4" type="video/mp4"> Your browser
                            does not support the video tag.
                        </video>



                        <div class="card-body">
                            <h5 class="card-title">Sled Horizontal Single Leg</h5>
                            <a href="https://www.muscleandstrength.com/workouts/38-beginner-leg-workout.html"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="361" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="362"
                        data-image="gifs/barbell-left-leg-reverse-lunge.png">


                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/barbell-left-leg-reverse-lunge.mp4" type="video/mp4"> Your browser does
                            not support the video tag.
                        </video>



                        <div class="card-body">
                            <h5 class="card-title">Barbell Left Leg Reverses</h5>
                            <a href="https://www.muscleandstrength.com/workouts/6-exercise-home-dumbbell-leg-workout"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="362" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <br> <br>
            <!-- row3 - Legs -->
            <div class="row">

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="363" data-image="gifs/LeverSeated-Leg-Curl.png">


                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/LeverSeated-Leg-Curl.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>



                        <div class="card-body">
                            <h5 class="card-title">Lever Seated Leg Curl </h5>
                            <a href="https://www.muscleandstrength.com/workouts/squat-workout-improved-size-strength"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="363" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="364" data-image="gifs/Sled-Horizontal-Leg-Press.png">


                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/Sled-Horizontal-Leg-Press.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>





                        <div class="card-body">
                            <h5 class="card-title">Sled Horizontal Leg Press</h5>
                            <a href="https://www.muscleandstrength.com/workouts/30-leg-growth-workout---3-week-cycle.html"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="364" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="365" data-image="gifs/lever-lying-leg-curl.png">



                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/lever-lying-leg-curl.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>


                        <div class="card-body">
                            <h5 class="card-title">Lever Lying Leg Curl </h5>
                            <a href="https://www.muscleandstrength.com/workouts/lower-body-blast-circuit-workout"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="365" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="366"
                        data-image="gifs/lever-single-leg-extension.png">


                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/lever-single-leg-extension.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>


                        <div class="card-body">
                            <h5 class="card-title">Lever Single Leg Extension </h5>
                            <a href="https://www.muscleandstrength.com/workouts/4-week-absolute-leg-carnage-workout"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="366" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <br> <br>
            <!-- row4 - Legs -->
            <div class="row">

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="367" data-image="gifs/sled-leg-press-calf-raise.png">


                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/sled-leg-press-calf-raise.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>


                        <div class="card-body">
                            <h5 class="card-title">Sled Leg Press Calf Raise</h5>
                            <a href="https://www.muscleandstrength.com/articles/build-bigger-squat-8-week-workout"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="367" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="368" data-image="gifs/sled-single-leg-press.png">



                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/sled-single-leg-press.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>




                        <div class="card-body">
                            <h5 class="card-title">Sled Single Leg Press Exercise</h5>
                            <a href="https://www.muscleandstrength.com/workouts/burn-to-grow-quad-workout"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="368" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="369" data-image="gifs/barbell-glute-bridge.png">


                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/barbell-glute-bridge.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>



                        <div class="card-body">
                            <h5 class="card-title">Barbell Glute Bridge</h5>
                            <a href="https://www.muscleandstrength.com/workouts/lsl-leg-day-workout"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="369" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="370" data-image="gifs/barbell-hip-thrust.png">



                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/barbell-hip-thrust.mp4" type="video/mp4"> Your browser does not support
                            the video tag.
                        </video>




                        <div class="card-body">
                            <h5 class="card-title">Barbell Hip Thrust</h5>
                            <a href="https://www.muscleandstrength.com/workouts/20-rep-quad-hamstring-shock-workout"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="370" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <br> <br>
            <!-- row5 - Legs -->
            <div class="row">

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="371" data-image="gifs/barbell-front-squat.png">



                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/barbell-front-squat.mp4" type="video/mp4"> Your browser does not support
                            the video tag.
                        </video>



                        <div class="card-body">
                            <h5 class="card-title">Barbell Front Squat - Bar</h5>
                            <a href="https://www.muscleandstrength.com/workouts/4-week-leg-lashing-blast-workout-program"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="371" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="372" data-image="gifs/barbell-legs.png">


                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/barbell-legs.mp4" type="video/mp4"> Your browser does not support the
                            video tag.
                        </video>


                        <div class="card-body">
                            <h5 class="card-title">Barbell For Legs </h5>
                            <a href="https://www.muscleandstrength.com/workouts/the-leg-gauntlet-by-stephanie-foley.html"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="372" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="373"
                        data-image="gifs/doing-barbell-kneeling-squat.png">



                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/doing-barbell-kneeling-squat.mp4" type="video/mp4"> Your browser does
                            not support the video tag.
                        </video>


                        <div class="card-body">
                            <h5 class="card-title">Barbell Kneeling Squat</h5>
                            <a href="https://www.muscleandstrength.com/workouts/power-muscle-burn-leg-workout.html"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="373" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="375" data-image="gifs/barbell-narrow-squat.png">



                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/barbell-narrow-squat.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>



                        <div class="card-body">
                            <h5 class="card-title">Barbell Narrow Squat</h5>
                            <a href="https://www.muscleandstrength.com/workouts/quad-destroyer-squat-workout"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="375" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>



            </div>

            <br> <br>
            <!-- row6 - Legs -->
            <div class="row">


                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="376" data-image="gifs/barbell-step-up.png">



                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/barbell-step-up.mp4" type="video/mp4"> Your browser does not support the
                            video tag.
                        </video>



                        <div class="card-body">
                            <h5 class="card-title">Barbell Step Up</h5>
                            <a href="https://www.muscleandstrength.com/workouts/leg-carnage-quad-hamstring-workout"
                                class="btn btn-primary" target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="376" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="377" data-image="gifs/seated-lever-hip.png">


                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/seated-lever-hip.mp4" type="video/mp4"> Your browser does not support
                            the video tag.
                        </video>





                        <div class="card-body">
                            <h5 class="card-title">Seated Lever Hip </h5>
                            <a href="https://www.muscleandstrength.com/workouts/mpp-day-5" class="btn btn-primary"
                                target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="377" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>





                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="378"
                        data-image="gifs/seated-lever-hip-adduction.png">


                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/seated-lever-hip-adduction.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>





                        <div class="card-body">
                            <h5 class="card-title">Seated Lever Hip Adduction </h5>
                            <a href="https://www.muscleandstrength.com/workouts/mpp-day-5" class="btn btn-primary"
                                target="_blank">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="378" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>



                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                </div>




            </div>
        </div>
        <br> <br>


        <!-- ABS -->

        <div class="container-fluid exercise-content" data-exercise="ABS">



            <!-- row1 - ABS -->
            <div class="row">

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="400" data-image="gifs/decline-sit-up.png">




                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/decline-sit-up.mp4" type="video/mp4"> Your browser does not support the
                            video tag.
                        </video>



                        <div class="card-body">
                            <h5 class="card-title">Decline Sit Up</h5>
                            <a href="......" class="btn btn-primary">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="400" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="401" data-image="gifs/decline-reverse-crunch.png">



                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/decline-reverse-crunch.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>

                        <div class="card-body">
                            <h5 class="card-title">Decline Reverse Crunch</h5>
                            <a href="......" class="btn btn-primary">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="401" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="402" data-image="gifs/dumbbell-weighted-crunch.png">


                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/dumbbell-weighted-crunch.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>


                        <div class="card-body">
                            <h5 class="card-title">Dumbbell Weighted Crunch</h5>
                            <a href="......" class="btn btn-primary">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="402" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="403" data-image="gifs/hanging-leg-raise.png">



                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/hanging-leg-raise.mp4" type="video/mp4"> Your browser does not support
                            the video tag.
                        </video>




                        <div class="card-body">
                            <h5 class="card-title">Hanging Leg Raise</h5>
                            <a href="......" class="btn btn-primary">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="403" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <br> <br>
            <!-- row2 - ABS -->
            <div class="row">

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="404" data-image="gifs/kneeling-cable-crunch.png">



                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/kneeling-cable-crunch.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>



                        <div class="card-body">
                            <h5 class="card-title">Kneeling Cable Crunch</h5>
                            <a href="......" class="btn btn-primary">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="404" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="405" data-image="gifs/lever-crunch.png">


                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/lever-crunch.mp4" type="video/mp4"> Your browser does not support the
                            video tag.
                        </video>



                        <div class="card-body">
                            <h5 class="card-title">Lever Crunch Exercise</h5>
                            <a href="......" class="btn btn-primary">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="405" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="406" data-image="gifs/captains-chair-leg-raise.png">



                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/captains-chair-leg-raise.mp4" type="video/mp4"> Your browser does not
                            support the video tag.
                        </video>



                        <div class="card-body">
                            <h5 class="card-title">Captains Chair Leg Raise</h5>
                            <a href="......" class="btn btn-primary">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="406" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                    <div class="card exercise-card" data-exercise="407" data-image="gifs/lying-leg-raise.png">



                        <video class="card-img-top" autoplay muted loop playsinline>
                            <source src="videos/lying-leg-raise.mp4" type="video/mp4"> Your browser does not support the
                            video tag.
                        </video>

                        <div class="card-body">
                            <h5 class="card-title">Lying Leg Raise </h5>
                            <a href="......" class="btn btn-primary">Watch Video</a>
                        </div>
                    </div>
                    <div class="exercise-table" data-exercise="407" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">

                                <label for="sets1">SETS</label>
                                <input type="number" id="sets1" name="sets" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="reps1">REPS</label>
                                <input type="number" id="reps1" name="reps" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rpe1">RPE</label>
                                <input type="number" id="rpe1" name="rpe" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="rest1">REST</label>
                                <input type="text" id="rest1" name="rest" class="form-control">
                            </div>
                            <div class="col-md-12">

                                <label for="technique1">TECHNIQUE</label>
                                <input type="text" id="technique1" name="technique" class="form-control">
                            </div>
                            <div class="col-md-12">



                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <br> <br>
            <!-- row3 - ABS -->
            <div class="row">

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                </div>



                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                </div>


                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                </div>

                                                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                </div>


            </div>

        </div>









        <!-- WarmUp -->


        <div class="container-fluid exercise-content" data-exercise="WarmUp">

            <div class="row">

                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                <div class="card exercise-card" data-exercise="409" data-image="gifs/high-knee-taps.png">




                    <video class="card-img-top" autoplay muted loop playsinline>
                        <source src="videos/high-knee-taps.mp4" type="video/mp4"> Your browser does not support the
                        video tag.
                    </video>


                    <div class="card-body">
                        <h5 class="card-title">High Knee-Taps</h5>
                        <a href="......" class="btn btn-primary">Watch Video</a>
                    </div>
                </div>
                <div class="exercise-table" data-exercise="409" style="display: none;">
                    <div class="row">
                        <div class="col-md-12">

                            <label for="sets1">SETS</label>
                            <input type="number" id="sets1" name="sets" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="reps1">REPS</label>
                            <input type="number" id="reps1" name="reps" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rpe1">RPE</label>
                            <input type="number" id="rpe1" name="rpe" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rest1">REST</label>
                            <input type="text" id="rest1" name="rest" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="technique1">TECHNIQUE</label>
                            <input type="text" id="technique1" name="technique" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="image1">IMAGE</label>

                        </div>
                    </div>
                </div>
            </div>

                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                <div class="card exercise-card" data-exercise="410" data-image="gifs/jump-rope-cardio.png">



                    <video class="card-img-top" autoplay muted loop playsinline>
                        <source src="videos/jump-rope-cardio.mp4" type="video/mp4"> Your browser does not support the
                        video tag.
                    </video>



                    <div class="card-body">
                        <h5 class="card-title">Jump Rope Cardio </h5>
                        <a href="......" class="btn btn-primary">Watch Video</a>
                    </div>
                </div>
                <div class="exercise-table" data-exercise="410" style="display: none;">
                    <div class="row">
                        <div class="col-md-12">

                            <label for="sets1">SETS</label>
                            <input type="number" id="sets1" name="sets" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="reps1">REPS</label>
                            <input type="number" id="reps1" name="reps" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rpe1">RPE</label>
                            <input type="number" id="rpe1" name="rpe" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rest1">REST</label>
                            <input type="text" id="rest1" name="rest" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="technique1">TECHNIQUE</label>
                            <input type="text" id="technique1" name="technique" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="image1">IMAGE</label>

                        </div>
                    </div>
                </div>
            </div>

                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                <div class="card exercise-card" data-exercise="411" data-image="gifs/side-lunge.png">



                    <video class="card-img-top" autoplay muted loop playsinline>
                        <source src="videos/side-lunge.mp4" type="video/mp4"> Your browser does not support the video
                        tag.
                    </video>



                    <div class="card-body">
                        <h5 class="card-title">Side Lunge </h5>
                        <a href="......" class="btn btn-primary">Watch Video</a>
                    </div>
                </div>
                <div class="exercise-table" data-exercise="411" style="display: none;">
                    <div class="row">
                        <div class="col-md-12">

                            <label for="sets1">SETS</label>
                            <input type="number" id="sets1" name="sets" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="reps1">REPS</label>
                            <input type="number" id="reps1" name="reps" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rpe1">RPE</label>
                            <input type="number" id="rpe1" name="rpe" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rest1">REST</label>
                            <input type="text" id="rest1" name="rest" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="technique1">TECHNIQUE</label>
                            <input type="text" id="technique1" name="technique" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="image1">IMAGE</label>

                        </div>
                    </div>
                </div>
            </div>




                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                <div class="card exercise-card" data-exercise="412" data-image="gis/cat-cow.png">



                    <video class="card-img-top" autoplay muted loop playsinline>
                        <source src="videos/cat-cow.mp4" type="video/mp4"> Your browser does not support the video tag.
                    </video>



                    <div class="card-body">
                        <h5 class="card-title">Cat Cow Stretching </h5>
                        <a href="......" class="btn btn-primary">Watch Video</a>
                    </div>
                </div>
                <div class="exercise-table" data-exercise="412" style="display: none;">
                    <div class="row">
                        <div class="col-md-12">

                            <label for="sets1">SETS</label>
                            <input type="number" id="sets1" name="sets" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="reps1">REPS</label>
                            <input type="number" id="reps1" name="reps" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rpe1">RPE</label>
                            <input type="number" id="rpe1" name="rpe" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rest1">REST</label>
                            <input type="text" id="rest1" name="rest" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="technique1">TECHNIQUE</label>
                            <input type="text" id="technique1" name="technique" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="image1">IMAGE</label>

                        </div>
                    </div>
                </div>
            </div>



        </div>

        <br> <br>
        <!-- row4 - ABS -->
        <div class="row">

                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                <div class="card exercise-card" data-exercise="413" data-image="gifs/rear-deltoid-shoulders.png">


                    <video class="card-img-top" autoplay muted loop playsinline>
                        <source src="videos/rear-deltoid-shoulders.mp4" type="video/mp4"> Your browser does not support
                        the video tag.
                    </video>



                    <div class="card-body">
                        <h5 class="card-title">Rear Deltoid Shoulders</h5>
                        <a href="......" class="btn btn-primary">Watch Video</a>
                    </div>
                </div>
                <div class="exercise-table" data-exercise="413" style="display: none;">
                    <div class="row">
                        <div class="col-md-12">

                            <label for="sets1">SETS</label>
                            <input type="number" id="sets1" name="sets" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="reps1">REPS</label>
                            <input type="number" id="reps1" name="reps" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rpe1">RPE</label>
                            <input type="number" id="rpe1" name="rpe" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rest1">REST</label>
                            <input type="text" id="rest1" name="rest" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="technique1">TECHNIQUE</label>
                            <input type="text" id="technique1" name="technique" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="image1">IMAGE</label>

                        </div>
                    </div>
                </div>
            </div>

                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                <div class="card exercise-card" data-exercise="414" data-image="gifs/side-split-squats.png">


                    <video class="card-img-top" autoplay muted loop playsinline>
                        <source src="videos/side-split-squats.mp4" type="video/mp4"> Your browser does not support the
                        video tag.
                    </video>



                    <div class="card-body">
                        <h5 class="card-title">Side Split Squats</h5>
                        <a href="......" class="btn btn-primary">Watch Video</a>
                    </div>
                </div>
                <div class="exercise-table" data-exercise="414" style="display: none;">
                    <div class="row">
                        <div class="col-md-12">

                            <label for="sets1">SETS</label>
                            <input type="number" id="sets1" name="sets" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="reps1">REPS</label>
                            <input type="number" id="reps1" name="reps" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rpe1">RPE</label>
                            <input type="number" id="rpe1" name="rpe" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rest1">REST</label>
                            <input type="text" id="rest1" name="rest" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="technique1">TECHNIQUE</label>
                            <input type="text" id="technique1" name="technique" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="image1">IMAGE</label>

                        </div>
                    </div>
                </div>
            </div>

                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                <div class="card exercise-card" data-exercise="415" data-image="gis/flutter-kicks.png">



                    <video class="card-img-top" autoplay muted loop playsinline>
                        <source src="videos/flutter-kicks.mp4" type="video/mp4"> Your browser does not support the video
                        tag.
                    </video>



                    <div class="card-body">
                        <h5 class="card-title">Flutter Kicks</h5>
                        <a href="......" class="btn btn-primary">Watch Video</a>
                    </div>
                </div>
                <div class="exercise-table" data-exercise="415" style="display: none;">
                    <div class="row">
                        <div class="col-md-12">

                            <label for="sets1">SETS</label>
                            <input type="number" id="sets1" name="sets" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="reps1">REPS</label>
                            <input type="number" id="reps1" name="reps" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rpe1">RPE</label>
                            <input type="number" id="rpe1" name="rpe" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rest1">REST</label>
                            <input type="text" id="rest1" name="rest" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="technique1">TECHNIQUE</label>
                            <input type="text" id="technique1" name="technique" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="image1">IMAGE</label>

                        </div>
                    </div>
                </div>
            </div>


                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                <div class="card exercise-card" data-exercise="416" data-image="gifs/bird-dog.png">



                    <video class="card-img-top" autoplay muted loop playsinline>
                        <source src="videos/bird-dog.mp4" type="video/mp4"> Your browser does not support the video tag.
                    </video>


                    <div class="card-body">
                        <h5 class="card-title">Bird Dog</h5>
                        <a href="......" class="btn btn-primary">Watch Video</a>
                    </div>
                </div>
                <div class="exercise-table" data-exercise="416" style="display: none;">
                    <div class="row">
                        <div class="col-md-12">

                            <label for="sets1">SETS</label>
                            <input type="number" id="sets1" name="sets" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="reps1">REPS</label>
                            <input type="number" id="reps1" name="reps" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rpe1">RPE</label>
                            <input type="number" id="rpe1" name="rpe" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rest1">REST</label>
                            <input type="text" id="rest1" name="rest" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="technique1">TECHNIQUE</label>
                            <input type="text" id="technique1" name="technique" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="image1">IMAGE</label>

                        </div>
                    </div>
                </div>
            </div>



        </div>

        <br> <br>
        <!-- row5 - ABS -->
        <div class="row">


                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                <div class="card exercise-card" data-exercise="417" data-image="gifs/hip-flexor-stretching.png">


                    <video class="card-img-top" autoplay muted loop playsinline>
                        <source src="videos/hip-flexor-stretching.mp4" type="video/mp4"> Your browser does not support
                        the video tag.
                    </video>



                    <div class="card-body">
                        <h5 class="card-title">Hip Flexor Stretching</h5>
                        <a href="......" class="btn btn-primary">Watch Video</a>
                    </div>
                </div>
                <div class="exercise-table" data-exercise="417" style="display: none;">
                    <div class="row">
                        <div class="col-md-12">

                            <label for="sets1">SETS</label>
                            <input type="number" id="sets1" name="sets" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="reps1">REPS</label>
                            <input type="number" id="reps1" name="reps" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rpe1">RPE</label>
                            <input type="number" id="rpe1" name="rpe" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rest1">REST</label>
                            <input type="text" id="rest1" name="rest" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="technique1">TECHNIQUE</label>
                            <input type="text" id="technique1" name="technique" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="image1">IMAGE</label>

                        </div>
                    </div>
                </div>
            </div>

                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
                <div class="card exercise-card" data-exercise="418" data-image="gifs/childs-pose-back.png">



                    <video class="card-img-top" autoplay muted loop playsinline>
                        <source src="videos/childs-pose-back.mp4" type="video/mp4"> Your browser does not support the
                        video tag.
                    </video>

                    <div class="card-body">
                        <h5 class="card-title">Childs Pose Back Stretching</h5>
                        <a href="......" class="btn btn-primary">Watch Video</a>
                    </div>
                </div>
                <div class="exercise-table" data-exercise="418" style="display: none;">
                    <div class="row">
                        <div class="col-md-12">

                            <label for="sets1">SETS</label>
                            <input type="number" id="sets1" name="sets" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="reps1">REPS</label>
                            <input type="number" id="reps1" name="reps" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rpe1">RPE</label>
                            <input type="number" id="rpe1" name="rpe" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="rest1">REST</label>
                            <input type="text" id="rest1" name="rest" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="technique1">TECHNIQUE</label>
                            <input type="text" id="technique1" name="technique" class="form-control">
                        </div>
                        <div class="col-md-12">

                            <label for="image1">IMAGE</label>

                        </div>
                    </div>
                </div>
            </div>

                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
            </div>


                                                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exercise_col">
            </div>
        </div>
    </div>
</div>
</div>













        <!--</form>
        </div>--> <!-- Closing div for card-body -->
        <!--</div>--> <!-- Closing div for trainingSection1 -->
        <!--</div>--> <!-- Closing div for trainingContainer -->
        <!--</div>--> <!-- Closing div for container -->
    </section> <!-- Closing section for first_day -->


    <!-- second day -->

    <section id="second_day" style="display:none"> 
        <div class="container mt-5">
            <div id="trainingContainer">
                <div id="trainingSection2" class="trainingSection">
                    <div class="card-header">
                        <!-- Start: Day Selector -->
                        <!-- End: Day Selector -->

                        <h2 id="trainingHeader2"> [Select Exercise]</h2>
                        <select class="form-control exerciseSelector" id="exerciseSelector2">
                            <option value="Choose Exercise" selected>Choose Exercise ...</option>
                            <option value="Chest">Chest</option>
                            <option value="Triceps">Triceps</option>
                            <option value="Back">Back</option>
                            <option value="Biceps">Biceps</option>
                            <option value="Legs">Legs</option>
                            <option value="Shoulders">Shoulders</option>
                        </select>
                    </div>
                    <div class="card-body" style="display:none">
                        <form id="trainingForm1">
                            <div id="imageGallery2" class="row">
                                <div class="col-12">
                                    <h3>Choose Exercises:</h3>
                                </div>
                                <div class="container-fluid exercise-content" data-exercise="Chest">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="card exercise-card" data-exercise="1" data-image="logo.jpg">
                                                <img src="logo.jpg" class="card-img-top" alt="Dumbbell Bench Press">
                                                <div class="card-body" style="display:none">
                                                    <h5 class="card-title">Dumbbell Bench Press</h5>
                                                    <a href="https://www.muscleandstrength.com/exercises/dumbbell-bench-press.html"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="1" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets1">SETS</label>
                                                        <input type="number" id="sets1" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps1">REPS</label>
                                                        <input type="number" id="reps1" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe1">RPE</label>
                                                        <input type="number" id="rpe1" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest1">REST</label>
                                                        <input type="text" id="rest1" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique1">TECHNIQUE</label>
                                                        <input type="text" id="technique1" name="technique"
                                                            class="form-control">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card exercise-card" data-exercise="2" data-image="logo.jpg">
                                                <img src="logo.jpg" class="card-img-top" alt="Chest Dip">
                                                <div class="card-body">
                                                    <h5 class="card-title">Chest Dip</h5>
                                                    <a href="https://www.muscleandstrength.com/exercises/chest-dip.html"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="2" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets2">SETS</label>
                                                        <input type="number" id="sets2" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps2">REPS</label>
                                                        <input type="number" id="reps2" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe2">RPE</label>
                                                        <input type="number" id="rpe2" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest2">REST</label>
                                                        <input type="text" id="rest2" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique2">TECHNIQUE</label>
                                                        <input type="text" id="technique2" name="technique"
                                                            class="form-control">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card exercise-card" data-exercise="3" data-image="logo.jpg">
                                                <img src="logo.jpg" class="card-img-top" alt="Dumbbell Bench Press">
                                                <div class="card-body">
                                                    <h5 class="card-title">Dumbbell Bench Press</h5>
                                                    <a href="https://www.muscleandstrength.com/exercises/dumbbell-bench-press.html"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="3" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets3">SETS</label>
                                                        <input type="number" id="sets3" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps3">REPS</label>
                                                        <input type="number" id="reps3" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe3">RPE</label>
                                                        <input type="number" id="rpe3" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest3">REST</label>
                                                        <input type="text" id="rest3" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique3">TECHNIQUE</label>
                                                        <input type="text" id="technique3" name="technique"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">

                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card exercise-card" data-exercise="4" data-image="logo.jpg">
                                                <img src="logo.jpg" class="card-img-top" alt="Chest Dip">
                                                <div class="card-body">
                                                    <h5 class="card-title">Chest Dip</h5>
                                                    <a href="https://www.muscleandstrength.com/exercises/chest-dip.html"
                                                        class="btn btn-primary">Watch Video</a>
                                                </div>
                                            </div>
                                            <div class="exercise-table" data-exercise="4" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="sets4">SETS</label>
                                                        <input type="number" id="sets4" name="sets"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="reps4">REPS</label>
                                                        <input type="number" id="reps4" name="reps"
                                                            class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rpe4">RPE</label>
                                                        <input type="number" id="rpe4" name="rpe" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="rest4">REST</label>
                                                        <input type="text" id="rest4" name="rest" class="form-control">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label for="technique4">TECHNIQUE</label>
                                                        <input type="text" id="technique4" name="technique"
                                                            class="form-control">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- More exercise content blocks can be added here -->
                            </div> <!-- Closing div for imageGallery1 -->
                        </form>


                </div> <!-- Closing div for container -->
        </div> <!-- Closing div for container -->

        </div> <!-- Closing div for container -->

            </div> <!-- Closing div for trainingContainer -->
            </section> <!-- Closing section for first_day -->


            <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9" id="buttons_sec">

            <!-- 
            <button id="duplicateSectionBtn" class="btn btn-primary">Add New Day</button>
-->








<!-- 👇 BEGIN: Custom Upload Training Section -->
<div class="container" id="customUploadTrainingSection" style="margin-top: 40px; border: 2px dashed #ccc; padding: 20px; border-radius: 10px;">
    <h2><i class="uil uil-upload"></i> Add Custom Upload Exercise</h2>
    
    <!-- Image Upload -->
    <div class="form-group">
        <label for="customExerciseImageUpload">Upload Exercise Image</label>
        <input type="file" id="customExerciseImageUpload" class="form-control" accept="image/*">
        <div class="image-preview-container" style="margin-top: 10px;">
            <img id="customExerciseImagePreview" src="" style="max-width: 300px; display: none; border: 1px solid #ccc; padding: 5px;">
        </div>
    </div>
    
    <!-- Training Name Input -->
    <div class="form-group">
        <label for="customUploadTrainingName">Training Name</label>
        <input type="text" id="customUploadTrainingName" class="form-control" placeholder="Enter custom training name">
    </div>
    
    <!-- Video Options -->
    <div class="form-group">
        <label>Exercise Video</label>
        <div class="input-group" style="margin-bottom: 10px;">
            <input type="text" id="customExerciseVideoUrl" class="form-control" placeholder="Or enter video URL">
            <span class="input-group-btn">
                <button class="btn btn-default" onclick="document.getElementById('customExerciseVideoUpload').click()">Upload</button>
                <input type="file" id="customExerciseVideoUpload" style="display: none;" accept="video/*">
            </span>
        </div>
        <video id="customExerciseVideoPreview" controls style="max-width: 300px; display: none;"></video>
    </div>
    
    <!-- Sets/Reps/RPE/Rest/Technique -->
    <div class="form-group row">
        <div class="col-md-12">
            <label for="sets_custom_upload">SETS</label>
            <input type="number" id="sets_custom_upload" name="sets" class="form-control">
        </div>
        <div class="col-md-12">
            <label for="reps_custom_upload">REPS</label>
            <input type="number" id="reps_custom_upload" name="reps" class="form-control">
        </div>
        <div class="col-md-12">
            <label for="rpe_custom_upload">RPE</label>
            <input type="number" id="rpe_custom_upload" name="rpe" class="form-control">
        </div>
        <div class="col-md-12">
            <label for="rest_custom_upload">REST</label>
            <input type="text" id="rest_custom_upload" name="rest" class="form-control">
        </div>
        <div class="col-md-12">
            <label for="technique_custom_upload">TECHNIQUE</label>
            <input type="text" id="technique_custom_upload" name="technique" class="form-control">
        </div>
    </div>
    
    <!-- Add and Clear Buttons -->
    <div class="form-group">
        <button id="addCustomUploadBtn" class="btn btn-success">
            <i class="uil uil-plus-circle"></i> Add Exercise
        </button>
        <button id="clearCustomUploadBtn" class="btn btn-default" style="margin-left: 10px;">
            <i class="uil uil-trash-alt"></i> Clear Form
        </button>
    </div>
    
    <!-- Added Exercises List -->
    <div id="customUploadedExercises" style="margin-top: 20px;"></div>
</div>
<!-- 👆 END: Custom Upload Training Section -->




<button id="nextDayBtn" class="btn btn-primary mt-3">Next Day</button>
<button id="sendDataBtn" class="btn btn-primary mt-3" onclick="sendData()">Send Data</button>
</div>





<style>


#gymplan-sec{right:7%}


#buttons_sec{margin-left: 92px;
    margin-top: 40px;}



#exercise_col{margin: auto;
  display: flex;
  justify-content: center;
  text-align: center;
  padding-left: 100px;
  padding-right: 100px;}


  .card-img-top{max-width: 244px !important;
    height: 288.35px; min-height:288.35px}

    #exercise_col {
    display: flex;
    flex-direction: column;
}

.exercise-card {
    margin-bottom: 10px; /* Add some space between the card and the table */
}

.exercise-table {
    order: 1; /* Ensures .exercise-table is displayed after .exercise-card */
    display: block; /* Change display to block when you want to show it */
}

@media only screen and (max-width: 370px) {


.card-img-top{margin-left: -70px;}

}


.exercise-card{text-align: center;
    margin: auto;
    display: table;
    width: 100%;
    text-align: center;
    margin: auto;
    display: table;
    width: 100%;}

    .exercise-content{margin-right: auto!important;
    margin-left: auto!important;
    padding: 0!important;}


    .exercise-table{    width: 100%;
    max-width: 100%;
    margin-left: 70px;
    margin-top: 21px;}

    @media only screen and (max-width: 1000px) {

    .exercise-table{margin-left: 0;
        margin-top: 21px;}

    }

</style>


<script>
const PEXELS_API_KEY = 'EIPuerqgvVbPftW2OlBjCTGTkdLiZ4CVEjX80CUKYqhYlrVWXRp4sJen';

function sendData() {
    const allSections = document.querySelectorAll('.trainingSection');
    const allData = [];
    const trainingType = document.getElementById('trainingType')?.value || "Custom Training Plan";

    allSections.forEach(section => {
        const selectedCards = section.querySelectorAll('.exercise-card.selected');
        if (selectedCards.length > 0) {
            const sectionData = [];
            selectedCards.forEach(card => {
                const exerciseName = card.querySelector('.card-title').textContent;
                const exerciseImage = card.getAttribute('data-image');
                const exerciseTable = card.nextElementSibling;
                const videoElement = card.querySelector('video source');
                let videoSrc = videoElement ? videoElement.getAttribute('src') : '';
                const videoInput = card.querySelector('.video-input');
                if (videoInput && videoInput.value.trim() !== '') {
                    videoSrc = videoInput.value.trim();
                }
                const inputs = exerciseTable.querySelectorAll('input');
                const data = {
                    exercise: exerciseName,
                    image: exerciseImage,
                    video: videoSrc
                };
                inputs.forEach(input => {
                    if (input.name !== 'video') {
                        data[input.name] = input.value;
                    }
                });
                sectionData.push(data);
            });

            const daySelector = section.querySelector('.daySelector');
            const selectedDay = daySelector ? daySelector.value : "Day";
            const exerciseSelector = section.querySelector('.exerciseSelector');
            const selectedExercise = exerciseSelector ? exerciseSelector.options[exerciseSelector.selectedIndex].text : "Custom Exercise";
            allData.push({
                day: selectedDay,
                exercise: selectedExercise,
                extra: "Standard Exercise",
                data: sectionData
            });
        }
    });

    const customItem = document.querySelector('#customTrainingSection');
    if (customItem && customItem.classList.contains('selected')) {
        const customData = [];
        const image = customItem.querySelector('.selected-image')?.getAttribute('src') || '';
        const name = customItem.querySelector('#customTrainingName')?.value || 'Custom Exercise';
        const sets = customItem.querySelector('#sets_custom')?.value || "3";
        const reps = customItem.querySelector('#reps_custom')?.value || "10";
        const rpe = customItem.querySelector('#rpe_custom')?.value || "7";
        const rest = customItem.querySelector('#rest_custom')?.value || "60 sec";
        const technique = customItem.querySelector('#technique_custom')?.value || "";
        customData.push({
            exercise: name,
            image: image,
            video: "",
            sets: sets,
            reps: reps,
            rpe: rpe,
            rest: rest,
            technique: technique
        });
        allData.push({
            day: "Custom",
            exercise: "Custom Training",
            extra: "Pexels Image",
            data: customData
        });
    }

    const customUploadedItems = document.querySelectorAll('.custom-uploaded-item');
    const customUploadData = [];

    customUploadedItems.forEach(item => {
        const name = item.getAttribute('data-name') || "Custom Exercise";
        const image = item.getAttribute('data-image');
        const video = item.getAttribute('data-video') || '';
        const sets = item.getAttribute('data-sets') || "3";
        const reps = item.getAttribute('data-reps') || "10";
        const rpe = item.getAttribute('data-rpe') || "7";
        const rest = item.getAttribute('data-rest') || "60 sec";
        const technique = item.getAttribute('data-technique') || "";

        customUploadData.push({
            exercise: name,
            image: image,
            video: video,
            sets: sets,
            reps: reps,
            rpe: rpe,
            rest: rest,
            technique: technique
        });
    });

    if (customUploadData.length > 0) {
        allData.push({
            day: "Custom Upload",
            exercise: "Custom Uploaded Exercises",
            extra: "Uploaded Media",
            data: customUploadData
        });
    }

    console.log("🚀 Final Training Plan Data:", allData);

    if (allData.length === 0) {
        alert('Please add at least one exercise before sending');
        return;
    }

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'recieving.php';
    form.style.display = 'none';

    const dataInput = document.createElement('input');
    dataInput.type = 'hidden';
    dataInput.name = 'data';
    dataInput.value = JSON.stringify(allData);
    form.appendChild(dataInput);

    const typeInput = document.createElement('input');
    typeInput.type = 'hidden';
    typeInput.name = 'trainingType';
    typeInput.value = trainingType;
    form.appendChild(typeInput);

    document.body.appendChild(form);
    form.submit();
}

document.addEventListener('DOMContentLoaded', function () {
    let dayCount = 1;

    function initializeEventListeners(sectionId) {
        const exerciseCards = document.querySelectorAll(`#trainingSection${sectionId} .exercise-card`);
        exerciseCards.forEach(card => {
            card.addEventListener('click', function () {
                const exercise = card.getAttribute('data-exercise');
                const exerciseTable = document.querySelector(`#trainingSection${sectionId} .exercise-table[data-exercise="${exercise}"]`);
                if (card.classList.contains('selected')) {
                    card.classList.remove('selected');
                    exerciseTable.style.display = 'none';
                } else {
                    card.classList.add('selected');
                    exerciseTable.style.display = 'block';
                    if (!card.querySelector('.video-input')) {
                        const videoInput = document.createElement('input');
                        videoInput.setAttribute('type', 'text');
                        videoInput.setAttribute('class', 'video-input');
                        videoInput.setAttribute('placeholder', 'Enter Exercise Video URL');
                        videoInput.style.display = 'block';
                        videoInput.style.marginTop = '10px';
                        card.appendChild(videoInput);
                        videoInput.addEventListener('input', function () {
                            const videoLink = card.querySelector('.btn-primary');
                            if (videoInput.value.trim() !== '') {
                                videoLink.setAttribute('href', videoInput.value.trim());
                            }
                        });
                    }
                }
            });
        });

        const exerciseSelector = document.querySelector(`#trainingSection${sectionId} .exerciseSelector`);
        const daySelector = document.querySelector(`#trainingSection${sectionId} .daySelector`);
        if (exerciseSelector) {
            exerciseSelector.addEventListener('change', function () {
                const selectedExercise = this.value;
                const selectedDay = daySelector ? daySelector.value : "";
                const headerElement = document.querySelector(`#trainingHeader${sectionId}`);
                headerElement.innerHTML = `${selectedDay}<br>${selectedExercise}`;
                showExerciseContent(sectionId, selectedExercise);
            });
        }
        if (daySelector) {
            daySelector.addEventListener('input', function () {
                const selectedDay = this.value;
                const selectedExercise = exerciseSelector ? exerciseSelector.options[exerciseSelector.selectedIndex].text : "No exercise selected";
                const headerElement = document.querySelector(`#trainingHeader${sectionId}`);
                headerElement.innerHTML = `${selectedDay ? selectedDay + '<br>' : ''}${selectedExercise}`;
            });
        }
    }

    function showExerciseContent(sectionId, exercise) {
        const contents = document.querySelectorAll(`#trainingSection${sectionId} .exercise-content`);
        const cardBody = document.querySelector(`#trainingSection${sectionId} .card-body`);
        let isExerciseFound = false;
        contents.forEach(content => {
            if (
                (exercise === "Chest_Triceps" && (content.getAttribute('data-exercise') === "Chest" || content.getAttribute('data-exercise') === "Triceps")) ||
                (exercise === "Back_Biceps" && (content.getAttribute('data-exercise') === "Back" || content.getAttribute('data-exercise') === "Biceps")) ||
                (exercise === "Shoulders_Legs" && (content.getAttribute('data-exercise') === "Shoulders" || content.getAttribute('data-exercise') === "Legs")) ||
                content.getAttribute('data-exercise') === exercise
            ) {
                content.style.display = 'block';
                isExerciseFound = true;
            } else {
                content.style.display = 'none';
            }
        });
        cardBody.style.display = isExerciseFound ? 'block' : 'none';
    }

    document.querySelector('#pexelsSearchBtn')?.addEventListener('click', async function () {
        const term = document.querySelector('#pexelsSearchInput')?.value.trim();
        const container = document.querySelector('#pexelsResults');
        container.innerHTML = '';
        if (!term) return;
        const res = await fetch(`https://api.pexels.com/v1/search?query=${encodeURIComponent(term)}&per_page=10`, {
            headers: {
                Authorization: PEXELS_API_KEY
            }
        });
        const data = await res.json();
        if (data.photos?.length > 0) {
            data.photos.forEach(photo => {
                const img = document.createElement('img');
                img.src = photo.src.medium;
                img.className = 'pexels-result-image';
                img.style = "width: 150px; margin: 5px; cursor: pointer; border: 2px solid transparent;";
                img.addEventListener('click', () => {
                    document.querySelectorAll('.pexels-result-image').forEach(i => i.style.border = '2px solid transparent');
                    img.style.border = '2px solid green';
                    img.classList.add('selected-image');
                    document.querySelector('#customTrainingImageSelected').src = img.src;
                });
                container.appendChild(img);
            });
        }
    });

    document.getElementById('addCustomUploadBtn').addEventListener('click', function () {
        const name = document.getElementById('customUploadTrainingName').value.trim();
        const imagePreview = document.getElementById('customExerciseImagePreview');
        if (!name || imagePreview.style.display === 'none') {
            alert('Please provide a name and upload an image');
            return;
        }

        const sets = document.getElementById('sets_custom_upload').value || "3";
        const reps = document.getElementById('reps_custom_upload').value || "10";
        const rpe = document.getElementById('rpe_custom_upload').value || "7";
        const rest = document.getElementById('rest_custom_upload').value || "60 sec";
        const technique = document.getElementById('technique_custom_upload').value || "";
        const videoSource = document.getElementById('customExerciseVideoPreview').src || '';

        const exerciseItem = document.createElement('div');
        exerciseItem.className = 'custom-uploaded-item';
        exerciseItem.setAttribute('data-name', name);
        exerciseItem.setAttribute('data-image', imagePreview.src);
        exerciseItem.setAttribute('data-video', videoSource);
        exerciseItem.setAttribute('data-sets', sets);
        exerciseItem.setAttribute('data-reps', reps);
        exerciseItem.setAttribute('data-rpe', rpe);
        exerciseItem.setAttribute('data-rest', rest);
        exerciseItem.setAttribute('data-technique', technique);

        exerciseItem.innerHTML = `
            <div style="display: flex; align-items: center; margin-bottom: 10px; padding: 10px; background: #f5f5f5; border-radius: 5px;">
                <img src="${imagePreview.src}" style="width: 80px; height: 80px; object-fit: cover; margin-right: 15px;">
                <div>
                    <h4 style="margin: 0;">${name}</h4>
                    <p style="margin: 5px 0 0 0;">Sets: ${sets} | Reps: ${reps}</p>
                </div>
            </div>
        `;

        document.getElementById('customUploadedExercises').appendChild(exerciseItem);
        document.getElementById('clearCustomUploadBtn').click();
    });

    document.getElementById('clearCustomUploadBtn').addEventListener('click', function () {
        document.getElementById('customUploadTrainingName').value = '';
        document.getElementById('sets_custom_upload').value = '';
        document.getElementById('reps_custom_upload').value = '';
        document.getElementById('rpe_custom_upload').value = '';
        document.getElementById('rest_custom_upload').value = '';
        document.getElementById('technique_custom_upload').value = '';
        document.getElementById('customExerciseImageUpload').value = '';
        document.getElementById('customExerciseImagePreview').src = '';
        document.getElementById('customExerciseImagePreview').style.display = 'none';
        document.getElementById('customExerciseVideoUpload').value = '';
        document.getElementById('customExerciseVideoUrl').value = '';
        document.getElementById('customExerciseVideoPreview').src = '';
        document.getElementById('customExerciseVideoPreview').style.display = 'none';
    });

    const imageUpload = document.getElementById('customExerciseImageUpload');
    const videoUpload = document.getElementById('customExerciseVideoUpload');
    const videoUrlInput = document.getElementById('customExerciseVideoUrl');

    imageUpload.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (event) {
                const preview = document.getElementById('customExerciseImagePreview');
                preview.src = event.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });

    videoUpload.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const videoPreview = document.getElementById('customExerciseVideoPreview');
            videoPreview.src = URL.createObjectURL(file);
            videoPreview.style.display = 'block';
            videoUrlInput.value = '';
        }
    });

    videoUrlInput.addEventListener('input', function () {
        if (this.value.trim() !== '') {
            const videoPreview = document.getElementById('customExerciseVideoPreview');
            videoPreview.src = this.value;
            videoPreview.style.display = 'block';
            videoUpload.value = '';
        }
    });

    document.querySelector('#selectCustomTrainingBtn')?.addEventListener('click', function () {
        const section = document.querySelector('#customTrainingSection');
        section.classList.toggle('selected');
        this.classList.toggle('btn-success');
        this.classList.toggle('btn-default');
        this.textContent = section.classList.contains('selected') ? 'Selected' : 'Select Training';
    });

    initializeEventListeners(1);
});
</script>



</body>

</html>