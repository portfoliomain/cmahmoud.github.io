<?php
// Enable errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// DB connection
$conn = new mysqli("127.0.0.1:3306", "u397573888_nutrition", "Eldiary@01154365122", "u397573888_nutrition");

// Check connection
if ($conn->connect_error) {
    die("<div style='color:red;'>❌ DB Connection Failed: " . $conn->connect_error . "</div>");
}

// Get plan name from URL
$planName = isset($_GET['plan']) ? $conn->real_escape_string($_GET['plan']) : '';

if (empty($planName)) {
    die("<div class='alert alert-danger'>No plan specified</div>");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn->begin_transaction();
    
    try {
        // First delete all existing exercises for this plan
        $deleteSql = "DELETE FROM new_training WHERE plan_name = ?";
        $deleteStmt = $conn->prepare($deleteSql);
        $deleteStmt->bind_param("s", $planName);
        $deleteStmt->execute();
        
        // Insert updated exercises
        foreach ($_POST['exercises'] as $exercise) {
            $isCustom = isset($exercise['is_custom']) ? 1 : 0;
            $isAlternative = isset($exercise['is_alternative']) ? 1 : 0;
            $parentId = isset($exercise['parent_exercise_id']) ? $exercise['parent_exercise_id'] : null;
            
            $insertSql = "INSERT INTO new_training (
                plan_name, day, exercise_name, image, video, sets, reps, rpe, rest, 
                technique, is_custom, is_alternative, parent_exercise_id, category_type
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $insertStmt = $conn->prepare($insertSql);
            $insertStmt->bind_param(
                "sssssiiissiiis",
                $planName,
                $exercise['day'],
                $exercise['name'],
                $exercise['image'],
                $exercise['video'],
                $exercise['sets'],
                $exercise['reps'],
                $exercise['rpe'],
                $exercise['rest'],
                $exercise['technique'],
                $isCustom,
                $isAlternative,
                $parentId,
                $exercise['category']
            );
            $insertStmt->execute();
            $exerciseId = $insertStmt->insert_id;
            
            // Handle alternatives if they exist
            if (!empty($exercise['alternatives'])) {
                foreach ($exercise['alternatives'] as $alt) {
                    $altIsCustom = isset($alt['is_custom']) ? 1 : 0;
                    
                    $altSql = "INSERT INTO new_training (
                        plan_name, day, exercise_name, image, video, sets, reps, rpe, rest, 
                        technique, is_custom, is_alternative, parent_exercise_id, category_type
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?)";
                    
                    $altStmt = $conn->prepare($altSql);
                    $altStmt->bind_param(
                        "sssssiiissiis",
                        $planName,
                        $alt['day'],
                        $alt['name'],
                        $alt['image'],
                        $alt['video'],
                        $alt['sets'],
                        $alt['reps'],
                        $alt['rpe'],
                        $alt['rest'],
                        $alt['technique'],
                        $altIsCustom,
                        $exerciseId,
                        $alt['category']
                    );
                    $altStmt->execute();
                }
            }
        }
        
        $conn->commit();
        header("Location: new_plans.php");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        die("<div class='alert alert-danger'>Error updating plan: " . $e->getMessage() . "</div>");
    }
}

// Fetch plan data
$sql = "SELECT * FROM new_training WHERE plan_name = ? ORDER BY is_alternative, parent_exercise_id, id";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $planName);
$stmt->execute();
$result = $stmt->get_result();

$planExercises = [];
$alternatives = [];

