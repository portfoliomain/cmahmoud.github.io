<?php
// Ensure session starts before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Then include necessary files
include 'db.php';
?>

<?php

if ($_SESSION['role'] !== 'admin') {
    header('Location: login.php');
}

// Fetch the user_id from the session
$user_id = $_SESSION['user_id'];

// Update the link to include the user_id as a query parameter
$link_with_user_id = "http://localhost:81/nutsis/meal_plan.php?id=" . $user_id;

// Your POST request handling logic remains the same
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plan_name = $_POST['plan_name'];
    
    // Only save selected items to the plan_data
    $selected_plan = isset($_POST['selected_plan']) ? json_decode($_POST['selected_plan'], true) : [];

    // Initialize an empty array to store all selected items
    $all_items_data = [];

    // Loop through each selected plan item and save individually
    foreach ($selected_plan as $item) {
        $item_name = mysqli_real_escape_string($conn, $item['name']);
        $item_day = mysqli_real_escape_string($conn, $item['day']);
        $item_time = mysqli_real_escape_string($conn, $item['time']);
        $image_url = mysqli_real_escape_string($conn, $item['image']);

        // Create an array with item details (including day, time, and image)
        $item_data = [
            'name' => $item_name,
            'day' => $item_day,
            'time' => $item_time,
            'image_url' => $image_url
        ];

        // Add each item data to the array
        $all_items_data[] = $item_data;
    }

    // Encode all items data to JSON format to store in plan_data column
    $plan_data_json = json_encode($all_items_data);

    // Insert the entire plan data and image into the database (as JSON format)
    $query = "INSERT INTO meal_plans (name, user_id, plan_data) VALUES ('$plan_name', '$user_id', '$plan_data_json')";
    mysqli_query($conn, $query);

    header('Location: plan.php');
}
?>


<?php include 'header.php'; ?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meal Plan</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz4fnFO9gybVuLkqB1Dd6D9vD9Z8OGGYYESJcdQOz1pFNbn9P5jUHX65l1" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.6.0/js/bootstrap.min.js" integrity="sha384-fQybjgWLrvvRgtW6l09Pdz3En5Jz7W2yCeb4Uz8wXr13MuFg9I3DbHPcJxE4uF5E" crossorigin="anonymous"></script>

  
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
    </style>
</head>
<body>
<br> 

<div class="widget-container">
    <div class="timeline">
        <div class="point point-vegetables active" data-section="vegetables"></div>
        <div class="label">Vegetables</div>
        
        <div class="point point-fruits" data-section="fruits"></div>
        <div class="label">Fruits</div>
        
        <div class="point point-proteins" data-section="proteins"></div>
        <div class="label">Proteins</div>
        
        <div class="point point-dairy" data-section="dairy"></div>
        <div class="label">Dairy</div>
    </div>
</div>
<br>



<div class="fluid-container" style="padding-left:40px; padding-right:40px">
    <h1>Create Meal Plan</h1>
    
    <!-- Form start -->
    <form method="POST" id="mealPlanForm">
        <div class="mb-3">
            <label for="plan_name" class="form-label required">Plan Name</label>
            <input type="text" name="plan_name" class="form-control plan_name" id="plan_name" placeholder="Enter plan name" required>
        </div>

        <!-- Hidden field for selected items -->
        <input type="hidden" name="selected_plan" id="selected_plan_input">


        <div class="plan-section">

<h3 class="section_heading">Vegetables</h3>
<div class="row">
    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Artichoke">
            <img src="https://images.unsplash.com/photo-1492015185162-70eff4d54ef5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YXJ0aWNob2tlJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Artichoke">
            <p>Artichoke</p>

            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <br>

            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <br>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Arugula">
            <img src="https://images.unsplash.com/photo-1474600056930-615c3d706456?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8YXJ1Z3VsYSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Arugula">
            <p>Arugula</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <br>

            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <br>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>



    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Asparagus">
            <img src="https://images.unsplash.com/photo-1591726177513-478b79b1e8b8?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8YXNwYXJhZ3VzJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Asparagus">
            <p>Asparagus</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <br>

            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <br>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>



    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Beetroot">
            <img src="https://images.unsplash.com/photo-1587486912758-4367d2015d6c?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YmVldHJvb3QlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D
