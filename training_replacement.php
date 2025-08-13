<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$currentExercise = [
    'name' => $_GET['current_name'] ?? '',
    'image' => $_GET['current_image'] ?? '',
    'set1' => [
        'value' => $_GET['set1_value'] ?? '',
        'from' => $_GET['set1_from'] ?? '',
        'to' => $_GET['set1_to'] ?? ''
    ],
    'set2' => [
        'value' => $_GET['set2_value'] ?? '',
        'from' => $_GET['set2_from'] ?? '',
        'to' => $_GET['set2_to'] ?? ''
    ],
    'set3' => [
        'value' => $_GET['set3_value'] ?? '',
        'from' => $_GET['set3_from'] ?? '',
        'to' => $_GET['set3_to'] ?? ''
    ],
    'set4' => [
        'value' => $_GET['set4_value'] ?? '',
        'from' => $_GET['set4_from'] ?? '',
        'to' => $_GET['set4_to'] ?? ''
    ],
    'rest' => $_GET['rest'] ?? '',
    'technique' => $_GET['technique'] ?? '',
    'videoLink' => $_GET['videoLink'] ?? ''
];

$plan_id = $_GET['plan_id'] ?? '';
$section_index = $_GET['section_index'] ?? '';
$exercise_index = $_GET['exercise_index'] ?? '';
$alt_index = isset($_GET['alt_index']) ? $_GET['alt_index'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Replace Exercise</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --border-color: #dee2e6;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            padding: 20px;
        }
        
        .current-exercise {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow);
        }
        
        .exercise-card {
            background-color: white;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            box-shadow: var(--shadow);
        }
        
        .exercise-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        
        .exercise-img {
            max-height: 150px;
            width: auto;
            display: block;
            margin: 0 auto 15px;
            border-radius: 8px;
            object-fit: cover;
        }
        
        .exercise-header {
            cursor: pointer;
            padding: 10px;
            border-radius: 8px;
            transition: background-color 0.2s;
        }
        
        .exercise-header:hover {
            background-color: rgba(52, 152, 219, 0.1);
        }
        
        .exercise-form {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        
        .exercise-form.show {
            max-height: 2000px;
        }
        
        #loadingSpinner {
            display: none;
            margin: 20px auto;
        }
        
        .btn-replace {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            transition: all 0.3s;
        }
        
        .btn-replace:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            transform: translateY(-2px);
        }
        
        h1, h2, h3, h4, h5, h6 {
            color: var(--dark-color);
        }
        
        .search-container {
            margin-bottom: 20px;
        }
        
        .floating-back-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        @media (max-width: 992px) {
            .exercise-img {
                max-height: 120px;
            }
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            .current-exercise {
                padding: 15px;
            }
            .exercise-card {
                padding: 10px;
            }
            .floating-back-btn {
                top: 10px;
                right: 10px;
                padding: 8px 15px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body class="p-3 p-md-4">
    <a href="https://cmohamed.sitesleek.com/planedit.php?id=<?= htmlspecialchars($plan_id) ?>" class="btn btn-primary floating-back-btn">
        <i class="bi bi-arrow-left"></i> Back to Plan
    </a>

    <div class="container">
        <h1 class="mb-4 text-center">Replace Exercise</h1>
        
        <div class="current-exercise">
            <h3 class="text-center mb-4">Current Exercise: <?= htmlspecialchars($currentExercise['name']) ?></h3>
            <img src="<?= htmlspecialchars($currentExercise['image']) ?>" class="exercise-img">
            
            <div class="row">
                <div class="col-md-3">
                    <h5>Set 1</h5>
                    <p>Value: <?= htmlspecialchars($currentExercise['set1']['value']) ?></p>
                    <p>From: <?= htmlspecialchars($currentExercise['set1']['from']) ?></p>
                    <p>To: <?= htmlspecialchars($currentExercise['set1']['to']) ?></p>
                </div>
                <div class="col-md-3">
                    <h5>Set 2</h5>
                    <p>Value: <?= htmlspecialchars($currentExercise['set2']['value']) ?></p>
                    <p>From: <?= htmlspecialchars($currentExercise['set2']['from']) ?></p>
                    <p>To: <?= htmlspecialchars($currentExercise['set2']['to']) ?></p>
                </div>
                <div class="col-md-3">
                    <h5>Set 3</h5>
                    <p>Value: <?= htmlspecialchars($currentExercise['set3']['value']) ?></p>
                    <p>From: <?= htmlspecialchars($currentExercise['set3']['from']) ?></p>
                    <p>To: <?= htmlspecialchars($currentExercise['set3']['to']) ?></p>
                </div>
                <div class="col-md-3">
                    <h5>Set 4</h5>
                    <p>Value: <?= htmlspecialchars($currentExercise['set4']['value']) ?></p>
                    <p>From: <?= htmlspecialchars($currentExercise['set4']['from']) ?></p>
                    <p>To: <?= htmlspecialchars($currentExercise['set4']['to']) ?></p>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-md-6">
                    <p><strong>Rest:</strong> <?= htmlspecialchars($currentExercise['rest']) ?> seconds</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Technique:</strong> <?= htmlspecialchars($currentExercise['technique']) ?></p>
                </div>
            </div>
            
            <?php if (!empty($currentExercise['videoLink'])): ?>
                <div class="mt-3">
                    <p><strong>Video Link:</strong> <?= htmlspecialchars($currentExercise['videoLink']) ?></p>
                </div>
            <?php endif; ?>
        </div>
        
        <h3 class="mb-3 text-center">Select Replacement Exercise</h3>
        
        <div class="search-container">
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Search Exercises</label>
                    <input type="text" class="form-control" id="searchInput" placeholder="Search by exercise name...">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Filter by Category</label>
                    <select class="form-select" id="categoryFilter">
                        <option value="" selected>All Categories</option>
                        <option value="chest">Chest</option>
                        <option value="abs">Abs</option>
                        <option value="triceps">Triceps</option>
                        <option value="back">Back</option>
                        <option value="biceps">Biceps</option>
                        <option value="calf">Calf</option>
                        <option value="calisthenics">Calisthenics</option>
                        <option value="cardio">Cardio</option>
                        <option value="erector">Erector</option>
                        <option value="forearm">Forearm</option>
                        <option value="full-body">Full Body</option>
                        <option value="hip">Hip</option>
                        <option value="leg">Leg</option>
                        <option value="neck">Neck</option>
                        <option value="shoulders">Shoulders</option>
                        <option value="trapezius">Trapezius</option>
                        <option value="yoga">Yoga</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div id="loadingSpinner" class="spinner-border text-primary my-3" role="status" style="display: none;">
            <span class="visually-hidden">Loading...</span>
        </div>
        
        <div class="row g-3" id="exerciseList">
            <div class="col-12 text-center text-muted">
                <p>Enter search terms or select a category to display exercises</p>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            let searchTimeout;
            const searchDelay = 500; // 500ms debounce delay
            
            // Handle real-time search input with debounce
            $('#searchInput').on('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(loadExercises, searchDelay);
            });
            
            // Handle category filter change
            $('#categoryFilter').change(loadExercises);
            
            function loadExercises() {
                const searchTerm = $('#searchInput').val().trim();
                const category = $('#categoryFilter').val();
                
                // Don't load if empty search and no category
                if (searchTerm === '' && category === '') {
                    $('#exerciseList').html('<div class="col-12 text-center text-muted"><p>Enter search terms or select a category to display exercises</p></div>');
                    return;
                }
                
                $('#exerciseList').empty();
                $('#loadingSpinner').show();
                
                $.ajax({
                    url: 'get_exercises.php',
                    type: 'GET',
                    data: { 
                        search: searchTerm,
                        category: category 
                    },
                    dataType: 'json',
                    success: function(exercises) {
                        $('#loadingSpinner').hide();
                        if (exercises.length === 0) {
                            $('#exerciseList').html('<div class="col-12"><div class="alert alert-info">No exercises found matching your criteria.</div></div>');
                            return;
                        }
                        renderExercises(exercises);
                    },
                    error: function() {
                        $('#loadingSpinner').hide();
                        $('#exerciseList').html('<div class="col-12"><div class="alert alert-danger">Error loading exercises. Please try again.</div></div>');
                    }
                });
            }
            
            function renderExercises(exercises) {
                $('#exerciseList').empty();
                
                exercises.forEach(function(exercise) {
                    const exerciseCard = `
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="exercise-card">
                                <div class="exercise-header d-flex align-items-center" onclick="toggleExerciseForm(this)">
                                    <img src="${exercise.image}" class="me-3" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
                                    <h5 class="mb-0">${exercise.name}</h5>
                                </div>
                                
                                <div class="exercise-form">
                                    <form action="update_exercise.php" method="POST" enctype="multipart/form-data" class="mt-3">
                                        <input type="hidden" name="plan_id" value="<?= htmlspecialchars($plan_id) ?>">
                                        <input type="hidden" name="section_index" value="<?= htmlspecialchars($section_index) ?>">
                                        <input type="hidden" name="exercise_index" value="<?= htmlspecialchars($exercise_index) ?>">
                                        <?php if ($alt_index !== null): ?>
                                            <input type="hidden" name="alt_index" value="<?= htmlspecialchars($alt_index) ?>">
                                        <?php endif; ?>
                                        <input type="hidden" name="name" value="${exercise.name}">
                                        <input type="hidden" name="image" value="${exercise.image}">
                                        
                                        <div class="mb-3">
                                            <label class="form-label">SET 1 Value</label>
                                            <input type="number" name="set1_value" class="form-control" min="0">
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col">
                                                <label class="form-label">From</label>
                                                <input type="number" name="set1_from" class="form-control" min="0">
                                            </div>
                                            <div class="col">
                                                <label class="form-label">To</label>
                                                <input type="number" name="set1_to" class="form-control" min="0">
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">SET 2 Value</label>
                                            <input type="number" name="set2_value" class="form-control" min="0">
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col">
                                                <label class="form-label">From</label>
                                                <input type="number" name="set2_from" class="form-control" min="0">
                                            </div>
                                            <div class="col">
                                                <label class="form-label">To</label>
                                                <input type="number" name="set2_to" class="form-control" min="0">
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">SET 3 Value</label>
                                            <input type="number" name="set3_value" class="form-control" min="0">
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col">
                                                <label class="form-label">From</label>
                                                <input type="number" name="set3_from" class="form-control" min="0">
                                            </div>
                                            <div class="col">
                                                <label class="form-label">To</label>
                                                <input type="number" name="set3_to" class="form-control" min="0">
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">SET 4 Value</label>
                                            <input type="number" name="set4_value" class="form-control" min="0">
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col">
                                                <label class="form-label">From</label>
                                                <input type="number" name="set4_from" class="form-control" min="0">
                                            </div>
                                            <div class="col">
                                                <label class="form-label">To</label>
                                                <input type="number" name="set4_to" class="form-control" min="0">
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Rest (seconds)</label>
                                            <input type="number" name="rest" class="form-control" min="0" step="0.5">
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Technique</label>
                                            <input type="text" name="technique" class="form-control">
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Video Link</label>
                                            <input type="text" name="videoLink" class="form-control">
                                        </div>
                                        
                                        <button type="submit" class="btn btn-replace w-100">Confirm Replacement</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    `;
                    $('#exerciseList').append(exerciseCard);
                });
            }
        });
        
        function toggleExerciseForm(element) {
            const card = $(element).closest('.exercise-card');
            const form = card.find('.exercise-form');
            
            $('.exercise-form').not(form).removeClass('show');
            form.toggleClass('show');
            
            if (form.hasClass('show')) {
                $('html, body').animate({
                    scrollTop: form.offset().top - 20
                }, 300);
            }
        }
    </script>
</body>
</html>