while ($row = $result->fetch_assoc()) {
    if ($row['is_alternative'] == 1) {
        $alternatives[$row['parent_exercise_id']][] = $row;
    } else {
        $planExercises[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Plan: <?= htmlspecialchars($planName) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .exercise-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            background-color: #f9f9f9;
        }
        .alternative-card {
            border-left: 4px solid #007bff;
            margin-left: 30px;
            margin-top: 10px;
            background-color: #f0f8ff;
        }
        .custom-exercise {
            border-left: 4px solid #28a745;
        }
        .remove-exercise {
            color: #dc3545;
            cursor: pointer;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Edit Plan: <?= htmlspecialchars($planName) ?></h1>
            <a href="new_plans.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Plans
            </a>
        </div>

        <form method="post" id="planForm" enctype="multipart/form-data">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Plan Details</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Plan Name</label>
                            <input type="text" class="form-control" name="plan_name" value="<?= htmlspecialchars($planName) ?>" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <div id="exercisesContainer">
                <?php foreach ($planExercises as $index => $exercise): ?>
                    <div class="exercise-card <?= $exercise['is_custom'] ? 'custom-exercise' : '' ?>">
                        <input type="hidden" name="exercises[<?= $index ?>][id]" value="<?= $exercise['id'] ?>">
                        <input type="hidden" name="exercises[<?= $index ?>][is_custom]" value="<?= $exercise['is_custom'] ? '1' : '0' ?>">
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5>Exercise #<?= $index + 1 ?></h5>
                            <button type="button" class="btn btn-sm btn-danger remove-exercise-btn">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Day</label>
                                <input type="text" class="form-control" name="exercises[<?= $index ?>][day]" value="<?= htmlspecialchars($exercise['day']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Exercise Name</label>
                                <input type="text" class="form-control" name="exercises[<?= $index ?>][name]" value="<?= htmlspecialchars($exercise['exercise_name']) ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select" name="exercises[<?= $index ?>][category]">
                                    <option value="chest" <?= $exercise['category_type'] === 'chest' ? 'selected' : '' ?>>Chest</option>
                                    <option value="triceps" <?= $exercise['category_type'] === 'triceps' ? 'selected' : '' ?>>Triceps</option>
                                    <option value="back" <?= $exercise['category_type'] === 'back' ? 'selected' : '' ?>>Back</option>
                                    <option value="biceps" <?= $exercise['category_type'] === 'biceps' ? 'selected' : '' ?>>Biceps</option>
                                    <option value="shoulders" <?= $exercise['category_type'] === 'shoulders' ? 'selected' : '' ?>>Shoulders</option>
                                    <option value="legs" <?= $exercise['category_type'] === 'legs' ? 'selected' : '' ?>>Legs</option>
                                    <option value="abs" <?= $exercise['category_type'] === 'abs' ? 'selected' : '' ?>>Abs</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Exercise Image</label>
                                <input type="file" class="form-control" name="exercises[<?= $index ?>][image_upload]" accept="image/*,.gif">
                                <?php if (!empty($exercise['image'])): ?>
                                    <small class="text-muted">Current: <?= htmlspecialchars($exercise['image']) ?></small>
                                    <input type="hidden" name="exercises[<?= $index ?>][image]" value="<?= htmlspecialchars($exercise['image']) ?>">
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Video URL</label>
                                <input type="text" class="form-control" name="exercises[<?= $index ?>][video]" value="<?= htmlspecialchars($exercise['video']) ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Sets</label>
                                <input type="number" class="form-control" name="exercises[<?= $index ?>][sets]" value="<?= (int)$exercise['sets'] ?>" min="1" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Reps</label>
                                <input type="number" class="form-control" name="exercises[<?= $index ?>][reps]" value="<?= (int)$exercise['reps'] ?>" min="1" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">RPE</label>
                                <input type="number" class="form-control" name="exercises[<?= $index ?>][rpe]" value="<?= (int)$exercise['rpe'] ?>" min="1" max="10" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Rest (min)</label>
                                <input type="number" class="form-control" name="exercises[<?= $index ?>][rest]" value="<?= (float)$exercise['rest'] ?>" step="0.5" min="0" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Technique</label>
                            <input type="text" class="form-control" name="exercises[<?= $index ?>][technique]" value="<?= htmlspecialchars($exercise['technique']) ?>">
                        </div>
                        
                        <div class="alternatives-container">
                            <?php if (isset($alternatives[$exercise['id']])): ?>
                                <?php foreach ($alternatives[$exercise['id']] as $altIndex => $alt): ?>
                                    <div class="alternative-card">
                                        <input type="hidden" name="exercises[<?= $index ?>][alternatives][<?= $altIndex ?>][id]" value="<?= $alt['id'] ?>">
                                        <input type="hidden" name="exercises[<?= $index ?>][alternatives][<?= $altIndex ?>][is_custom]" value="<?= $alt['is_custom'] ? '1' : '0' ?>">
                                        
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6>Alternative #<?= $altIndex + 1 ?></h6>
                                            <button type="button" class="btn btn-sm btn-danger remove-alternative-btn">
                                                <i class="fas fa-trash"></i> Remove
                                            </button>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Day</label>
                                                <input type="text" class="form-control" name="exercises[<?= $index ?>][alternatives][<?= $altIndex ?>][day]" value="<?= htmlspecialchars($alt['day']) ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Exercise Name</label>
                                                <input type="text" class="form-control" name="exercises[<?= $index ?>][alternatives][<?= $altIndex ?>][name]" value="<?= htmlspecialchars($alt['exercise_name']) ?>" required>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Category</label>
                                                <select class="form-select" name="exercises[<?= $index ?>][alternatives][<?= $altIndex ?>][category]">
                                                    <option value="chest" <?= $alt['category_type'] === 'chest' ? 'selected' : '' ?>>Chest</option>
                                                    <option value="triceps" <?= $alt['category_type'] === 'triceps' ? 'selected' : '' ?>>Triceps</option>
                                                    <option value="back" <?= $alt['category_type'] === 'back' ? 'selected' : '' ?>>Back</option>
                                                    <option value="biceps" <?= $alt['category_type'] === 'biceps' ? 'selected' : '' ?>>Biceps</option>
                                                    <option value="shoulders" <?= $alt['category_type'] === 'shoulders' ? 'selected' : '' ?>>Shoulders</option>
                                                    <option value="legs" <?= $alt['category_type'] === 'legs' ? 'selected' : '' ?>>Legs</option>
                                                    <option value="abs" <?= $alt['category_type'] === 'abs' ? 'selected' : '' ?>>Abs</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Exercise Image</label>
                                                <input type="file" class="form-control" name="exercises[<?= $index ?>][alternatives][<?= $altIndex ?>][image_upload]" accept="image/*,.gif">
                                                <?php if (!empty($alt['image'])): ?>
                                                    <small class="text-muted">Current: <?= htmlspecialchars($alt['image']) ?></small>
                                                    <input type="hidden" name="exercises[<?= $index ?>][alternatives][<?= $altIndex ?>][image]" value="<?= htmlspecialchars($alt['image']) ?>">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Video URL</label>
                                                <input type="text" class="form-control" name="exercises[<?= $index ?>][alternatives][<?= $altIndex ?>][video]" value="<?= htmlspecialchars($alt['video']) ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Sets</label>
                                                <input type="number" class="form-control" name="exercises[<?= $index ?>][alternatives][<?= $altIndex ?>][sets]" value="<?= (int)$alt['sets'] ?>" min="1" required>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Reps</label>
                                                <input type="number" class="form-control" name="exercises[<?= $index ?>][alternatives][<?= $altIndex ?>][reps]" value="<?= (int)$alt['reps'] ?>" min="1" required>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">RPE</label>
                                                <input type="number" class="form-control" name="exercises[<?= $index ?>][alternatives][<?= $altIndex ?>][rpe]" value="<?= (int)$alt['rpe'] ?>" min="1" max="10" required>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Rest (min)</label>
                                                <input type="number" class="form-control" name="exercises[<?= $index ?>][alternatives][<?= $altIndex ?>][rest]" value="<?= (float)$alt['rest'] ?>" step="0.5" min="0" required>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Technique</label>
                                            <input type="text" class="form-control" name="exercises[<?= $index ?>][alternatives][<?= $altIndex ?>][technique]" value="<?= htmlspecialchars($alt['technique']) ?>">
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Remove exercise or alternative
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-exercise-btn')) {
                if (confirm('Are you sure you want to remove this exercise and all its alternatives?')) {
                    e.target.closest('.exercise-card').remove();
                    // Reindex exercises
                    document.querySelectorAll('.exercise-card').forEach((card, index) => {
                        card.querySelector('h5').textContent = `Exercise #${index + 1}`;
                    });
                }
            }
            
            if (e.target.classList.contains('remove-alternative-btn')) {
                if (confirm('Are you sure you want to remove this alternative?')) {
                    e.target.closest('.alternative-card').remove();
                    // Reindex alternatives
                    document.querySelectorAll('.exercise-card').forEach(exerciseCard => {
                        const alternatives = exerciseCard.querySelectorAll('.alternative-card');
                        alternatives.forEach((alt, index) => {
                            alt.querySelector('h6').textContent = `Alternative #${index + 1}`;
                        });
                    });
                }
            }
        });
    </script>
</body>
</html>