" alt="Beetroot">
            <p>Beetroot</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <br>

            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <br>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>




                    <!-- row 2 vegetables -->
                    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Bell Pepper">
            <img src="https://images.unsplash.com/photo-1572721794563-b799a41226ac?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8YmVsbCUyMHBlcHBlciUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Bell Pepper">
            <p>Bell Pepper</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <br>

            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <br>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Bok Choy">
            <img src="https://images.unsplash.com/photo-1585162535710-bb6a1bb0f1de?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Ym9rJTIwY2hveSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Bok Choy">
            <p>Bok Choy</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <br>

            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <br>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Broccoli">
            <img src="https://images.unsplash.com/photo-1459411621453-7b03977f4bfc?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8YnJvY2NvbGklMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D" alt="Broccoli">
            <p>Broccoli</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <br>

            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <br>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Brussels Sprouts">
            <img src="https://images.unsplash.com/photo-1608813607499-eb4bb71fb428?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8YnJ1c3NlbHMlMjBzcHJvdXRzJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Brussels Sprouts">
            <p>Brussels Sprouts</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <br>

            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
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

        <p>Cabbage</p>
        <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <br>

            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Carrot">
            <img src="https://images.unsplash.com/photo-1445282768818-728615cc910a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Y2Fycm90JTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Carrot" width="100">
            <p>Carrot</p>

            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <br>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Cauliflower">
            <img src="https://images.unsplash.com/photo-1510627498534-cf7e9002facc?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Y2F1bGlmbG93ZXIlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D" alt="Carrot" >
            <p>Cauliflower</p>

            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <br>
        
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Celery">
            <img src="https://images.unsplash.com/photo-1580391564590-aeca65c5e2d3?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8Y2VsZXJ5JTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Celery">
            <p>Celery</p>

            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <br>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


                                               <!-- row 4 vegetables -->

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Chard">
            <img src="https://images.unsplash.com/photo-1519995672084-d21490e86ba6?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8Y2hhcmQlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D" alt="Chard">
           
            <p>Chard</p>

            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <br>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Chicory">
            <img src="https://images.unsplash.com/photo-1664737904803-cf64b7158b7e?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Y2hpY29yeSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Chicory">
            <p>Chicory</p>

            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <br>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Collard Greens">
            <img src="https://images.unsplash.com/photo-1504945005722-33670dcaf685?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Y29sbGFyZCUyMGdyZWVucyUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Collard Greens">
            <p>Collard Greens</p>

            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <br>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Corn">
            <img src="https://images.unsplash.com/photo-1529358183242-45c61f3e1628?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Y29ybiUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Corn">
            <p>Corn</p>

            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <br>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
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
            <p>Cucumber</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>



    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Daikon Radish">
            <img src="https://resources.commerceup.io/?key=https%3A%2F%2Fprod-admin-images.s3.ap-south-1.amazonaws.com%2FpWVdUiFHtKGqyJxESltt%2Fbanner%2Fimage-ZbPwIFboc.jpg&width=800&resourceKey=pWVdUiFHtKGqyJxESlt" alt="Daikon Radish">
            <p>Daikon Radish</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Eggplant">
            <img src="https://images.unsplash.com/photo-1528825950832-560a4a11473a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8ZWdncGxhbnQlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D" alt="Eggplant">
            <p>Eggplant</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Garlic">
            <img src="https://images.unsplash.com/photo-1501420193726-1f65acd36cda?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Z2FybGljJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Garlic">
            <p>Garlic</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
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
            <p>Ginger</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Green Beans">
            <img src="https://images.unsplash.com/photo-1531857475897-48f2102b7566?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Z3JlZW4lMjBiZWFucyUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Green Beans">
            <p>Green Beans</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Kale">
            <img src="https://images.unsplash.com/photo-1524179091875-bf99a9a6af57?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8a2FsZSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Kale">
            <p>Kale</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>



    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Kohlrabi">
            <img src="https://images.unsplash.com/photo-1637426456082-e0b7c02daec5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTV8fGtvaGxyYWJpJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Kohlrabi">
            <p>Kohlrabi</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>




                                    <!-- row 6 vegetables -->

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Leek">
            <img src="https://images.unsplash.com/photo-1613782805532-cdd2cf1f5b7e?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8bGVlayUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Leek">
            <p>Leek</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Lettuce">
            <img src="https://images.unsplash.com/photo-1589469224608-c84d02c71b94?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTN8fGxldHR1Y2UlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D" alt="Lettuce">
            <p>Lettuce</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Mushrooms">
            <img src="https://images.unsplash.com/photo-1504545102780-26774c1bb073?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8bXVzaHJvb21zJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Mushrooms">
            <p>Mushrooms</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Okra">
            <img src="https://images.unsplash.com/photo-1596119414117-b68577440d99?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8b2tyYSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Okra">
            <p>Okra</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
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
            <p>Onion</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Parsnip">
            <img src="https://images.unsplash.com/photo-1689585190611-2c5934aa6e97?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8cGFyc25pcCUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Parsnip">
            <p>Parsnip</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Potato">
            <img src="https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8cG90YXRvJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Potato">
            <p>Potato</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Pumpkin">
            <img src="https://images.unsplash.com/photo-1553175005-a1129d5c188c?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8cHVtcGtpbiUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Pumpkin">
            <p>Pumpkin</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>




                                    <!-- row 8 vegetables -->

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Radish">
            <img src="https://images.unsplash.com/photo-1504945005722-33670dcaf685?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8cmFkaXNoJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Radish">
            <p>Radish</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Spinach">
            <img src="https://images.unsplash.com/photo-1576045057995-568f588f82fb?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8c3BpbmFjaCUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D" alt="Spinach">
            <p>Spinach</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>
    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Squash">
            <img src="https://images.unsplash.com/photo-1509473878328-33e635818ee5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8c3F1YXNoJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Squash">
            <p>Squash</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>
    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Tomato">
            <img src="https://images.unsplash.com/photo-1517666005606-69dea9b54865?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8dG9tYXRvJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy" alt="Tomato">
            <p>Tomato</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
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
            <p>Zucchini</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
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


    <div class="col-md-3 col-sm-4" id="item-col">
    </div>

    </div>



                                    <!-- row 1 Fruits -->
                    <h3 class="section_heading"> Fruits </h3> 

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Strawberry">
            <img src="https://images.unsplash.com/photo-1686370641627-b024e0562d6e?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8c3RyYXdiZXJyeSUyMGZydWl0fGVufDB8fDB8fHwy" alt="Strawberry">
            <p>Strawberry</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>
    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Banana">
            <img src="https://images.unsplash.com/photo-1528825871115-3581a5387919?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8YmFuYW5hJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="Banana">
            <p>Banana</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Apple">
            <img src="https://images.unsplash.com/photo-1688023665981-a00957459e0d?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTV8fGFwcGxlJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="Apple">
            <p>Apple</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Lemon">
            <img src="https://images.unsplash.com/photo-1519625149185-7626ff3a86bf?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8bGVtb24lMjBmcnVpdHxlbnwwfHwwfHx8Mg%3D%3D" alt="Lemon">
            <p>Lemon</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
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
            <p>Fig</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Orange">
            <img src="https://images.unsplash.com/photo-1643996317182-5b01f9725953?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8b3JhbmdlJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="Orange">
            <p>Orange</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Hass Avocado">
            <img src="https://images.unsplash.com/photo-1526318472351-c75fcf070305?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTR8fGhhc3MlMjBhdm9jYWRvJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="Hass Avocado">
            <p>Hass Avocado</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Peach">
            <img src="https://images.unsplash.com/photo-1627523363384-ac19030e7158?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8cGVhY2glMjBmcnVpdHxlbnwwfHwwfHx8Mg%3D%3D" alt="Peach">
            <p>Peach</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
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
            <p>Pineapple</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Watermelon">
            <img src="https://images.unsplash.com/photo-1589984662646-e7b2e4962f18?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8d2F0ZXJtZWxvbiUyMGZydWl0fGVufDB8fDB8fHwy" alt="Watermelon">
            <p>Watermelon</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Hazelnut">
            <img src="https://images.unsplash.com/photo-1635843130314-c0b5cc832b79?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8aGF6ZWxudXQlMjBmcnVpdHxlbnwwfHwwfHx8Mg%3D%3D" alt="Hazelnut">
            <p>Hazelnut</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>



    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Berry">
            <img src="https://images.unsplash.com/photo-1723110568072-b6d53460e5d8?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8YmVycnklMjBmcnVpdHxlbnwwfHwwfHx8Mg%3D%3D" alt="Berry">
            <p>Berry</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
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
            <p>Guava</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Olive">
            <img src="https://images.unsplash.com/photo-1511861637852-61a9afdf3a26?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8b2xpdmUlMjBmcnVpdHxlbnwwfHwwfHx8Mg%3D%3D" alt="Olive">
            <p>Olive</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Pear">
            <img src="https://images.unsplash.com/photo-1601876819102-99560f772713?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTR8fHBlYXIlMjBmcnVpdHxlbnwwfHwwfHx8Mg%3D%3D" alt="Pear">
            <p>Pear</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>
    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Apricot">
            <img src="https://images.unsplash.com/photo-1686172203236-e90399fcc1cc?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8YXByaWNvdCUyMGZydWl0fGVufDB8fDB8fHwy" alt="Apricot">
            <p>Apricot</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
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
            <p>Mango</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Pomegranate">
            <img src="https://images.unsplash.com/photo-1617460179348-023bbee0b8b5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8cG9tZWdyYW5hdGUlMjBmcnVpdHxlbnwwfHwwfHx8Mg%3D%3D" alt="Pomegranate">
            <p>Pomegranate</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Goji Berry">
            <img src="https://images.unsplash.com/photo-1556048029-9c5edf1aa695?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8Z29qaSUyMGJlcnJ5JTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="Goji Berry">
            <p>Goji Berry</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Persimmon">
            <img src="https://images.unsplash.com/photo-1604872831875-26cba17467a8?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8cGVyc2ltbW9uJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="Persimmon">
            <p>Persimmon</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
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
            <p>kiwi</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="grapes">
            <img src="https://images.unsplash.com/photo-1615485925763-86786288908a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8cmFpc2luJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="grapes">
            <p>grapes</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="black grapes">
            <img src="https://images.unsplash.com/photo-1423483641154-5411ec9c0ddf?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8cmFpc2luJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="black grapes">
            <p>black grapes</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col" style="opacity:0">
        <div class="item" data-name="black grapes">
            <img src="https://images.unsplash.com/photo-1423483641154-5411ec9c0ddf?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8cmFpc2luJTIwZnJ1aXR8ZW58MHx8MHx8fDI%3D" alt="black grapes">
            <p>black grapes</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>
    </div>
    </div>
    </div>
    </div>
     
   


