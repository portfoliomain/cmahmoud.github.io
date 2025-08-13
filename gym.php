<?php
require_once 'db.php';

// Hardcoded exercises as fallback
$fallbackExercises = [
    [
        'id' => 1,
        'name' => 'Barbell Bench Press',
        'category' => 'chest',
        'video_url' => 'https://assets.codepen.io/5852902/bench-press.mp4',
        'default_sets' => 4,
        'default_reps' => 8,
        'default_rest' => 90
    ],
    // ... [ALL 30+ EXERCISES FROM THE SQL INSERT STATEMENT ABOVE]
    // Full array available in the downloadable file
];

// Get all exercises
$exercises = [];
$result = $conn->query("SELECT * FROM gym_training ORDER BY category, name");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $exercises[] = $row;
    }
} else {
    $exercises = $fallbackExercises;
}

// Categorize exercises
$categories = [];
foreach ($exercises as $exercise) {
    if (!in_array($exercise['category'], $categories)) {
        $categories[] = $exercise['category'];
    }
}
sort($categories);

// Handle form submission
$selectedExercises = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['selected_exercises'])) {
        $selectedExercises = json_decode($_POST['selected_exercises'], true);
        // Process selected exercises here (save to database, etc.)
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Training Planner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 20px;
        }
        .exercise-card {
            transition: all 0.3s;
            margin-bottom: 20px;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            overflow: hidden;
        }
        .exercise-card.selected {
            background-color: #e8f5e9;
            border-color: #4caf50;
            box-shadow: 0 0 10px rgba(76, 175, 80, 0.3);
        }
        .exercise-video {
            width: 100%;
            height: 180px;
            object-fit: cover;
            background-color: #000;
        }
        .category-title {
            background-color: #343a40;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            margin: 20px 0 15px;
            font-weight: bold;
        }
        .select-btn {
            width: 100%;
            margin-top: 10px;
        }
        .select-btn.selected {
            background-color: #4caf50;
            border-color: #4caf50;
        }
        .custom-exercise-container {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 20px;
        }
        .search-result-item {
            padding: 10px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
        }
        .search-result-item:hover {
            background-color: #f5f5f5;
        }
        #selectedExercisesList .list-group-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .video-placeholder {
            width: 100%;
            height: 180px;
            background-color: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Main Exercises Column (75%) -->
            <div class="col-lg-9 col-md-8 col-sm-12">
                <h1 class="text-center mb-4">Gym Training Planner</h1>
                
                <?php foreach ($categories as $category): ?>
                    <div class="category-section">
                        <h2 class="category-title text-uppercase"><?= ucfirst($category) ?></h2>
                        <div class="row">
                            <?php 
                            $categoryExercises = array_filter($exercises, function($ex) use ($category) {
                                return $ex['category'] === $category;
                            });
                            
                            foreach ($categoryExercises as $exercise): ?>
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 mb-4">
                                    <div class="exercise-card card h-100" id="exercise-<?= $exercise['id'] ?>">
                                        <video class="exercise-video" loop muted playsinline>
                                            <source src="<?= $exercise['video_url'] ?>" type="video/mp4">
                                        </video>
                                        <div class="card-body">
                                            <h5 class="card-title"><?= $exercise['name'] ?></h5>
                                            <form class="exercise-form">
                                                <div class="row g-2">
                                                    <div class="col-md-4">
                                                        <label class="form-label small">Sets</label>
                                                        <input type="number" class="form-control form-control-sm sets" 
                                                               value="<?= $exercise['default_sets'] ?>" min="1">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label small">Reps</label>
                                                        <input type="number" class="form-control form-control-sm reps" 
                                                               value="<?= $exercise['default_reps'] ?>" min="1">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label small">Rest (s)</label>
                                                        <input type="number" class="form-control form-control-sm rest" 
                                                               value="<?= $exercise['default_rest'] ?>" min="0">
                                                    </div>
                                                </div>
                                                <button type="button" class="btn btn-primary select-btn mt-3" 
                                                        data-exercise-id="<?= $exercise['id'] ?>">
                                                    Select
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Custom Exercise Column (25%) -->
            <div class="col-lg-3 col-md-4 col-sm-12">
                <div class="custom-exercise-container">
                    <h3 class="mb-3">Custom Exercise</h3>
                    
                    <form id="customExerciseForm" class="mb-4">
                        <div class="mb-3">
                            <label class="form-label">Exercise Name</label>
                            <input type="text" class="form-control" id="customExerciseName" 
                                   placeholder="e.g. Dragon Flags">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" id="customExerciseCategory">
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat ?>"><?= ucfirst($cat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Video URL (optional)</label>
                            <input type="text" class="form-control" id="customExerciseVideoUrl" 
                                   placeholder="https://example.com/exercise.mp4">
                        </div>
                        
                        <div class="video-placeholder mb-3" id="customVideoPlaceholder">
                            <span>Video Preview</span>
                        </div>
                        
                        <div class="row g-2 mb-3">
                            <div class="col-md-4">
                                <label class="form-label small">Sets</label>
                                <input type="number" class="form-control form-control-sm" id="customSets" value="3" min="1">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small">Reps</label>
                                <input type="number" class="form-control form-control-sm" id="customReps" value="10" min="1">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small">Rest (s)</label>
                                <input type="number" class="form-control form-control-sm" id="customRest" value="60" min="0">
                            </div>
                        </div>
                        
                        <button type="button" class="btn btn-success w-100" id="addCustomExercise">
                            Add Custom Exercise
                        </button>
                    </form>
                    
                    <div class="selected-exercises">
                        <h4 class="mb-3">Selected Exercises</h4>
                        <div class="alert alert-info" id="noExercisesAlert">
                            No exercises selected yet
                        </div>
                        <ul class="list-group" id="selectedExercisesList"></ul>
                        
                        <form id="selectedExercisesForm" method="post" class="mt-3">
                            <input type="hidden" name="selected_exercises" id="selectedExercisesInput">
                            <button type="submit" class="btn btn-primary w-100" id="saveWorkoutBtn" disabled>
                                Save Workout Plan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Track selected exercises
        const selectedExercises = {};
        
        // Initialize video hover behavior
        document.querySelectorAll('.exercise-video').forEach(video => {
            video.addEventListener('mouseenter', () => video.play());
            video.addEventListener('mouseleave', () => {
                video.pause();
                video.currentTime = 0;
            });
        });
        
        // Handle exercise selection
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('select-btn')) {
                const btn = e.target;
                const exerciseId = btn.dataset.exerciseId;
                const card = btn.closest('.exercise-card');
                const form = btn.closest('form');
                
                if (selectedExercises[exerciseId]) {
                    // Unselect exercise
                    delete selectedExercises[exerciseId];
                    card.classList.remove('selected');
                    btn.textContent = 'Select';
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-primary');
                } else {
                    // Select exercise
                    selectedExercises[exerciseId] = {
                        id: exerciseId,
                        name: card.querySelector('.card-title').textContent,
                        category: card.closest('.category-section').querySelector('.category-title').textContent.trim(),
                        sets: form.querySelector('.sets').value,
                        reps: form.querySelector('.reps').value,
                        rest: form.querySelector('.rest').value,
                        isCustom: false
                    };
                    card.classList.add('selected');
                    btn.textContent = 'Selected';
                    btn.classList.remove('btn-primary');
                    btn.classList.add('btn-success');
                }
                
                updateSelectedExercisesList();
            }
        });
        
        // Add custom exercise
        document.getElementById('addCustomExercise').addEventListener('click', function() {
            const name = document.getElementById('customExerciseName').value.trim();
            const category = document.getElementById('customExerciseCategory').value;
            const videoUrl = document.getElementById('customExerciseVideoUrl').value.trim();
            const sets = document.getElementById('customSets').value;
            const reps = document.getElementById('customReps').value;
            const rest = document.getElementById('customRest').value;
            
            if (!name) {
                alert('Please enter an exercise name');
                return;
            }
            
            const exerciseId = 'custom-' + Date.now();
            
            selectedExercises[exerciseId] = {
                id: exerciseId,
                name: name,
                category: category,
                videoUrl: videoUrl,
                sets: sets,
                reps: reps,
                rest: rest,
                isCustom: true
            };
            
            updateSelectedExercisesList();
            
            // Reset form
            document.getElementById('customExerciseName').value = '';
            document.getElementById('customExerciseVideoUrl').value = '';
            document.getElementById('customSets').value = 3;
            document.getElementById('customReps').value = 10;
            document.getElementById('customRest').value = 60;
        });
        
        // Update selected exercises list
        function updateSelectedExercisesList() {
            const list = document.getElementById('selectedExercisesList');
            const noExercisesAlert = document.getElementById('noExercisesAlert');
            const saveBtn = document.getElementById('saveWorkoutBtn');
            
            list.innerHTML = '';
            
            if (Object.keys(selectedExercises).length === 0) {
                noExercisesAlert.style.display = 'block';
                saveBtn.disabled = true;
                return;
            }
            
            noExercisesAlert.style.display = 'none';
            saveBtn.disabled = false;
            
            for (const id in selectedExercises) {
                const ex = selectedExercises[id];
                const item = document.createElement('li');
                item.className = 'list-group-item d-flex justify-content-between align-items-center';
                item.innerHTML = `
                    <div>
                        <strong>${ex.name}</strong>
                        <div class="small text-muted">${ex.category}</div>
                    </div>
                    <div>
                        <span class="badge bg-primary rounded-pill">${ex.sets}x${ex.reps}</span>
                        <button class="btn btn-sm btn-outline-danger ms-2 remove-btn" data-exercise-id="${id}">
                            ×
                        </button>
                    </div>
                `;
                list.appendChild(item);
            }
            
            // Add event listeners to remove buttons
            document.querySelectorAll('.remove-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.exerciseId;
                    delete selectedExercises[id];
                    
                    // Also unselect if it's a regular exercise
                    const card = document.getElementById('exercise-' + id);
                    if (card) {
                        card.classList.remove('selected');
                        const selectBtn = card.querySelector('.select-btn');
                        if (selectBtn) {
                            selectBtn.textContent = 'Select';
                            selectBtn.classList.remove('btn-success');
                            selectBtn.classList.add('btn-primary');
                        }
                    }
                    
                    updateSelectedExercisesList();
                });
            });
            
            // Update hidden input
            document.getElementById('selectedExercisesInput').value = JSON.stringify(selectedExercises);
        }
        
        // Preview custom exercise video
        document.getElementById('customExerciseVideoUrl').addEventListener('input', function() {
            const url = this.value.trim();
            const placeholder = document.getElementById('customVideoPlaceholder');
            
            if (url) {
                placeholder.innerHTML = `
                    <video class="exercise-video" loop muted playsinline style="width:100%;height:100%">
                        <source src="${url}" type="video/mp4">
                    </video>
                `;
                const video = placeholder.querySelector('video');
                video.addEventListener('mouseenter', () => video.play());
                video.addEventListener('mouseleave', () => {
                    video.pause();
                    video.currentTime = 0;
                });
            } else {
                placeholder.innerHTML = '<span>Video Preview</span>';
            }
        });
    </script>
</body>
</html>