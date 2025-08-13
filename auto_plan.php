<?php
// Ensure session starts before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/navbar.php';


// Then include necessary files
include 'db.php';

?>

<?php



        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            // Store the current page URL
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            header("Location: login.php");
            exit();
        }

        // Get user ID from session
        $user_id = $_SESSION['user_id'];

        // Redirect to auto_plan.php with user ID if logged in
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
            header("Location: auto_plan.php?id=" . $user_id);
            exit();
        }
        ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auto Generate Plans </title>
                <!----===== Iconscout CSS ===== -->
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
</style>
</head>

<body>


<br>







<style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }
        .nutrition-container {
            max-width: 670px;
            margin: 20px auto;
            padding: 40px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            margin-top:80px
            


        }
        .table img {
            max-width: 100px;
            height: auto;
            border-radius: 8px;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #ccc;
            background-color: #f9f9f9;
        }

        .plan_form{padding:10px}

        .plan_form .mb-3{padding-top:15px; padding-bottom:15px}
        select#gender {
    width: 25%;
    padding: 6px;
}

select#activity_level{ width: 25%;
    padding: 6px;}

    .required::after {
    content: " *"; /* Adds an asterisk after the label */
    color: red;    /* Change color as needed */
}





    </style>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Plan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz4fnFO9gybVuLkqB1Dd6D9vD9Z8OGGYYESJcdQOz1pFNbn9P5jUHX65l1" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.6.0/js/bootstrap.min.js" integrity="sha384-fQybjgWLrvvRgtW6l09Pdz3En5Jz7W2yCeb4Uz8wXr13MuFg9I3DbHPcJxE4uF5E" crossorigin="anonymous"></script>

    <style>
                 @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&display=swap');

        body{  font-family: "Montserrat", sans-serif!important;}
        p{ font-family: "Oswald", sans-serif!important}

</style>

    </head>
    <body> 

    <div class="container nutrition-container">

    <div class="row">
    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9" id="autoplan_sec" style="float:right;"> 




        <h1 class="text-center mb-4">Create Your Nutrition Plan</h1>


        <form action="" method="POST" class="plan_form">
            <div class="mb-3">
                <label for="name" class="form-label required" >Name:</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="age" class="form-label required">Age:</label>
                <input type="number" id="age" name="age" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="weight" class="form-label required">Weight (kg):</label>
                <input type="number" id="weight" name="weight" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="height" class="form-label required">Height (cm):</label>
                <input type="number" id="height" name="height" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="gender" class="form-label required">Gender:</label>
                <br>
                <select id="gender" name="gender" class="form-select" required>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="activity_level" class="form-label required">Activity Level:</label>
                <br>
                <select id="activity_level" name="activity_level" class="form-select" required>
                    <option value="sedentary">Sedentary</option>
                    <option value="lightly_active">Lightly Active</option>
                    <option value="moderately_active">Moderately Active</option>
                    <option value="very_active">Very Active</option>
                    <option value="extra_active">Extra Active</option>
                </select>
            </div>
            <br> 
            <button type="submit" name="submit" class="btn btn-primary w-100" style="padding:12px">Generate Plan</button>
        </form>
        </div>
    </div>



<style>
#autoplan_sec{right:7%}

@media only screen and (max-width: 400px) {

select#gender, select#activity_level {
    width: 55%;}

#autoplan_sec h1{font-size:21px}

}
    
</style>


        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Capture form inputs
            $name = htmlspecialchars($_POST['name']);
            $age = (int)$_POST['age'];
            $weight = (float)$_POST['weight'];
            $height = (float)$_POST['height'];
            $gender = $_POST['gender'];
            $activity_level = $_POST['activity_level'];

            // Calculate BMR (Basal Metabolic Rate) using Mifflin-St Jeor Equation
            if ($gender == 'male') {
                $bmr = 88.362 + (13.397 * $weight) + (4.799 * $height) - (5.677 * $age);
            } else {
                $bmr = 447.593 + (9.247 * $weight) + (3.098 * $height) - (4.330 * $age);
            }

            // Adjust BMR based on activity level
            switch ($activity_level) {
                case 'sedentary':
                    $calories = $bmr * 1.2;
                    break;
                case 'lightly_active':
                    $calories = $bmr * 1.375;
                    break;
                case 'moderately_active':
                    $calories = $bmr * 1.55;
                    break;
                case 'very_active':
                    $calories = $bmr * 1.725;
                    break;
                case 'extra_active':
                    $calories = $bmr * 1.9;
                    break;
                default:
                    $calories = $bmr * 1.2;
                    break;
            }

            // Calculate macronutrients
            $protein = ($weight * 2); // Grams of protein per day (2g per kg of body weight)
            $fats = ($calories * 0.25) / 9; // 25% of calories from fats
            $carbs = ($calories - (($protein * 4) + ($fats * 9))) / 4; // Remaining calories from carbs

            echo "<div class='result'>";
            echo "<h2>Nutrition Plan for $name</h2>";
            echo "<p>Age: $age</p>";
            echo "<p>Weight: $weight kg</p>";
            echo "<p>Height: $height cm</p>";
            echo "<p>Gender: $gender</p>";
            echo "<p>Activity Level: $activity_level</p>";
            echo "<h3>Daily Caloric Needs: " . round($calories) . " kcal</h3>";
            echo "<p>Protein: " . round($protein) . " grams</p>";
            echo "<p>Fats: " . round($fats) . " grams</p>";
            echo "<p>Carbohydrates: " . round($carbs) . " grams</p>";

            // Example meal plan with dynamic image search
            $meals = [
                ['name' => 'Oats with berries and a protein shake', 'description' => 'A healthy mix of oats, fresh berries, and a protein shake to start the day.'],
                ['name' => 'Grilled chicken breast, quinoa, and mixed vegetables', 'description' => 'Lean protein from chicken with fiber-rich quinoa and vegetables.'],
                ['name' => 'Greek yogurt with honey and almonds', 'description' => 'A quick, protein-rich snack with healthy fats from almonds.'],
                ['name' => 'Salmon, sweet potato, and a green salad', 'description' => 'Omega-3 rich salmon with nutrient-dense sweet potatoes and salad.'],
                ['name' => 'Cottage cheese with flaxseeds', 'description' => 'A low-calorie snack with healthy fats and protein from flaxseeds and cottage cheese.']
            ];

            echo "<h3>Suggested Meals:</h3>";
            echo "<table class='table table-bordered'>";
            echo "<thead class='table-light'><tr><th>Meal</th><th>Image</th><th>Description</th></tr></thead>";
            echo "<tbody>";

            foreach ($meals as $meal) {
                $meal_name = urlencode($meal['name']);
                $image_search_url = "https://www.google.com/search?tbm=isch&q=" . $meal_name;
                
                echo "<tr><td>{$meal['name']}</td>";
                echo "<td><a href='$image_search_url' target='_blank'>Get Image</a></td>";
                echo "<td>{$meal['description']}</td></tr>";
            }

            echo "</tbody>";
            echo "</table>";

            echo "</div>";
        }
        ?>

    </div>
</body>
    <!-- Bootstrap JS and dependencies -->
</body>
</html>
