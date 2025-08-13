<?php
session_start();
require_once 'db.php';

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Success message handling
if (isset($_SESSION['success'])) {
    $success_message = $_SESSION['success'];
    unset($_SESSION['success']);
}

// Now include navbar after headers are handled
require_once __DIR__ . '/navbar.php';

// Get plan ID
if (!isset($_GET['id'])) {
    header("Location: plans-.php");
    exit();
}

$plan_id = intval($_GET['id']);

// Get plan data
$stmt = $conn->prepare("SELECT * FROM ftraining WHERE id = ?");
$stmt->bind_param("i", $plan_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: plans-.php");
    exit();
}

$plan = $result->fetch_assoc();
$sections = json_decode($plan['sections_json'], true);

// Ensure each section has an exercises array
foreach ($sections as &$section) {
    if (!isset($section['exercises'])) {
        $section['exercises'] = [];
    }
}
unset($section); // Break the reference
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Training Plan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .plan-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .exercise-card {
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: white;
            position: relative;
            transition: all 0.3s;
        }
        .exercise-card.selected {
            border: 2px solid #0d6efd;
            box-shadow: 0 0 10px rgba(13, 110, 253, 0.3);
        }
        .exercise-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 10px;
        }
        .set-info {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }
        .set-box {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 6px;
            flex: 1;
            min-width: 80px;
            text-align: center;
            border: 1px solid #eee;
        }
        .exercise-details {
            margin-top: 15px;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
        .section-header {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alternative-connector {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 15px 0;
        }
        .alternative-connector i {
            background-color: #f8f9fa;
            padding: 8px;
            border-radius: 50%;
            border: 2px solid #ddd;
            color: #6c757d;
        }
        .alternative-label {
            position: absolute;
            top: -10px;
            right: 15px;
            background-color: #28a745;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: bold;
        }
        .replace-exercise-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 10;
        }
        .delete-exercise-btn {
            position: absolute;
            top: 10px;
            right: 117px;
            z-index: 10;
        }
        @media (max-width: 768px) {
            .set-box {
                min-width: 100%;
            }
        }
        .exercise-image {
            height: 400px !important;
            object-fit: contain !important;
        }
        .search-container {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        .search-container .form-control {
            flex-grow: 1;
        }
        .search-container .btn {
            min-width: 100px;
        }
        .add-training-btn {
            margin-bottom: 20px;
        }
        #addExerciseModal .modal-body {
            max-height: 70vh;
            overflow-y: auto;
        }
        .exercise-card-modal {
            cursor: pointer;
            transition: all 0.3s;
        }
        .exercise-card-modal:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        #loadingSpinner {
            display: none;
            margin: 20px auto;
        }
        .exercise-item-container {
            margin-bottom: 20px;
        }
        .video-preview {
            width: 100%;
            max-height: 200px;
            margin-top: 10px;
            display: none;
        }
        .video-upload-container {
            margin-top: 15px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .set-box .mt-1 input {
            width: 76px;
        }
        .set-box .mt-1 {
            display: inline-flex;
        }
        .exercise-card h5 {
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <div class="plan-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Edit Training Plan: <?= htmlspecialchars($plan['plan_name']) ?></h1>
            <a href="plans-.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Plans
            </a>
        </div>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= $_SESSION['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= htmlspecialchars($success_message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <form action="update_plan.php" method="POST" enctype="multipart/form-data" id="trainingPlanForm">
            <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
            
            <div class="mb-3">
                <label class="form-label">Plan Name</label>
                <input type="text" class="form-control" name="plan_name" value="<?= htmlspecialchars($plan['plan_name']) ?>" required>
            </div>
            
            <div id="trainingContainer">
                <?php foreach ($sections as $sectionIndex => $section): ?>
                <div class="border p-3 p-md-4 mb-4 rounded bg-light training-day-section" data-section-index="<?= $sectionIndex ?>">
                    <div class="section-header">
                        <h3 class="h4 mb-0">Training Day #<?= $sectionIndex + 1 ?></h3>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <label class="form-label">Training Day Type</label>
                            <select class="form-select" name="sections[<?= $sectionIndex ?>][day_type]" required>
                                <option value="back -خلفيات" <?= $section['day_type'] == 'back -خلفيات' ? 'selected' : '' ?>>back - خلفيات</option>
                                <option value="fronts - اماميات" <?= $section['day_type'] == 'fronts - اماميات' ? 'selected' : '' ?>>Fronts - اماميات</option>
                                <option value="upper" <?= $section['day_type'] == 'upper' ? 'selected' : '' ?>>Upper Body</option>
                                <option value="lower" <?= $section['day_type'] == 'lower' ? 'selected' : '' ?>>Lower Body</option>
                                <option value="chest" <?= $section['day_type'] == 'chest' ? 'selected' : '' ?>>Chest</option>
                                <option value="triceps" <?= $section['day_type'] == 'triceps' ? 'selected' : '' ?>>Triceps</option>
                                <option value="back" <?= $section['day_type'] == 'back' ? 'selected' : '' ?>>Back</option>
                                <option value="biceps" <?= $section['day_type'] == 'biceps' ? 'selected' : '' ?>>Biceps</option>
                                <option value="shoulders" <?= $section['day_type'] == 'shoulders' ? 'selected' : '' ?>>Shoulders</option>
                                <option value="push" <?= $section['day_type'] == 'push' ? 'selected' : '' ?>>Push</option>
                                <option value="pull" <?= $section['day_type'] == 'pull' ? 'selected' : '' ?>>Pull</option>
                                <option value="legs" <?= $section['day_type'] == 'legs' ? 'selected' : '' ?>>Legs</option>
                                <option value="abs" <?= $section['day_type'] == 'abs' ? 'selected' : '' ?>>Abs</option>
                                <option value="cardio" <?= $section['day_type'] == 'cardio' ? 'selected' : '' ?>>Cardio</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Custom Day Name (optional)</label>
                            <input type="text" class="form-control" name="sections[<?= $sectionIndex ?>][custom_day]" 
                                   value="<?= htmlspecialchars($section['custom_day'] ?? '') ?>" placeholder="e.g. Strength Plan A">
                        </div>
                    </div>
                    
                    <div class="exercise-list row">
                        <?php foreach ($section['exercises'] as $exerciseIndex => $exercise): ?>
                        <div class="col-md-4 mb-3 exercise-item-container">
                            <div class="exercise-card position-relative" id="exercise-<?= $sectionIndex ?>-<?= $exerciseIndex ?>">
                                <a href="training_replacement.php?plan_id=<?= $plan_id ?>&section_index=<?= $sectionIndex ?>&exercise_index=<?= $exerciseIndex ?>&current_name=<?= urlencode($exercise['name']) ?>&current_image=<?= urlencode($exercise['image']) ?>&set1_value=<?= $exercise['set1']['value'] ?? '' ?>&set1_from=<?= $exercise['set1']['from'] ?? '' ?>&set1_to=<?= $exercise['set1']['to'] ?? '' ?>&set2_value=<?= $exercise['set2']['value'] ?? '' ?>&set2_from=<?= $exercise['set2']['from'] ?? '' ?>&set2_to=<?= $exercise['set2']['to'] ?? '' ?>&set3_value=<?= $exercise['set3']['value'] ?? '' ?>&set3_from=<?= $exercise['set3']['from'] ?? '' ?>&set3_to=<?= $exercise['set3']['to'] ?? '' ?>&set4_value=<?= $exercise['set4']['value'] ?? '' ?>&set4_from=<?= $exercise['set4']['from'] ?? '' ?>&set4_to=<?= $exercise['set4']['to'] ?? '' ?>&rest=<?= $exercise['rest'] ?? '' ?>&technique=<?= urlencode($exercise['technique'] ?? '') ?>&videoLink=<?= urlencode($exercise['videoLink'] ?? '') ?>" 
                                   class="btn btn-sm btn-warning replace-exercise-btn">
                                    <i class="fas fa-exchange-alt"></i> Replace
                                </a>
                                <button type="button" class="btn btn-sm btn-danger delete-exercise-btn" 
                                        data-section-index="<?= $sectionIndex ?>" 
                                        data-exercise-index="<?= $exerciseIndex ?>">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                                
                                <input type="hidden" name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][name]" value="<?= htmlspecialchars($exercise['name']) ?>">
                                <input type="hidden" name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][image]" value="<?= htmlspecialchars($exercise['image']) ?>">
                                <input type="hidden" name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][uploaded_video]" value="<?= htmlspecialchars($exercise['uploaded_video'] ?? '') ?>">
                                
                                <h5 class="h5"><?= htmlspecialchars($exercise['name']) ?></h5>
                                <?php if (!empty($exercise['image'])): ?>
                                    <img src="<?= htmlspecialchars($exercise['image']) ?>" class="exercise-image" alt="<?= htmlspecialchars($exercise['name']) ?>">
                                <?php endif; ?>
                                
                                <div class="exercise-details">
                                    <div class="set-info">
                                        <div class="set-box">
                                            <strong>Set 1</strong>
                                            <input type="text" class="form-control text-center" 
                                                   name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][set1][value]" 
                                                   value="<?= htmlspecialchars($exercise['set1']['value'] ?? '') ?>" 
                                                   placeholder="Value">
                                            <div class="row mt-1">
                                                <div class="col">
                                                    <input type="text" class="form-control text-center" 
                                                           name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][set1][from]" 
                                                           value="<?= htmlspecialchars($exercise['set1']['from'] ?? '') ?>" 
                                                           placeholder="From">
                                                </div>
                                                <div class="col">
                                                    <input type="text" class="form-control text-center" 
                                                           name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][set1][to]" 
                                                           value="<?= htmlspecialchars($exercise['set1']['to'] ?? '') ?>" 
                                                           placeholder="To">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="set-box">
                                            <strong>Set 2</strong>
                                            <input type="text" class="form-control text-center" 
                                                   name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][set2][value]" 
                                                   value="<?= htmlspecialchars($exercise['set2']['value'] ?? '') ?>" 
                                                   placeholder="Value">
                                            <div class="row mt-1">
                                                <div class="col">
                                                    <input type="text" class="form-control text-center" 
                                                           name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][set2][from]" 
                                                           value="<?= htmlspecialchars($exercise['set2']['from'] ?? '') ?>" 
                                                           placeholder="From">
                                                </div>
                                                <div class="col">
                                                    <input type="text" class="form-control text-center" 
                                                           name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][set2][to]" 
                                                           value="<?= htmlspecialchars($exercise['set2']['to'] ?? '') ?>" 
                                                           placeholder="To">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="set-box">
                                            <strong>Set 3</strong>
                                            <input type="text" class="form-control text-center" 
                                                   name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][set3][value]" 
                                                   value="<?= htmlspecialchars($exercise['set3']['value'] ?? '') ?>" 
                                                   placeholder="Value">
                                            <div class="row mt-1">
                                                <div class="col">
                                                    <input type="text" class="form-control text-center" 
                                                           name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][set3][from]" 
                                                           value="<?= htmlspecialchars($exercise['set3']['from'] ?? '') ?>" 
                                                           placeholder="From">
                                                </div>
                                                <div class="col">
                                                    <input type="text" class="form-control text-center" 
                                                           name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][set3][to]" 
                                                           value="<?= htmlspecialchars($exercise['set3']['to'] ?? '') ?>" 
                                                           placeholder="To">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="set-box">
                                            <strong>Set 4</strong>
                                            <input type="text" class="form-control text-center" 
                                                   name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][set4][value]" 
                                                   value="<?= htmlspecialchars($exercise['set4']['value'] ?? '') ?>" 
                                                   placeholder="Value">
                                            <div class="row mt-1">
                                                <div class="col">
                                                    <input type="text" class="form-control text-center" 
                                                           name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][set4][from]" 
                                                           value="<?= htmlspecialchars($exercise['set4']['from'] ?? '') ?>" 
                                                           placeholder="From">
                                                </div>
                                                <div class="col">
                                                    <input type="text" class="form-control text-center" 
                                                           name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][set4][to]" 
                                                           value="<?= htmlspecialchars($exercise['set4']['to'] ?? '') ?>" 
                                                           placeholder="To">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">Rest (seconds)</label>
                                            <input type="text" class="form-control" 
                                                   name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][rest]" 
                                                   value="<?= htmlspecialchars($exercise['rest']) ?>">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">Technique</label>
                                            <input type="text" class="form-control" 
                                                   name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][technique]" 
                                                   value="<?= htmlspecialchars($exercise['technique'] ?? '') ?>">
                                        </div>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <label class="form-label">Video Link</label>
                                        <input type="text" class="form-control" 
                                               name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][videoLink]" 
                                               value="<?= htmlspecialchars($exercise['videoLink'] ?? '') ?>">
                                    </div>
                                    
                                    <div class="video-upload-container">
                                        <label class="form-label">Custom Exercise Video</label>
                                        <?php if (!empty($exercise['uploaded_video'])): ?>
                                            <video controls class="video-preview" id="video-preview-<?= $sectionIndex ?>-<?= $exerciseIndex ?>">
                                                <source src="<?= htmlspecialchars($exercise['uploaded_video']) ?>" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                            <button type="button" class="btn btn-sm btn-info mb-2" onclick="document.getElementById('video-preview-<?= $sectionIndex ?>-<?= $exerciseIndex ?>').style.display='block'">
                                                <i class="fas fa-eye"></i> Preview Video
                                            </button>
                                        <?php endif; ?>
                                        <input type="file" class="form-control" 
                                               name="video_uploads[<?= $sectionIndex ?>][<?= $exerciseIndex ?>]" 
                                               accept="video/*">
                                        <small class="text-muted">Upload a custom video for this exercise (optional)</small>
                                    </div>
                                </div>
                                
                                <?php if (!empty($exercise['alternatives'])): ?>
                                    <div class="alternative-connector">
                                        <i class="fas fa-exchange-alt"></i>
                                    </div>
                                    
                                    <div class="exercise-card position-relative" style="background-color: #f8f9fa;">
                                        <div class="alternative-label">
                                            Alternative
                                        </div>
                                        
                                        <?php foreach ($exercise['alternatives'] as $altIndex => $alternative): ?>
                                            <div class="position-relative" id="alternative-<?= $sectionIndex ?>-<?= $exerciseIndex ?>-<?= $altIndex ?>">
                                                <a href="training_replacement.php?plan_id=<?= $plan_id ?>&section_index=<?= $sectionIndex ?>&exercise_index=<?= $exerciseIndex ?>&alt_index=<?= $altIndex ?>&current_name=<?= urlencode($alternative['name']) ?>&current_image=<?= urlencode($alternative['image']) ?>&set1_value=<?= $alternative['set1']['value'] ?? '' ?>&set1_from=<?= $alternative['set1']['from'] ?? '' ?>&set1_to=<?= $alternative['set1']['to'] ?? '' ?>&set2_value=<?= $alternative['set2']['value'] ?? '' ?>&set2_from=<?= $alternative['set2']['from'] ?? '' ?>&set2_to=<?= $alternative['set2']['to'] ?? '' ?>&set3_value=<?= $alternative['set3']['value'] ?? '' ?>&set3_from=<?= $alternative['set3']['from'] ?? '' ?>&set3_to=<?= $alternative['set3']['to'] ?? '' ?>&set4_value=<?= $alternative['set4']['value'] ?? '' ?>&set4_from=<?= $alternative['set4']['from'] ?? '' ?>&set4_to=<?= $alternative['set4']['to'] ?? '' ?>&rest=<?= $alternative['rest'] ?? '' ?>&technique=<?= urlencode($alternative['technique'] ?? '') ?>&videoLink=<?= urlencode($alternative['videoLink'] ?? '') ?>" 
                                                   class="btn btn-sm btn-warning replace-exercise-btn">
                                                    <i class="fas fa-exchange-alt"></i> Replace
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger delete-exercise-btn" 
                                                        data-section-index="<?= $sectionIndex ?>" 
                                                        data-exercise-index="<?= $exerciseIndex ?>" 
                                                        data-alt-index="<?= $altIndex ?>">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                                
                                                <input type="hidden" name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][name]" value="<?= htmlspecialchars($alternative['name']) ?>">
                                                <input type="hidden" name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][image]" value="<?= htmlspecialchars($alternative['image']) ?>">
                                                <input type="hidden" name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][uploaded_video]" value="<?= htmlspecialchars($alternative['uploaded_video'] ?? '') ?>">
                                                
                                                <h5 class="h5"><?= htmlspecialchars($alternative['name']) ?></h5>
                                                <?php if (!empty($alternative['image'])): ?>
                                                    <img src="<?= htmlspecialchars($alternative['image']) ?>" class="exercise-image" alt="<?= htmlspecialchars($alternative['name']) ?>">
                                                <?php endif; ?>
                                                
                                                <div class="exercise-details">
                                                    <div class="set-info">
                                                        <div class="set-box">
                                                            <strong>Set 1</strong>
                                                            <input type="text" class="form-control text-center" 
                                                                   name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][set1][value]" 
                                                                   value="<?= htmlspecialchars($alternative['set1']['value'] ?? (is_array($alternative['set1']) ? '' : $alternative['set1'])) ?>" 
                                                                   placeholder="Value">
                                                            <div class="row mt-1">
                                                                <div class="col">
                                                                    <input type="text" class="form-control text-center" 
                                                                           name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][set1][from]" 
                                                                           value="<?= htmlspecialchars($alternative['set1']['from'] ?? '') ?>" 
                                                                           placeholder="From">
                                                                </div>
                                                                <div class="col">
                                                                    <input type="text" class="form-control text-center" 
                                                                           name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][set1][to]" 
                                                                           value="<?= htmlspecialchars($alternative['set1']['to'] ?? '') ?>" 
                                                                           placeholder="To">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="set-box">
                                                            <strong>Set 2</strong>
                                                            <input type="text" class="form-control text-center" 
                                                                   name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][set2][value]" 
                                                                   value="<?= htmlspecialchars($alternative['set2']['value'] ?? (is_array($alternative['set2']) ? '' : $alternative['set2'])) ?>" 
                                                                   placeholder="Value">
                                                            <div class="row mt-1">
                                                                <div class="col">
                                                                    <input type="text" class="form-control text-center" 
                                                                           name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][set2][from]" 
                                                                           value="<?= htmlspecialchars($alternative['set2']['from'] ?? '') ?>" 
                                                                           placeholder="From">
                                                                </div>
                                                                <div class="col">
                                                                    <input type="text" class="form-control text-center" 
                                                                           name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][set2][to]" 
                                                                           value="<?= htmlspecialchars($alternative['set2']['to'] ?? '') ?>" 
                                                                           placeholder="To">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="set-box">
                                                            <strong>Set 3</strong>
                                                            <input type="text" class="form-control text-center" 
                                                                   name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][set3][value]" 
                                                                   value="<?= htmlspecialchars($alternative['set3']['value'] ?? (is_array($alternative['set3']) ? '' : $alternative['set3'])) ?>" 
                                                                   placeholder="Value">
                                                            <div class="row mt-1">
                                                                <div class="col">
                                                                    <input type="text" class="form-control text-center" 
                                                                           name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][set3][from]" 
                                                                           value="<?= htmlspecialchars($alternative['set3']['from'] ?? '') ?>" 
                                                                           placeholder="From">
                                                                </div>
                                                                <div class="col">
                                                                    <input type="text" class="form-control text-center" 
                                                                           name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][set3][to]" 
                                                                           value="<?= htmlspecialchars($alternative['set3']['to'] ?? '') ?>" 
                                                                           placeholder="To">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="set-box">
                                                            <strong>Set 4</strong>
                                                            <input type="text" class="form-control text-center" 
                                                                   name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][set4][value]" 
                                                                   value="<?= htmlspecialchars($alternative['set4']['value'] ?? (is_array($alternative['set4']) ? '' : $alternative['set4'])) ?>" 
                                                                   placeholder="Value">
                                                            <div class="row mt-1">
                                                                <div class="col">
                                                                    <input type="text" class="form-control text-center" 
                                                                           name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][set4][from]" 
                                                                           value="<?= htmlspecialchars($alternative['set4']['from'] ?? '') ?>" 
                                                                           placeholder="From">
                                                                </div>
                                                                <div class="col">
                                                                    <input type="text" class="form-control text-center" 
                                                                           name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][set4][to]" 
                                                                           value="<?= htmlspecialchars($alternative['set4']['to'] ?? '') ?>" 
                                                                           placeholder="To">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6 mb-2">
                                                            <label class="form-label">Rest (seconds)</label>
                                                            <input type="text" class="form-control" 
                                                                   name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][rest]" 
                                                                   value="<?= htmlspecialchars($alternative['rest']) ?>">
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <label class="form-label">Technique</label>
                                                            <input type="text" class="form-control" 
                                                                   name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][technique]" 
                                                                   value="<?= htmlspecialchars($alternative['technique'] ?? '') ?>">
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="mb-2">
                                                        <label class="form-label">Video Link</label>
                                                        <input type="text" class="form-control" 
                                                               name="sections[<?= $sectionIndex ?>][exercises][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>][videoLink]" 
                                                               value="<?= htmlspecialchars($alternative['videoLink'] ?? '') ?>">
                                                    </div>
                                                    
                                                    <div class="video-upload-container">
                                                        <label class="form-label">Custom Exercise Video</label>
                                                        <?php if (!empty($alternative['uploaded_video'])): ?>
                                                            <video controls class="video-preview" id="video-preview-<?= $sectionIndex ?>-<?= $exerciseIndex ?>-<?= $altIndex ?>">
                                                                <source src="<?= htmlspecialchars($alternative['uploaded_video']) ?>" type="video/mp4">
                                                                Your browser does not support the video tag.
                                                            </video>
                                                            <button type="button" class="btn btn-sm btn-info mb-2" onclick="document.getElementById('video-preview-<?= $sectionIndex ?>-<?= $exerciseIndex ?>-<?= $altIndex ?>').style.display='block'">
                                                                <i class="fas fa-eye"></i> Preview Video
                                                            </button>
                                                        <?php endif; ?>
                                                        <input type="file" class="form-control" 
                                                               name="video_uploads[<?= $sectionIndex ?>][<?= $exerciseIndex ?>][alternatives][<?= $altIndex ?>]" 
                                                               accept="video/*">
                                                        <small class="text-muted">Upload a custom video for this exercise (optional)</small>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button type="button" class="btn btn-primary add-exercise-btn" data-section-index="<?= $sectionIndex ?>">
                        <i class="fas fa-plus me-1"></i> Add Exercise
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="mt-4">
                <div class="d-flex justify-content-start mb-2">
                    <button type="button" class="btn btn-primary" id="addDayBtn">
                        <i class="fas fa-plus me-1"></i> Add Training Day
                    </button>
                </div>
                <div class="d-flex flex-wrap justify-content-start gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Save Changes
                    </button>
                    <a href="plans-.php" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i> Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Add Exercise Modal -->
    <div class="modal fade" id="addExerciseModal" tabindex="-1" aria-labelledby="addExerciseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addExerciseModalLabel">Add New Exercise</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="search-container mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Search Exercises</label>
                                <input type="text" class="form-control" id="searchInput" placeholder="Search by exercise name...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Filter by Category</label>
                                <select class="form-select" id="categoryFilter">
                                    <option value="" selected>All Categories</option>
                                    <option value="fronts - امامي">Front - اماميات</option>
                                    <option value="back - خلفيات">back - خلفيات</option>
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
                    
                    <div id="loadingSpinner" class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    
                    <div class="row">
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3" id="exerciseItemsContainer"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Delete exercise functionality
            document.querySelectorAll('.delete-exercise-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const sectionIndex = this.getAttribute('data-section-index');
                    const exerciseIndex = this.getAttribute('data-exercise-index');
                    const altIndex = this.getAttribute('data-alt-index');
                    
                    if (confirm('Are you sure you want to delete this exercise?')) {
                        if (altIndex !== null) {
                            // Delete alternative exercise
                            const altElement = document.getElementById(`alternative-${sectionIndex}-${exerciseIndex}-${altIndex}`);
                            if (altElement) {
                                altElement.remove();
                            }
                        } else {
                            // Delete main exercise
                            const exerciseElement = document.getElementById(`exercise-${sectionIndex}-${exerciseIndex}`);
                            if (exerciseElement) {
                                exerciseElement.remove();
                            }
                        }
                    }
                });
            });
            
            // Add exercise button functionality
            document.querySelectorAll('.add-exercise-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const sectionIndex = this.getAttribute('data-section-index');
                    const modal = new bootstrap.Modal(document.getElementById('addExerciseModal'));
                    modal.show();
                    
                    // Store the section index in the modal for later use
                    document.getElementById('addExerciseModal').dataset.sectionIndex = sectionIndex;
                    
                    // Load exercises when modal is shown
                    loadExercises('');
                });
            });
            
            // Add day button functionality
            document.getElementById('addDayBtn').addEventListener('click', function() {
                const sections = document.querySelectorAll('#trainingContainer > .training-day-section');
                const newSectionIndex = sections.length;
                
                const newSection = document.createElement('div');
                newSection.className = 'border p-3 p-md-4 mb-4 rounded bg-light training-day-section';
                newSection.dataset.sectionIndex = newSectionIndex;
                newSection.innerHTML = `
                    <div class="section-header">
                        <h3 class="h4 mb-0">Training Day #${newSectionIndex + 1}</h3>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <label class="form-label">Training Day Type</label>
                            <select class="form-select" name="sections[${newSectionIndex}][day_type]" required>
                                <option value="" selected disabled>Select training day type</option>
                                <option value="fronts - امامي">Front - اماميات</option>
                                <option value="back - خلفيات">back - خلفيات</option>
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
                            <label class="form-label">Custom Day Name (optional)</label>
                            <input type="text" class="form-control" name="sections[${newSectionIndex}][custom_day]" placeholder="e.g. Strength Plan A">
                        </div>
                    </div>
                    
                    <div class="exercise-list row"></div>
                    
                    <button type="button" class="btn btn-primary add-exercise-btn" data-section-index="${newSectionIndex}">
                        <i class="fas fa-plus me-1"></i> Add Exercise
                    </button>
                `;
                
                // Add event listener for the new section's add exercise button
                newSection.querySelector('.add-exercise-btn').addEventListener('click', function() {
                    const sectionIndex = this.getAttribute('data-section-index');
                    const modal = new bootstrap.Modal(document.getElementById('addExerciseModal'));
                    modal.show();
                    document.getElementById('addExerciseModal').dataset.sectionIndex = sectionIndex;
                    loadExercises('');
                });
                
                document.getElementById('trainingContainer').appendChild(newSection);
            });
            
            // Handle category filter change in modal
            document.getElementById('categoryFilter').addEventListener('change', function() {
                const category = this.value;
                loadExercises(category);
            });
            
            // Handle search input in modal
            document.getElementById('searchInput').addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                filterExercises(searchTerm);
            });
        });
        
        function loadExercises(category) {
            const exerciseContainer = document.getElementById('exerciseItemsContainer');
            exerciseContainer.innerHTML = '';
            document.getElementById('loadingSpinner').style.display = 'block';
            
            fetch(`get_gymexercises.php?category=${category}`)
                .then(response => response.json())
                .then(exercises => {
                    document.getElementById('loadingSpinner').style.display = 'none';
                    renderExercises(exercises);
                    
                    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
                    if (searchTerm) {
                        filterExercises(searchTerm);
                    }
                })
                .catch(error => {
                    document.getElementById('loadingSpinner').style.display = 'none';
                    console.error('Error loading exercises:', error);
                    exerciseContainer.innerHTML = '<div class="col-12"><div class="alert alert-danger">Error loading exercises. Please try again.</div></div>';
                });
        }
        
        function renderExercises(exercises) {
            const exerciseContainer = document.getElementById('exerciseItemsContainer');
            exerciseContainer.innerHTML = '';
            
            if (exercises.length === 0) {
                exerciseContainer.innerHTML = '<div class="col-12"><div class="alert alert-info">No exercises found.</div></div>';
                return;
            }
            
            exercises.forEach(exercise => {
                const col = document.createElement('div');
                col.className = 'col';
                col.innerHTML = `
                    <div class="exercise-card-modal card h-100" onclick="selectExerciseForSection('${exercise.name.replace(/'/g, "\\'")}', '${exercise.image.replace(/'/g, "\\'")}', '${exercise.category.replace(/'/g, "\\'")}')">
                        <img src="${exercise.image}" class="card-img-top" alt="${exercise.name}" style="height: 150px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title">${exercise.name}</h5>
                            <p class="card-text text-muted">${exercise.category}</p>
                        </div>
                    </div>
                `;
                exerciseContainer.appendChild(col);
            });
        }
        
        function filterExercises(searchTerm) {
            const exerciseContainer = document.getElementById('exerciseItemsContainer');
            const cards = exerciseContainer.querySelectorAll('.exercise-card-modal');
            
            if (searchTerm.length === 0) {
                cards.forEach(card => {
                    card.closest('.col').style.display = 'block';
                });
                return;
            }
            
            cards.forEach(card => {
                const exerciseName = card.querySelector('.card-title').textContent.toLowerCase();
                if (exerciseName.includes(searchTerm)) {
                    card.closest('.col').style.display = 'block';
                } else {
                    card.closest('.col').style.display = 'none';
                }
            });
        }
        
        function selectExerciseForSection(name, image, category) {
            const modal = document.getElementById('addExerciseModal');
            const sectionIndex = modal.dataset.sectionIndex;
            const section = document.querySelector(`.training-day-section[data-section-index="${sectionIndex}"]`);
            const exerciseList = section.querySelector('.exercise-list');
            
            const exerciseIndex = exerciseList.querySelectorAll('.exercise-item-container').length;
            
            const col = document.createElement('div');
            col.className = 'col-md-4 mb-3 exercise-item-container';
            col.innerHTML = `
                <div class="exercise-card position-relative selected" id="exercise-${sectionIndex}-${exerciseIndex}">
                    <button type="button" class="btn btn-sm btn-danger delete-exercise-btn" 
                            data-section-index="${sectionIndex}" 
                            data-exercise-index="${exerciseIndex}">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                    
                    <input type="hidden" name="sections[${sectionIndex}][exercises][${exerciseIndex}][name]" value="${name}">
                    <input type="hidden" name="sections[${sectionIndex}][exercises][${exerciseIndex}][image]" value="${image}">
                    <input type="hidden" name="sections[${sectionIndex}][exercises][${exerciseIndex}][uploaded_video]" value="">
                    
                    <h5 class="h5">${name}</h5>
                    <img src="${image}" class="exercise-image" alt="${name}">
                    
                    <div class="exercise-details">
                        <div class="set-info">
                            <div class="set-box">
                                <strong>Set 1</strong>
                                <input type="text" class="form-control text-center" 
                                       name="sections[${sectionIndex}][exercises][${exerciseIndex}][set1][value]" 
                                       placeholder="Value">
                                <div class="row mt-1">
                                    <div class="col">
                                        <input type="text" class="form-control text-center" 
                                               name="sections[${sectionIndex}][exercises][${exerciseIndex}][set1][from]" 
                                               placeholder="From">
                                    </div>
                                    <div class="col">
                                        <input type="text" class="form-control text-center" 
                                               name="sections[${sectionIndex}][exercises][${exerciseIndex}][set1][to]" 
                                               placeholder="To">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="set-box">
                                <strong>Set 2</strong>
                                <input type="text" class="form-control text-center" 
                                       name="sections[${sectionIndex}][exercises][${exerciseIndex}][set2][value]" 
                                       placeholder="Value">
                                <div class="row mt-1">
                                    <div class="col">
                                        <input type="text" class="form-control text-center" 
                                               name="sections[${sectionIndex}][exercises][${exerciseIndex}][set2][from]" 
                                               placeholder="From">
                                    </div>
                                    <div class="col">
                                        <input type="text" class="form-control text-center" 
                                               name="sections[${sectionIndex}][exercises][${exerciseIndex}][set2][to]" 
                                               placeholder="To">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="set-box">
                                <strong>Set 3</strong>
                                <input type="text" class="form-control text-center" 
                                       name="sections[${sectionIndex}][exercises][${exerciseIndex}][set3][value]" 
                                       placeholder="Value">
                                <div class="row mt-1">
                                    <div class="col">
                                        <input type="text" class="form-control text-center" 
                                               name="sections[${sectionIndex}][exercises][${exerciseIndex}][set3][from]" 
                                               placeholder="From">
                                    </div>
                                    <div class="col">
                                        <input type="text" class="form-control text-center" 
                                               name="sections[${sectionIndex}][exercises][${exerciseIndex}][set3][to]" 
                                               placeholder="To">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="set-box">
                                <strong>Set 4</strong>
                                <input type="text" class="form-control text-center" 
                                       name="sections[${sectionIndex}][exercises][${exerciseIndex}][set4][value]" 
                                       placeholder="Value">
                                <div class="row mt-1">
                                    <div class="col">
                                        <input type="text" class="form-control text-center" 
                                               name="sections[${sectionIndex}][exercises][${exerciseIndex}][set4][from]" 
                                               placeholder="From">
                                    </div>
                                    <div class="col">
                                        <input type="text" class="form-control text-center" 
                                               name="sections[${sectionIndex}][exercises][${exerciseIndex}][set4][to]" 
                                               placeholder="To">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Rest (seconds)</label>
                                <input type="text" class="form-control" 
                                       name="sections[${sectionIndex}][exercises][${exerciseIndex}][rest]" value="60">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label">Technique</label>
                                <input type="text" class="form-control" 
                                       name="sections[${sectionIndex}][exercises][${exerciseIndex}][technique]" placeholder="e.g. Drop set">
                            </div>
                        </div>
                        
                        <div class="mb-2">
                            <label class="form-label">Video Link</label>
                            <input type="text" class="form-control" 
                                   name="sections[${sectionIndex}][exercises][${exerciseIndex}][videoLink]" placeholder="YouTube or other video link">
                        </div>
                        
                        <div class="video-upload-container">
                            <label class="form-label">Custom Exercise Video</label>
                            <input type="file" class="form-control" 
                                   name="video_uploads[${sectionIndex}][${exerciseIndex}]" 
                                   accept="video/*">
                            <small class="text-muted">Upload a custom video for this exercise (optional)</small>
                        </div>
                    </div>
                </div>
            `;
            
            exerciseList.appendChild(col);
            
            // Add delete event listener
            col.querySelector('.delete-exercise-btn').addEventListener('click', function() {
                const sectionIndex = this.getAttribute('data-section-index');
                const exerciseIndex = this.getAttribute('data-exercise-index');
                
                if (confirm('Are you sure you want to delete this exercise?')) {
                    const exerciseElement = document.getElementById(`exercise-${sectionIndex}-${exerciseIndex}`);
                    if (exerciseElement) {
                        exerciseElement.remove();
                    }
                }
            });
            
            // Close the modal
            bootstrap.Modal.getInstance(document.getElementById('addExerciseModal')).hide();
        }
    </script>
</body>
</html>