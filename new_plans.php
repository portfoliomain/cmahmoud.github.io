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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['send_plan'])) {
        $userId = $_POST['user_id'];
        $planName = $_POST['plan_name'];
        
        // First, check if the plan already exists for this user
        $checkSql = "SELECT id FROM user_plans WHERE user_id = ? AND plan_name = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("is", $userId, $planName);
        $checkStmt->execute();
        $checkStmt->store_result();
        
        if ($checkStmt->num_rows > 0) {
            $errorMessage = "This plan already exists for the selected user!";
        } else {
            // Insert into user_plans table only
            $insertSql = "INSERT INTO user_plans (user_id, plan_name, status) VALUES (?, ?, 'pending')";
            $stmt = $conn->prepare($insertSql);
            $stmt->bind_param("is", $userId, $planName);
            
            if ($stmt->execute()) {
                $successMessage = "Plan sent successfully to user!";
            } else {
                $errorMessage = "Error sending plan: " . $stmt->error;
            }
            $stmt->close();
        }
        $checkStmt->close();
    } elseif (isset($_POST['delete_plan'])) {
        $planName = $_POST['plan_name'];
        
        // Delete from user_plans table only
        $deleteSql = "DELETE FROM user_plans WHERE plan_name = ?";
        $stmt = $conn->prepare($deleteSql);
        $stmt->bind_param("s", $planName);
        
        if ($stmt->execute()) {
            $successMessage = "Plan deleted successfully!";
            // Refresh the page to show updated list
            header("Location: new_plans.php");
            exit();
        } else {
            $errorMessage = "Error deleting plan: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Fetch all items from new_training ordered by created_at (newest first)
$sql = "SELECT * FROM new_training ORDER BY created_at DESC, plan_name, day, is_alternative, parent_exercise_id, id";
$result = $conn->query($sql);

if (!$result) {
    die("<div style='color:red;'>❌ Query Error: " . $conn->error . "</div>");
}

$plans = [];
$processedExercises = []; // Track processed exercises to avoid duplicates

// Group data by plan_name and day
while ($row = $result->fetch_assoc()) {
    $plan = $row['plan_name'] ?: 'Unnamed Plan';
    $day = $row['day'] ?: 'Unknown Day';
    $exerciseKey = $plan . '_' . $day . '_' . $row['exercise_name'] . '_' . $row['id'];

    // Skip if we've already processed this exercise
    if (isset($processedExercises[$exerciseKey])) {
        continue;
    }
    $processedExercises[$exerciseKey] = true;

    // Organize into nested structure
    if (!isset($plans[$plan])) {
        $plans[$plan] = [
            'created_at' => $row['created_at'],
            'days' => []
        ];
    }

    if (!isset($plans[$plan]['days'][$day])) {
        $plans[$plan]['days'][$day] = ['main' => [], 'alternatives' => []];
    }

    if ((int)$row['is_alternative'] === 1 && $row['parent_exercise_id']) {
        $plans[$plan]['days'][$day]['alternatives'][$row['parent_exercise_id']][] = $row;
    } else {
        $plans[$plan]['days'][$day]['main'][] = $row;
    }
}

// Fetch all users
$usersSql = "SELECT id, username, email FROM users WHERE role = 'client' ORDER BY username";
$usersResult = $conn->query($usersSql);

$users = [];
if ($usersResult) {
    while ($user = $usersResult->fetch_assoc()) {
        $users[] = $user;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>📋 All Gym Plans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .exercise-card {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            background-color: #fff;
        }
        .alternative-box {
            margin-left: 20px;
            padding: 12px;
            background-color: #f4f8ff;
            border-left: 4px solid #0d6efd;
            border-radius: 5px;
        }
        .exercise-img {
            max-width: 100px;
            height: auto;
            border-radius: 5px;
            object-fit: cover;
        }
        .custom-exercise {
            border-left: 4px solid #28a745;
        }
        .plan-date {
            font-size: 0.8rem;
            color: #6c757d;
        }
        .video-btn {
            margin-top: 5px;
        }
        .video-button {
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 5px 10px;
            font-size: 14px;
            margin-top: 8px;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        .video-button:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .video-button i {
            margin-right: 5px;
        }
        .send-plan-section {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        .users-selector {
            max-height: 200px;
            overflow-y: auto;
            margin-top: 10px;
            display: none;
        }
        .users-selector.show {
            display: block;
        }
        .user-option {
            padding: 8px 10px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
        }
        .user-option:hover {
            background-color: #f1f1f1;
        }
        .toggle-users-btn {
            cursor: pointer;
            color: #0d6efd;
            display: inline-flex;
            align-items: center;
        }
        .toggle-users-btn i {
            margin-left: 5px;
            transition: transform 0.3s;
        }
        .toggle-users-btn.collapsed i {
            transform: rotate(-90deg);
        }
        .plan-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        .delete-form {
            display: inline;
        }
        #confirmDeleteModal .modal-body {
            padding: 20px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-4">
        <h1 class="mb-4 text-center">📂 All Training Plans</h1>

        <?php if (isset($successMessage)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($successMessage) ?></div>
        <?php endif; ?>
        <?php if (isset($errorMessage)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
        <?php endif; ?>

        <?php if (!empty($plans)): ?>
            <?php foreach ($plans as $planName => $planData): ?>
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Plan: <?= htmlspecialchars($planName) ?></h4>
                        <span class="plan-date">Created: <?= htmlspecialchars($planData['created_at']) ?></span>
                    </div>
                    <div class="card-body">
                        <?php foreach ($planData['days'] as $dayName => $data): ?>
                            <h5 class="text-secondary mt-3">📅 Day: <?= htmlspecialchars($dayName) ?></h5>

                            <?php if (!empty($data['main'])): ?>
                                <?php foreach ($data['main'] as $main): ?>
                                    <div class="exercise-card <?= (int)$main['is_custom'] === 1 ? 'custom-exercise' : '' ?>">
                                        <?php if ((int)$main['is_custom'] === 1): ?>
                                            <span class="badge bg-success mb-2">Custom</span>
                                        <?php endif; ?>
                                        <div class="d-flex align-items-center mb-2">
                                            <?php if (!empty($main['image'])): ?>
                                                <img src="<?= htmlspecialchars($main['image']) ?>" class="exercise-img me-3" alt="Exercise Image" style="width:100px;height:100px;">
                                            <?php endif; ?>
                                            <div>
                                                <h5><?= htmlspecialchars($main['exercise_name']) ?></h5>
                                                <p class="mb-1">
                                                    <strong>Sets:</strong> <?= (int)$main['sets'] ?> |
                                                    <strong>Reps:</strong> <?= (int)$main['reps'] ?> |
                                                    <strong>RPE:</strong> <?= htmlspecialchars($main['rpe']) ?> |
                                                    <strong>Rest:</strong> <?= htmlspecialchars($main['rest']) ?>
                                                </p>
                                                <?php if (!empty($main['technique'])): ?>
                                                    <p><strong>Technique:</strong> <?= htmlspecialchars($main['technique']) ?></p>
                                                <?php endif; ?>
                                                <?php if (!empty($main['video'])): ?>
                                                    <a href="<?= htmlspecialchars($main['video']) ?>" class="video-button" target="_blank">
                                                        <i class="fas fa-play-circle"></i> Watch Video
                                                    </a>
                                                <?php endif; ?>
                                                <?php if (!empty($main['category_type'])): ?>
                                                    <p><strong>Category:</strong> <?= htmlspecialchars($main['category_type']) ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <?php
                                            $parentId = $main['id'];
                                            $alternatives = $data['alternatives'][$parentId] ?? [];
                                            if (!empty($alternatives)):
                                        ?>
                                            <div class="mt-3">
                                                <strong class="text-muted">🔁 Alternatives:</strong>
                                                <?php foreach ($alternatives as $alt): ?>
                                                    <div class="alternative-box mt-2">
                                                        <div class="d-flex align-items-center">
                                                            <?php if (!empty($alt['image'])): ?>
                                                                <img src="<?= htmlspecialchars($alt['image']) ?>" class="exercise-img me-3" alt="Alt Image" style="width:80px;height:80px;">
                                                            <?php endif; ?>
                                                            <div>
                                                                <strong><?= htmlspecialchars($alt['exercise_name']) ?></strong><br>
                                                                <small>
                                                                    Sets: <?= (int)$alt['sets'] ?> |
                                                                    Reps: <?= (int)$alt['reps'] ?> |
                                                                    RPE: <?= htmlspecialchars($alt['rpe']) ?> |
                                                                    Rest: <?= htmlspecialchars($alt['rest']) ?>
                                                                </small><br>
                                                                <?php if (!empty($alt['technique'])): ?>
                                                                    <small>Technique: <?= htmlspecialchars($alt['technique']) ?></small>
                                                                <?php endif; ?>
                                                                <?php if (!empty($alt['video'])): ?>
                                                                    <br>
                                                                    <a href="<?= htmlspecialchars($alt['video']) ?>" class="video-button" target="_blank">
                                                                        <i class="fas fa-play-circle"></i> Watch Video
                                                                    </a>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-danger">❌ No main exercises found for this day.</p>
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <!-- Send Plan Section -->
                        <div class="send-plan-section">
                            <form method="POST" action="">
                                <input type="hidden" name="plan_name" value="<?= htmlspecialchars($planName) ?>">
                                
                                <h5>📤 Send Plan</h5>
                                <div class="mb-3">
                                    <div class="toggle-users-btn collapsed" data-bs-toggle="collapse" data-bs-target="#users-<?= md5($planName) ?>" aria-expanded="false">
                                        Select User <i class="fas fa-chevron-down"></i>
                                    </div>
                                    
                                    <div id="users-<?= md5($planName) ?>" class="users-selector collapse">
                                        <?php if (!empty($users)): ?>
                                            <?php foreach ($users as $user): ?>
                                                <div class="user-option form-check">
                                                    <input class="form-check-input" type="radio" name="user_id" id="user-<?= $user['id'] ?>-<?= md5($planName) ?>" value="<?= $user['id'] ?>">
                                                    <label class="form-check-label" for="user-<?= $user['id'] ?>-<?= md5($planName) ?>">
                                                        <?= htmlspecialchars($user['username']) ?> (<?= htmlspecialchars($user['email']) ?>)
                                                    </label>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <p class="text-muted">No users found in the database.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="plan-actions">
                                    <button type="submit" name="send_plan" class="btn btn-primary">
                                        <i class="fas fa-paper-plane me-2"></i>Send Plan
                                    </button>
                                    
                                    <a href="edit_gplan.php?plan=<?= urlencode($planName) ?>" class="btn btn-warning">
                                        <i class="fas fa-edit me-2"></i>Edit Plan
                                    </a>
                                    
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-plan="<?= htmlspecialchars($planName) ?>">
                                        <i class="fas fa-trash me-2"></i>Delete Plan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info">No plans found in the database.</div>
        <?php endif; ?>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this plan? This action cannot be undone.</p>
                    <form id="deletePlanForm" method="POST" action="">
                        <input type="hidden" name="plan_name" id="deletePlanName" value="">
                        <input type="hidden" name="delete_plan" value="1">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="deletePlanForm" class="btn btn-danger">Delete Plan</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle chevron icon when user selector is clicked
            document.querySelectorAll('.toggle-users-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    this.classList.toggle('collapsed');
                });
            });
            
            // Handle delete confirmation modal
            var deleteModal = document.getElementById('confirmDeleteModal');
            if (deleteModal) {
                deleteModal.addEventListener('show.bs.modal', function (event) {
                    var button = event.relatedTarget;
                    var planName = button.getAttribute('data-plan');
                    var modal = this;
                    modal.querySelector('#deletePlanName').value = planName;
                });
            }
        });
    </script>
</body>
</html>