<br>
                    <div style="border:3px solid green">
                                               <!-- row 1 Proteins -->
                <h3 class="section_heading"> proteins </h3>
                </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Chicken Breast">
            <img src="https://images.unsplash.com/photo-1667819576336-e78d61b5f2e2?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Y2hpY2tlbiUyMGJyZWFzdCUyMHByb3RlaW58ZW58MHx8MHx8fDI%3D" alt="Chicken Breast">
            <p>Chicken Breast</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Salmon">
            <img src="images/salmon.jpg" alt="Salmon">
            <p>Salmon</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>



    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Tuna">
            <img src="images/tuna.jpg" alt="Tuna">
            <p>Tuna</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>




    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Shrimp">
            <img src="https://images.unsplash.com/photo-1578069744397-2f3942a02a7b?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fHNocmltcCUyMHByb3RlaW58ZW58MHx8MHx8fDI%3D" alt="Shrimp">
            <p>Shrimp</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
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
            <p>Eggs</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Egg Whites">
            <img src="https://images.unsplash.com/photo-1713176679386-fc0ad35e56f8?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTd8fGVnZ3MlMjBwcm90ZWlufGVufDB8fDB8fHwy" alt="Egg Whites">
            <p>Egg Whites</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>
    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Beef (lean cuts)">
            <img src="https://images.unsplash.com/photo-1695683948382-868cd8d516fe?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTR8fGJlZWYlMjAobGVhbiUyMGN1dHMpJTIwcHJvdGVpbnxlbnwwfHwwfHx8Mg%3D%3D" alt="Beef (lean cuts)">
            <p>Beef (lean cuts)</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>
    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Cottage Cheese">
            <img src="images/cheese.jpg" alt="Cottage Cheese">
            <p>Cottage Cheese</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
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
            <p>Greek Yogurt</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Skim Milk">
            <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8c2tpbSUyMG1pbGslMjBwcm90ZWlufGVufDB8fDB8fHwy" alt="Skim Milk">
            <p>Skim Milk</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>



    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Whey Protein Powder">
            <img src="https://images.unsplash.com/photo-1693996046506-b6571eaa8259?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8d2hleSUyMHByb3RlaW4lMjBwb3dkZXIlMjBwcm90ZWlufGVufDB8fDB8fHwy" alt="Whey Protein Powder">
            <p>Whey Protein Powder</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>



    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Lentils">
            <img src="images/lentils.jpg" alt="Lentils">
            <p>Lentils</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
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
            <p>Chickpeas</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Almonds">
            <img src="https://images.unsplash.com/photo-1622296620653-6f431117c62d?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YWxtb25kcyUyMHByb3RlaW58ZW58MHx8MHx8fDI%3D" alt="Almonds">
            <p>Almonds</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>
    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Walnuts">
            <img src="images/walnuts.jpg" alt="Walnuts">
            <p>Walnuts</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>
    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Peanuts">
            <img src="https://images.unsplash.com/photo-1635843122601-f09e510f17f7?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8cGVhbnV0cyUyMHByb3RlaW58ZW58MHx8MHx8fDI%3D" alt="Peanuts">
            <p>Peanuts</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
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
            <p>Peanut Butter</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Almond Butter">
            <img src="images/almondButter.jpg" alt="Almond Butter">
            <p>Almond Butter</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Hazelnuts">
            <img src="images/hazelnuts.jpg" alt="Hazelnuts">
            <p>Hazelnuts</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Cashews">
            <img src="images/cashews.jpg" alt="cashews">
            <p>Cashews</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>



                                               <!-- row 1 Dairy -->
                                               <h3 class="section_heading"> Dairy </h3>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Milk">
            <img src="images/milk.jpg" alt="Milk">
            <p>Milk</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Cheese">
            <img src="images/chees.jpg" alt="Cheese">
            <p>Cheese</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Yogurt">
            <img src="images/Yogurt.jpg" alt="Yogurt">
            <p>Yogurt</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Butter">
            <img src="images/Butter.jpg" alt="Butter">
            <p>Butter</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>



    <div class="col-md-3 col-sm-4" id="item-col">
        <div class="item" data-name="Cream">
            <img src="images/cream.jpg" alt="Cream">
            <p>Cream</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    <div class="col-md-3 col-sm-4" id="item-col" style="opacity:0">
        <div class="item" data-name="Cream">
            <img src="images/cream.jpg" alt="Cream">
            <p>Cream</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>

    
    <div class="col-md-3 col-sm-4" id="item-col" style="opacity:0">
        <div class="item" data-name="Cream">
            <img src="images/cream.jpg" alt="Cream">
            <p>Cream</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>


    
    <div class="col-md-3 col-sm-4" id="item-col" style="opacity:0">
        <div class="item" data-name="Cream">
            <img src="images/cream.jpg" alt="Cream">
            <p>Cream</p>
            <select name="day" class="form-select">
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="Day <?php echo $i; ?>">Day <?php echo $i; ?></option>
                <?php } ?>
            </select>
            <select name="time" class="form-select">
                <option value="Pre-breakfast">Pre-breakfast</option>
                <option value="Pre-workout">Pre-workout</option>
                <option value="Post-workout">Post-workout</option>
            </select>
            <button type="button" class="btn btn-success addToPlanBtn">Add to Plan</button>
        </div>
    </div>
 
    </div>



