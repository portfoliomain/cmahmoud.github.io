<?php
// Database connection
$servername = "127.0.0.1:3306";
$username = "u397573888_nutrition";
$password = "Eldiary@01154365122";
$dbname = "u397573888_nutrition";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Process each day's data
    $dayCounter = 0;
    while (isset($_POST['day_type_' . $dayCounter])) {
        $dayType = $_POST['day_type_' . $dayCounter];
        $customDayName = $_POST['custom_day_name_' . $dayCounter];
        
        // Use custom name if day type not selected
        if (empty($dayType)) {
            $dayType = $customDayName;
        }
        
        // Insert day data
        $stmt = $conn->prepare("INSERT INTO latest_training (day_type, day_name) VALUES (:day_type, :day_name)");
        $stmt->bindParam(':day_type', $dayType);
        $stmt->bindParam(':day_name', $customDayName);
        $stmt->execute();
        $dayId = $conn->lastInsertId();
        
        // Process exercises for this day
        if (isset($_POST['exercise_name_' . $dayCounter])) {
            $exerciseCount = count($_POST['exercise_name_' . $dayCounter]);
            for ($i = 0; $i < $exerciseCount; $i++) {
                $exerciseName = $_POST['exercise_name_' . $dayCounter][$i];
                $videoUrl = $_POST['video_url_' . $dayCounter][$i];
                $sets = $_POST['sets_' . $dayCounter][$i];
                $reps = $_POST['reps_' . $dayCounter][$i];
                $rpe = $_POST['rpe_' . $dayCounter][$i];
                $rest = $_POST['rest_' . $dayCounter][$i];
                $technique = $_POST['technique_' . $dayCounter][$i];
                
                // Handle file upload
                $videoFile = '';
                if (!empty($_FILES['video_file_' . $dayCounter]['name'][$i])) {
                    $targetDir = "uploads/";
                    $fileName = basename($_FILES['video_file_' . $dayCounter]['name'][$i]);
                    $targetFile = $targetDir . uniqid() . '_' . $fileName;
                    
                    if (move_uploaded_file($_FILES['video_file_' . $dayCounter]['tmp_name'][$i], $targetFile)) {
                        $videoFile = $targetFile;
                    }
                }
                
                // Insert exercise data
                $stmt = $conn->prepare("INSERT INTO latest_training_exercises 
                                      (day_id, exercise_name, video_url, video_file, sets, reps, rpe, rest, technique) 
                                      VALUES (:day_id, :exercise_name, :video_url, :video_file, :sets, :reps, :rpe, :rest, :technique)");
                $stmt->bindParam(':day_id', $dayId);
                $stmt->bindParam(':exercise_name', $exerciseName);
                $stmt->bindParam(':video_url', $videoUrl);
                $stmt->bindParam(':video_file', $videoFile);
                $stmt->bindParam(':sets', $sets);
                $stmt->bindParam(':reps', $reps);
                $stmt->bindParam(':rpe', $rpe);
                $stmt->bindParam(':rest', $rest);
                $stmt->bindParam(':technique', $technique);
                $stmt->execute();
            }
        }
        
        $dayCounter++;
    }
    
    echo "<div class='alert alert-success'>Gym plan saved successfully!</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Gym Plan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .training-item {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .training-img {
            max-width: 100%;
            height: auto;
            margin-bottom: 10px;
        }
        #newDayBtn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
        .day-container {
            background-color: #f8f9fa;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        .day-header {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1 class="text-center mb-5">Create Gym Plan</h1>
        
        <form id="gymPlanForm" method="post" enctype="multipart/form-data">
            <div id="daysContainer">
                <!-- Days will be added here -->
            </div>
            
            <button type="button" id="newDayBtn" class="btn btn-primary btn-lg rounded-circle">
                <i class="bi bi-plus"></i> New Day
            </button>
            
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success btn-lg">Save Gym Plan</button>
            </div>
        </form>
    </div>

    <!-- Exercise Template (hidden) -->
    <div id="exerciseTemplate" class="col-lg-4 col-md-6 mb-4" style="display: none;">
        <div class="training-item">
            <img src="" class="training-img" alt="Exercise"/>
            <h5 class="exercise-name"></h5>
            <button type="button" class="btn btn-primary btn-sm mb-3 video-btn">Video</button>

            <div class="mb-3">
                <label class="form-label">Exercise Video URL</label>
                <input type="text" class="form-control video-url-input" placeholder="Enter video URL" name="">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Or Upload Video File (max 50MB)</label>
                <input type="file" class="form-control video-file-input" accept="video/*" name="">
            </div>

            <div class="row">
                <div class="col-6">
                    <label class="form-label">SETS</label>
                    <input type="number" class="form-control sets-input" min="1" value="3" name="">
                </div>
                <div class="col-6">
                    <label class="form-label">REPS</label>
                    <input type="number" class="form-control reps-input" min="1" value="10" name="">
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-6">
                    <label class="form-label">RPE</label>
                    <input type="number" class="form-control rpe-input" min="1" max="10" value="7" name="">
                </div>
                <div class="col-6">
                    <label class="form-label">REST (min)</label>
                    <input type="number" class="form-control rest-input" min="0" step="0.5" value="2" name="">
                </div>
            </div>

            <div class="mt-2">
                <label class="form-label">TECHNIQUE</label>
                <input type="text" class="form-control technique-input" placeholder="e.g., Drop set" name="">
            </div>
        </div>
    </div>

    <!-- Day Template (hidden) -->
    <div id="dayTemplate" style="display: none;">
        <div class="day-container">
            <div class="day-header">
                <h3>Day <span class="day-number">1</span></h3>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Training Day Type</label>
                    <select class="form-select day-type-select" name="">
                        <option value="" selected disabled>Select training day type</option>
                        <option value="upper">Upper Body</option>
                        <option value="lower">Lower Body</option>
                        <option value="chest">Chest</option>
                        <option value="triceps">Triceps</option>
                        <option value="back">Back</option>
                        <option value="biceps">Biceps</option>
                        <option value="shoulders">Shoulders</option>
                        <option value="push">Push</option>
                        <option value="pull">Pull</option>
                        <option value="legs">Legs</option>
                        <option value="abs">Abs</option>
                        <option value="cardio">Cardio</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Custom Day Name</label>
                    <div class="input-group">
                        <input type="text" class="form-control custom-day-name" placeholder="Enter custom day name" name="">
                        <span class="input-group-text">Another day?</span>
                    </div>
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-12">
                    <label class="form-label">Exercise Filter</label>
                    <select class="form-select exercise-filter">
                        <option value="" selected disabled>Select exercise type</option>
                        <option value="chest">Chest</option>
                        <option value="triceps">Triceps</option>
                        <option value="back">Back</option>
                        <option value="biceps">Biceps</option>
                        <option value="shoulders">Shoulders</option>
                        <option value="legs">Legs</option>
                        <option value="abs">Abs</option>
                    </select>
                </div>
            </div>
            
            <div class="row exercises-container">
                <!-- Exercises will be added here based on filter -->
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let dayCounter = 0;
            const daysContainer = document.getElementById('daysContainer');
            const dayTemplate = document.getElementById('dayTemplate');
            const exerciseTemplate = document.getElementById('exerciseTemplate');
            const newDayBtn = document.getElementById('newDayBtn');
            
            // Add first day on page load
            addNewDay();
            
            // New Day button click handler
            newDayBtn.addEventListener('click', addNewDay);
            
            function addNewDay() {
                const newDay = dayTemplate.cloneNode(true);
                newDay.style.display = 'block';
                newDay.id = 'day_' + dayCounter;
                
                // Update all elements with new IDs and names
                const dayTypeSelect = newDay.querySelector('.day-type-select');
                dayTypeSelect.name = 'day_type_' + dayCounter;
                
                const customDayName = newDay.querySelector('.custom-day-name');
                customDayName.name = 'custom_day_name_' + dayCounter;
                
                const dayNumber = newDay.querySelector('.day-number');
                dayNumber.textContent = dayCounter + 1;
                
                // Exercise filter change handler
                const exerciseFilter = newDay.querySelector('.exercise-filter');
                exerciseFilter.addEventListener('change', function() {
                    loadExercises(this.value, newDay.querySelector('.exercises-container'), dayCounter);
                });
                
                daysContainer.appendChild(newDay);
                dayCounter++;
            }
            
            function loadExercises(filter, container, dayIndex) {
                // Clear existing exercises
                container.innerHTML = '';
                
                // In a real application, you would fetch exercises from the server based on the filter
                // For this example, we'll simulate with some dummy data
                const exercises = getExercisesByFilter(filter);
                
                exercises.forEach((exercise, exIndex) => {
                    const newExercise = exerciseTemplate.cloneNode(true);
                    newExercise.style.display = 'block';
                    newExercise.id = 'exercise_' + dayIndex + '_' + exIndex;
                    
                    // Update exercise elements
                    const img = newExercise.querySelector('.training-img');
                    img.src = exercise.img || '';
                    img.alt = exercise.name;
                    
                    const name = newExercise.querySelector('.exercise-name');
                    name.textContent = exercise.name;
                    
                    // Update input names with array notation
                    const videoUrlInput = newExercise.querySelector('.video-url-input');
                    videoUrlInput.name = 'video_url_' + dayIndex + '[]';
                    
                    const videoFileInput = newExercise.querySelector('.video-file-input');
                    videoFileInput.name = 'video_file_' + dayIndex + '[]';
                    
                    const setsInput = newExercise.querySelector('.sets-input');
                    setsInput.name = 'sets_' + dayIndex + '[]';
                    
                    const repsInput = newExercise.querySelector('.reps-input');
                    repsInput.name = 'reps_' + dayIndex + '[]';
                    
                    const rpeInput = newExercise.querySelector('.rpe-input');
                    rpeInput.name = 'rpe_' + dayIndex + '[]';
                    
                    const restInput = newExercise.querySelector('.rest-input');
                    restInput.name = 'rest_' + dayIndex + '[]';
                    
                    const techniqueInput = newExercise.querySelector('.technique-input');
                    techniqueInput.name = 'technique_' + dayIndex + '[]';
                    
                    // Add hidden input for exercise name
                    const nameInput = document.createElement('input');
                    nameInput.type = 'hidden';
                    nameInput.name = 'exercise_name_' + dayIndex + '[]';
                    nameInput.value = exercise.name;
                    newExercise.appendChild(nameInput);
                    
                    // Video button click handler
                    const videoBtn = newExercise.querySelector('.video-btn');
                    videoBtn.addEventListener('click', function() {
                        alert('Video functionality would be implemented here');
                    });
                    
                    container.appendChild(newExercise);
                });
            }
            
            // Simulated exercise data - in a real app, this would come from the server
            function getExercisesByFilter(filter) {
                const allExercises = {
                    chest: [
                        { name: 'Bench Press', img: 'bench_press.jpg' },
                        { name: 'Incline Dumbbell Press', img: 'incline_db_press.jpg' },
                        { name: 'Chest Fly', img: 'chest_fly.jpg' },
                        { name: 'Push Up', img: 'push_up.jpg' },
                        { name: 'Cable Crossover', img: 'cable_crossover.jpg' }
                    ],
                    triceps: [
                        { name: 'Triceps Dip', img: 'triceps_dip.jpg' },
                        { name: 'Skull Crusher', img: 'skull_crusher.jpg' },
                        { name: 'Triceps Rope Pushdown', img: 'triceps_pushdown.jpg' }
                    ],
                    back: [
                        { name: 'Pull Up', img: 'pull_up.jpg' },
                        { name: 'Lat Pulldown', img: 'lat_pulldown.jpg' },
                        { name: 'Bent Over Row', img: 'bent_over_row.jpg' },
                        { name: 'Deadlift', img: 'deadlift.jpg' }
                    ],
                    biceps: [
                        { name: 'Barbell Curl', img: 'barbell_curl.jpg' },
                        { name: 'Hammer Curl', img: 'hammer_curl.jpg' },
                        { name: 'Preacher Curl', img: 'preacher_curl.jpg' }
                    ],
                    shoulders: [
                        { name: 'Overhead Press', img: 'overhead_press.jpg' },
                        { name: 'Lateral Raise', img: 'lateral_raise.jpg' },
                        { name: 'Front Raise', img: 'front_raise.jpg' },
                        { name: 'Rear Delt Fly', img: 'rear_delt_fly.jpg' }
                    ],
                    legs: [
                        { name: 'Squat', img: 'squat.jpg' },
                        { name: 'Leg Press', img: 'leg_press.jpg' },
                        { name: 'Lunge', img: 'lunge.jpg' },
                        { name: 'Leg Curl', img: 'leg_curl.jpg' },
                        { name: 'Calf Raise', img: 'calf_raise.jpg' }
                    ],
                    abs: [
                        { name: 'Crunches', img: 'crunches.jpg' },
                        { name: 'Leg Raises', img: 'leg_raises.jpg' },
                        { name: 'Plank', img: 'plank.jpg' },
                        { name: 'Russian Twist', img: 'russian_twist.jpg' }
                    ]
                };
                
                return allExercises[filter] || [];
            }
        });
    </script>
</body>
</html>