<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// DB connection
$conn = new mysqli("127.0.0.1:3306", "u397573888_nutrition", "Eldiary@01154365122", "u397573888_nutrition");

if ($conn->connect_error) {
    die("<div class='container py-4'><div class='alert alert-danger text-center'><i class='fas fa-database'></i> DB Connection Failed: " . $conn->connect_error . "</div></div>");
}

// Get logged-in user ID from session
if (!isset($_SESSION['user_id'])) {
    die("<div class='container py-4'><div class='alert alert-danger text-center'><i class='fas fa-exclamation-circle'></i> You must be logged in to view this page.</div></div>");
}

$userId = (int)$_SESSION['user_id'];

// Fetch user details
$user = [];
$userSql = "SELECT id, username, email, image, state FROM users WHERE id = ?";
$userStmt = $conn->prepare($userSql);
$userStmt->bind_param("i", $userId);
$userStmt->execute();
$userResult = $userStmt->get_result();

if ($userResult->num_rows === 0) {
    die("<div class='container py-4'><div class='alert alert-danger text-center'><i class='fas fa-user-slash'></i> User not found.</div></div>");
}

$user = $userResult->fetch_assoc();

// Fetch user's assigned plan
$planName = '';
$planStatus = 'pending';
$planSql = "SELECT plan_name, status FROM user_plans WHERE user_id = ? ORDER BY created_at DESC LIMIT 1";
$planStmt = $conn->prepare($planSql);
$planStmt->bind_param("i", $userId);
$planStmt->execute();
$planResult = $planStmt->get_result();

if ($planResult->num_rows === 0) {
    die("<div class='container py-4'><div class='alert alert-info text-center'><i class='fas fa-info-circle'></i> No training plan has been assigned to you yet.</div></div>");
}

$planData = $planResult->fetch_assoc();
$planName = $planData['plan_name'];
$planStatus = $planData['status'];

// Fetch plan exercises
$planExercises = [];
$alternatives = [];

$sql = "SELECT * FROM new_training WHERE plan_name = ? ORDER BY day, is_alternative, parent_exercise_id, id";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $planName);
$stmt->execute();
$result = $stmt->get_result();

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
    <title>My Training Plan: <?= htmlspecialchars($planName) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .exercise-card {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .alternative-box {
            margin-left: 20px;
            padding: 12px;
            background-color: #f4f8ff;
            border-left: 4px solid #007bff;
            border-radius: 5px;
            margin-top: 10px;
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
        .user-header {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .plan-status {
            font-size: 1.2rem;
            font-weight: bold;
        }
        .status-pending {
            color: #ffc107;
        }
        .status-accepted {
            color: #28a745;
        }
        .status-rejected {
            color: #dc3545;
        }
        .day-header {
            background-color: #e9ecef;
            padding: 10px 15px;
            border-radius: 5px;
            margin: 20px 0 10px;
            font-weight: bold;
        }
        .video-btn {
            margin-top: 5px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="user-header">
            <div class="row align-items-center">
                <div class="col-md-2 text-center">
                    <?php if (!empty($user['image'])): ?>
                        <img src="<?= htmlspecialchars($user['image']) ?>" class="user-avatar">
                    <?php else: ?>
                        <div class="user-avatar bg-secondary text-white d-flex align-items-center justify-content-center mx-auto">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <h3><?= htmlspecialchars($user['username']) ?></h3>
                    <p class="text-muted mb-0"><?= htmlspecialchars($user['email']) ?></p>
                    <p class="mb-0">
                        <span class="badge <?= $user['state'] === 'active' ? 'bg-success' : 'bg-secondary' ?>">
                            <?= htmlspecialchars($user['state']) ?>
                        </span>
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <h4>Plan: <?= htmlspecialchars($planName) ?></h4>
                    <p class="plan-status <?= 'status-' . $planStatus ?>">
                        Status: <?= ucfirst($planStatus) ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-dumbbell"></i> My Training Plan</h4>
            </div>
            <div class="card-body">
                <?php
                $currentDay = '';
                foreach ($planExercises as $exercise):
                    if ($exercise['day'] !== $currentDay) {
                        $currentDay = $exercise['day'];
                        echo "<div class='day-header'>📅 Day: " . htmlspecialchars($currentDay ?: 'Not specified') . "</div>";
                    }
                ?>
                    <div class="exercise-card <?= (int)$exercise['is_custom'] === 1 ? 'custom-exercise' : '' ?>">
                        <?php if ((int)$exercise['is_custom'] === 1): ?>
                            <span class="badge bg-success mb-2">Custom</span>
                        <?php endif; ?>
                        <div class="d-flex align-items-center mb-2">
                            <?php if (!empty($exercise['image'])): ?>
                                <img src="<?= htmlspecialchars($exercise['image']) ?>" class="exercise-img me-3" alt="Exercise Image">
                            <?php endif; ?>
                            <div>
                                <h5><?= htmlspecialchars($exercise['exercise_name']) ?></h5>
                                <p class="mb-1">
                                    <strong>Sets:</strong> <?= (int)$exercise['sets'] ?> |
                                    <strong>Reps:</strong> <?= (int)$exercise['reps'] ?> |
                                    <strong>RPE:</strong> <?= htmlspecialchars($exercise['rpe']) ?> |
                                    <strong>Rest:</strong> <?= htmlspecialchars($exercise['rest']) ?>
                                </p>
                                <?php if (!empty($exercise['technique'])): ?>
                                    <p><strong>Technique:</strong> <?= htmlspecialchars($exercise['technique']) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($exercise['video'])): ?>
                                    <a href="<?= htmlspecialchars($exercise['video']) ?>" class="btn btn-sm btn-primary video-btn" target="_blank">
                                        <i class="fas fa-play-circle"></i> Watch Video
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($exercise['category_type'])): ?>
                                    <p><strong>Category:</strong> <?= htmlspecialchars($exercise['category_type']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php
                            $parentId = $exercise['id'];
                            $exerciseAlternatives = $alternatives[$parentId] ?? [];
                            if (!empty($exerciseAlternatives)):
                        ?>
                            <div class="mt-3">
                                <strong class="text-muted">🔁 Alternatives:</strong>
                                <?php foreach ($exerciseAlternatives as $alt): ?>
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
                                                    <a href="<?= htmlspecialchars($alt['video']) ?>" class="btn btn-sm btn-primary video-btn" target="_blank">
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
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>