<div class="mb-3">
<button type="submit" class="btn btn-primary" id="save_btn">Save Meal Plan</button>
</div>
</form>




<br> <br> <br> <br> <br><br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>


<!-- Section Example -->
    <h3>Dairy</h3>
    <p>Content for Dairy section goes here.</p>
</section>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>


<section data-section="proteins">
    <h3>Proteins</h3>
    <p>Content for Proteins section goes here.</p>
</section>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>

<section data-section="vegetables">
    <h3>Vegetables</h3>
    <p>Content for Vegetables section goes here.</p>
</section>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>

<section data-section="fruits">
    <h3>Fruits</h3>
    <p>Content for Fruits section goes here.</p>
</section>

<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>
<br> <br> <br> <br> <br>



    <style>
#item-col p {
    font-size: 20px;
    margin-top: 17px;
    font-weight: 600;
}

select.form-select {
    width: 74%;
    padding: 5px;
    margin-bottom: 16px;
}

.item img {
    width: 200px;
    height: 200px;
    object-fit: cover;
    border-radius: 5%;
}

.section_heading {
    text-align: center;
    margin-top: 20px;
    margin-bottom: 30px;
    font-size: 32px;
    font-weight: 600;
}

#save_btn {
    margin: auto;
    text-align: center;
    justify-content: center;
    display: table;
    padding: 17px;
    font-weight: 600;
    font-size: 20px;
}

.widget-container {
    position: fixed;
    right: 20px; /* Keep the widget on the right */
    top: 50%; /* Center it vertically */
    transform: translateY(-50%); /* Adjust to center correctly */
    z-index: 1000; /* Ensure it is above other elements */
    display: flex; /* Use flexbox for layout */
    flex-direction: column; /* Stack children vertically */
    align-items: center; /* Center items horizontally */
    background-color: #fff; /* Optional: Add background for visibility */
    border-radius: 10px; /* Optional: Round the corners */
    padding: 10px; /* Optional: Add some padding */
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Optional: Add shadow for depth */
    width: 93px; /* Default width */
    transition: width 0.3s; /* Smooth transition for width */
}

.widget-container:hover {
    width: 125px; /* Width on hover */
}

.timeline {
    position: relative;
    display: flex;
    flex-direction: column; /* Change to vertical layout */
    align-items: center; /* Center points horizontally */
}

.timeline .line {
    height: 100%; /* Make line stretch vertically */
    width: 2px; /* Set width for the line */
    background-color: #ccc;
    position: absolute;
    left: 50%; /* Center the line */
    transform: translateX(-50%); /* Adjust to center correctly */
}

.timeline .point {
    height: 20px;
    width: 20px;
    border-radius: 50%;
    background-color: #ccc; /* Default color */
    margin: 10px 0; /* Space points vertically */
    transition: background-color 0.3s;
    cursor: pointer;
}

.timeline .label {
    font-size: 13px; /* Suitable font size for the label */
    margin-top: 5px; /* Space between point and label */
    text-align: center; /* Center the label under the point */
    color: black;
}

.timeline .point.active {
    background-color: #4CAF50; /* Highlight color for the active section */
}


.section-title {
    position: absolute;
    top: -30px;
    font-weight: bold;
    font-size: 12px;
    text-align: center;
    width: 100%;
}

/* Adjust point colors for each section */
.point-vegetables.active { background-color: #81c784; }
.point-fruits.active { background-color: #ffb74d; }
.point-proteins.active { background-color: #64b5f6; }
.point-dairy.active { background-color: #ba68c8; }

/* Additional styles for the widget */
.widget {
    display: flex;
    flex-direction: column;
    align-items: center;
}
</style>




<script>
    // Track selected items and their day/time selections
    const selectedItems = [];

    // Select all buttons with the class 'addToPlanBtn'
    document.querySelectorAll('.addToPlanBtn').forEach(button => {
        // Add click event listener to each button
        button.addEventListener('click', function() {
            const itemDiv = this.parentElement;
            const itemName = itemDiv.getAttribute('data-name');

            // Check if the item is already selected
            if (!selectedItems.some(item => item.name === itemName)) {
                // Get the corresponding day and time selects within the same parent div
                const daySelect = itemDiv.querySelector('select[name="day"]');
                const timeSelect = itemDiv.querySelector('select[name="time"]');
                const imgSrc = itemDiv.querySelector('img').src;

                // Add the item, along with its day, time selections, and image
                selectedItems.push({
                    name: itemName,
                    day: daySelect ? daySelect.value : null,
                    time: timeSelect ? timeSelect.value : null,
                    image: imgSrc
                });

                // Add 'added' class to the item div for visual feedback
                itemDiv.classList.add('added');
            }
        });
    });

    // Add an event listener for form submission to pass the selected items
    document.getElementById('mealPlanForm').addEventListener('submit', function() {
        // Set the value of the hidden input field to the JSON string of selected items
        document.getElementById('selected_plan_input').value = JSON.stringify(selectedItems);

        // Optionally: Log to see what will be submitted
        console.log(JSON.stringify(selectedItems));
    });

// Widget functionality for section points
// Widget functionality for section points
const points = document.querySelectorAll('.point');

// Function to activate and scroll to the correct section based on data-section attribute
points.forEach(point => {
    point.addEventListener('click', () => {
        // Remove 'active' class from all points and set it on the clicked one
        points.forEach(p => p.classList.remove('active'));
        point.classList.add('active');

        // Get the data-section from the clicked point
        const sectionName = point.getAttribute('data-section').toLowerCase();

        // Use the data-section value directly to find the matching section
        const targetSection = document.querySelector(`section[data-section="${sectionName}"]`);

        // Scroll to the target section if it exists
        if (targetSection) {
            targetSection.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// Initialize the active point based on the first section
function updateActivePoint(index) {
    document.querySelectorAll('.point').forEach(p => p.classList.remove('active'));
    points[index].classList.add('active');
}
updateActivePoint(0); // Start with Vegetables as active
</script>

</div>








<!-- Include Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js" integrity="sha384-wpOZ5yCR+kfP/Wb55PPr8kQ6beAlFl7oD5Be/ZU0OEF9n8n5XfDZuTyM9ROsGOQ" crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>

<?php include 'footer.php'; ?>


</body>
</html>
