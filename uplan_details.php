<?php
session_start();
require_once 'db.php';

require_once __DIR__ . '/navbar.php';

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_plan'])) {
    $plan_id = intval($_POST['plan_id']);
    $client_id = intval($_POST['client_id']);
    
    // Delete the plan and its response
    $delete_stmt = $conn->prepare("DELETE FROM uplan WHERE id = ?");
    $delete_stmt->bind_param("i", $plan_id);
    $delete_success = $delete_stmt->execute();
    
    if ($delete_success) {
        // Also delete any response associated with this plan
        $conn->query("DELETE FROM user_plan_responses WHERE uplan_id = $plan_id");
        
        // Set success message and reload the page without blank screen
        $_SESSION['delete_success'] = true;
        echo "<script>window.location.href = 'uplan_details.php?user_id=$client_id';</script>";
        exit();
    }
}

// Get user ID from URL
$client_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

// Get user details
$user_stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$user_stmt->bind_param("i", $client_id);
$user_stmt->execute();
$client = $user_stmt->get_result()->fetch_assoc();

if (!$client) {
    header("Location: user_progress.php");
    exit();
}

// Get all plans sent to this user
$stmt = $conn->prepare("
    SELECT uplan.*, ftraining.plan_name, ftraining.sections_json, users.username as sender_name 
    FROM uplan 
    JOIN ftraining ON uplan.plan_id = ftraining.id 
    JOIN users ON uplan.sender_id = users.id 
    WHERE uplan.user_id = ? 
    ORDER BY uplan.sent_at DESC
");
$stmt->bind_param("i", $client_id);
$stmt->execute();
$user_plans = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get all responses for these plans
$responses = [];
if (!empty($user_plans)) {
    $uplan_ids = array_column($user_plans, 'id');
    $placeholders = implode(',', array_fill(0, count($uplan_ids), '?'));
    $types = str_repeat('i', count($uplan_ids));
    
    $response_stmt = $conn->prepare("
        SELECT * FROM user_plan_responses 
        WHERE uplan_id IN ($placeholders)
    ");
    $response_stmt->bind_param($types, ...$uplan_ids);
    $response_stmt->execute();
    $response_result = $response_stmt->get_result();
    
    while ($row = $response_result->fetch_assoc()) {
        $responses[$row['uplan_id']] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Plan Progress - <?= htmlspecialchars($client['username']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --success-color: #28a745;
            --info-color: #17a2b8;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
        }
        
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .plan-card {
            border: none;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            background: white;
        }
        
        .plan-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 20px;
            position: relative;
        }
        
        .plan-header h4 {
            margin-bottom: 5px;
        }
        
        .plan-header small {
            opacity: 0.9;
        }
        
        .plan-status {
            position: absolute;
            top: 20px;
            right: 20px;
            font-weight: 600;
        }
        
        .user-info-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }
        
        .day-section {
            margin: 25px 0;
        }
        
        .day-title {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 20px;
            font-size: 0.95rem;
            font-weight: 600;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            position: relative;
            padding-right: 40px;
        }
        
        .day-title:hover {
            opacity: 0.9;
        }
        
        .collapse-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            transition: transform 0.3s ease;
        }
        
        .day-title[aria-expanded="true"] .collapse-icon {
            transform: translateY(-50%) rotate(180deg);
        }
        
        .exercise-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
            position: relative;
        }
        
        .exercise-card {
            flex: 1 1 100%;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }
        
        .exercise-card.original {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
        }
        
        .exercise-card.response {
            background-color: #e7f5ff;
            border: 1px solid #cfe2ff;
        }
        
        .exercise-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .exercise-title {
            font-weight: 600;
            margin: 0;
            font-size: 1.1rem;
            color: #2c3e50;
        }
        
        .exercise-image {
            max-width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #dee2e6;
        }
        
        .set-info {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .set-box {
            background-color: white;
            padding: 10px;
            border-radius: 6px;
            flex: 1;
            min-width: 80px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border: 1px solid #e9ecef;
        }
        
        .set-box strong {
            display: block;
            font-size: 0.8rem;
            color: #6c757d;
            margin-bottom: 5px;
        }
        
        .set-box span {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .arabic-label {
            font-size: 0.7rem;
            color: #6c757d;
            display: block;
        }
        
        .progress-table {
            width: 100%;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        
        .progress-table th {
            background-color: #e9ecef;
            text-align: center;
            padding: 12px;
            font-weight: 600;
        }
        
        .progress-table td {
            padding: 12px;
            text-align: center;
            vertical-align: middle;
        }
        
        .progress-value {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .notes-container {
            background-color: white;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            margin-top: 15px;
        }
        
        .badge-status {
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 50px;
            font-weight: 600;
        }
        
        .badge-completed {
            background-color: var(--success-color);
            color: white;
        }
        
        .badge-not-completed {
            background-color: var(--danger-color);
            color: white;
        }
        
        /* Delete button styles */
        .delete-plan-btn {
            margin-top: 20px;
            display: inline-block;
        }
        
        .delete-exercise-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 10;
        }
        
        /* Success message styles */
        .alert-auto-close {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            animation: fadeOut 3s forwards 3s;
        }
        
        @keyframes fadeOut {
            to {
                opacity: 0;
                visibility: hidden;
            }
        }
        
        /* Responsive adjustments */
        @media (max-width: 767.98px) {
            .user-avatar {
                width: 60px;
                height: 60px;
            }
            
            .plan-header {
                padding: 15px;
            }
            
            .exercise-card {
                padding: 15px;
            }
            
            .progress-table th, 
            .progress-table td {
                padding: 8px;
                font-size: 0.85rem;
            }
        }
        
        @media (min-width: 768px) {
            .exercise-card {
                flex: 1 1 calc(50% - 20px);
            }
        }
        
        /* Week label style */
        .week-label {
            position: absolute;
            top: -10px;
            left: 20px;
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            color: white;
            padding: 3px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            z-index: 1;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <?php if (isset($_SESSION['delete_success'])): ?>
            <div class="alert alert-success alert-auto-close alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?= $_SESSION['delete_success_message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['delete_success']); ?>
            <?php unset($_SESSION['delete_success_message']); ?>
        <?php endif; ?>
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
            <div class="mb-3 mb-md-0">
                <h1 class="h3 mb-1 text-primary">User Plan Progress</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="user_progress.php">User Progress</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($client['username']) ?></li>
                    </ol>
                </nav>
            </div>
            <a href="user_progress.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-1"></i> Back to Users
            </a>
        </div>
        
        <div class="user-info-card mb-4">
            <div class="d-flex align-items-center">
                <img src="<?= htmlspecialchars($client['image'] ?? 'https://ui-avatars.com/api/?name='.urlencode($client['username']).'&background=random') ?>" 
                     alt="User Avatar" class="user-avatar me-4"
                     onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($client['username']) ?>&background=random'">
                <div>
                    <h3 class="h5 mb-2"><?= htmlspecialchars($client['username']) ?></h3>
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-primary me-2"><?= ucfirst($client['role']) ?></span>
                        <span class="badge bg-<?= $client['status'] === 'active' ? 'success' : ($client['status'] === 'pending' ? 'warning' : 'secondary') ?>">
                            <?= ucfirst($client['status']) ?>
                        </span>
                    </div>
                    <div class="text-muted small">
                        <i class="fas fa-envelope me-1"></i> <?= htmlspecialchars($client['email']) ?>
                        <span class="mx-2">•</span>
                        <i class="fas fa-calendar-alt me-1"></i> Joined <?= date('M d, Y', strtotime($client['created_at'])) ?>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if (empty($user_plans)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> This user doesn't have any training plans yet.
            </div>
        <?php else: ?>
            <?php foreach ($user_plans as $plan): 
                $plan_response = $responses[$plan['id']] ?? null;
                $response_data = $plan_response ? json_decode($plan_response['response_data'], true) : [];
                $sections = json_decode($plan['sections_json'], true);
                $week_number = isset($plan['week_number']) ? $plan['week_number'] : 1;
            ?>
                <div class="plan-card" style="position: relative;">
                    <?php if ($week_number > 1): ?>
                        <span class="week-label">Week <?= $week_number ?></span>
                    <?php endif; ?>
                    
                    <div class="plan-header">
                        <div>
                            <h4 class="mb-1"><?= htmlspecialchars($plan['plan_name']) ?></h4>
                            <small>Sent by <?= htmlspecialchars($plan['sender_name']) ?> on <?= date('M d, Y H:i', strtotime($plan['sent_at'])) ?></small>
                        </div>
                        <span class="badge-status <?= $plan_response ? 'badge-completed' : 'badge-not-completed' ?>">
                            <?= $plan_response ? 'Completed' : 'Not Completed' ?>
                            <?php if ($plan_response): ?>
                                on <?= date('M d, Y', strtotime($plan_response['completed_at'])) ?>
                            <?php endif; ?>
                        </span>
                    </div>
                    
                    <div class="p-4">
                        <?php foreach ($sections as $section_index => $section): ?>
                            <div class="day-section">
                                <div class="day-title" data-bs-toggle="collapse" data-bs-target="#section-<?= $section_index ?>-<?= $plan['id'] ?>" aria-expanded="false">
                                    <?= htmlspecialchars(ucfirst($section['day_type'])) ?>
                                    <?php if (!empty($section['custom_day'])): ?>
                                        (<?= htmlspecialchars($section['custom_day']) ?>)
                                    <?php endif; ?>
                                    <i class="fas fa-chevron-down collapse-icon"></i>
                                </div>
                                
                                <div class="collapse" id="section-<?= $section_index ?>-<?= $plan['id'] ?>">
                                    <?php foreach ($section['exercises'] as $exercise_index => $exercise): 
                                        $exercise_id = "{$section_index}_{$exercise_index}";
                                        $current_response = $response_data[$exercise_id] ?? [];
                                        $is_completed = !empty($current_response['completed']);
                                    ?>
                                        <div class="exercise-container">
                                            <!-- Delete Exercise Button -->
                                            <form method="POST" action="delete_exercise.php" class="delete-exercise-btn" onsubmit="return confirm('Are you sure you want to delete this exercise?')">
                                                <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                                                <input type="hidden" name="client_id" value="<?= $client_id ?>">
                                                <input type="hidden" name="section_index" value="<?= $section_index ?>">
                                                <input type="hidden" name="exercise_index" value="<?= $exercise_index ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" style="margin-top:42px">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                            
                                            <!-- Original Exercise Card -->
                                            <div class="exercise-card original">
                                                <div class="exercise-header">
                                                    <h5 class="exercise-title"><?= htmlspecialchars($exercise['name']) ?></h5>
                                                    <span class="badge bg-secondary">Original Plan</span>
                                                </div>
                                                
                                                <?php if (!empty($exercise['image'])): ?>
                                                    <img src="<?= htmlspecialchars($exercise['image']) ?>" class="exercise-image" alt="<?= htmlspecialchars($exercise['name']) ?>" onerror="this.style.display='none'">
                                                <?php endif; ?>
                                                
                                                <div class="set-info">
                                                    <div class="set-box">
                                                        <strong>Set 1 <span class="arabic-label">(المجموعة الاولي)</span></strong>
                                                        <span>
                                                            <?= !empty($exercise['set1']['value']) ? htmlspecialchars($exercise['set1']['value']) : 
                                                                htmlspecialchars($exercise['set1']['from'] . '-' . $exercise['set1']['to']) ?>
                                                        </span>
                                                    </div>
                                                    <div class="set-box">
                                                        <strong>Set 2 <span class="arabic-label">(المجموعة الثانية)</span></strong>
                                                        <span>
                                                            <?= !empty($exercise['set2']['value']) ? htmlspecialchars($exercise['set2']['value']) : 
                                                                htmlspecialchars($exercise['set2']['from'] . '-' . $exercise['set2']['to']) ?>
                                                        </span>
                                                    </div>
                                                    <div class="set-box">
                                                        <strong>Set 3 <span class="arabic-label">(المجموعة الثالثة)</span></strong>
                                                        <span>
                                                            <?= !empty($exercise['set3']['value']) ? htmlspecialchars($exercise['set3']['value']) : 
                                                                htmlspecialchars($exercise['set3']['from'] . '-' . $exercise['set3']['to']) ?>
                                                        </span>
                                                    </div>
                                                    <div class="set-box">
                                                        <strong>Set 4 <span class="arabic-label">(المجموعة الرابعة)</span></strong>
                                                        <span>
                                                            <?= !empty($exercise['set4']['value']) ? htmlspecialchars($exercise['set4']['value']) : 
                                                                htmlspecialchars($exercise['set4']['from'] . '-' . $exercise['set4']['to']) ?>
                                                        </span>
                                                    </div>
                                                </div>
                                                
                                                <div class="exercise-details">
                                                    <div class="detail-item">
                                                        <span class="detail-label">Rest <span class="arabic-label">(الراحة بين كل مجموعة)</span></span>
                                                        <span><?= isset($exercise['rest']) ? htmlspecialchars($exercise['rest']) . ' sec' : 'N/A' ?></span>
                                                    </div>
                                                    
                                                    <?php if (!empty($exercise['technique'])): ?>
                                                        <div class="detail-item">
                                                            <span class="detail-label">Technique <span class="arabic-label">(التكنيك)</span></span>
                                                            <span><?= htmlspecialchars($exercise['technique']) ?></span>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            
                                            <!-- User Response Card -->
                                            <div class="exercise-card response">
                                                <div class="exercise-header">
                                                    <h5 class="exercise-title">User Progress</h5>
                                                    <span class="badge <?= $is_completed ? 'bg-success' : 'bg-danger' ?>">
                                                        <?= $is_completed ? 'Completed' : 'Not Completed' ?>
                                                    </span>
                                                </div>
                                                
                                                <?php if ($is_completed): ?>
                                                    <table class="progress-table table table-bordered">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Set</th>
                                                                <th>Reps <span class="arabic-label">(عدات)</span></th>
                                                                <th>Weight (kg) <span class="arabic-label">(وزن)</span></th>
                                                                <th>Rest (sec) <span class="arabic-label">(راحة)</span></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Set 1 <span class="arabic-label">(المجموعة الاولي)</span></td>
                                                                <td class="progress-value"><?= htmlspecialchars($current_response['set1_reps'] ?? 'N/A') ?></td>
                                                                <td class="progress-value"><?= htmlspecialchars($current_response['set1_weight'] ?? 'N/A') ?></td>
                                                                <td class="progress-value"><?= htmlspecialchars($current_response['rest1'] ?? 'N/A') ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Set 2 <span class="arabic-label">(المجموعة الثانية)</span></td>
                                                                <td class="progress-value"><?= htmlspecialchars($current_response['set2_reps'] ?? 'N/A') ?></td>
                                                                <td class="progress-value"><?= htmlspecialchars($current_response['set2_weight'] ?? 'N/A') ?></td>
                                                                <td class="progress-value"><?= htmlspecialchars($current_response['rest2'] ?? 'N/A') ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Set 3 <span class="arabic-label">(المجموعة الثالثة)</span></td>
                                                                <td class="progress-value"><?= htmlspecialchars($current_response['set3_reps'] ?? 'N/A') ?></td>
                                                                <td class="progress-value"><?= htmlspecialchars($current_response['set3_weight'] ?? 'N/A') ?></td>
                                                                <td class="progress-value"><?= htmlspecialchars($current_response['rest3'] ?? 'N/A') ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Set 4 <span class="arabic-label">(المجموعة الرابعة)</span></td>
                                                                <td class="progress-value"><?= htmlspecialchars($current_response['set4_reps'] ?? 'N/A') ?></td>
                                                                <td class="progress-value"><?= htmlspecialchars($current_response['set4_weight'] ?? 'N/A') ?></td>
                                                                <td>-</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    
                                                    <div class="notes-container">
                                                        <label class="form-label">Notes:</label>
                                                        <div class="p-2 bg-light rounded">
                                                            <?= !empty($current_response['notes']) ? htmlspecialchars($current_response['notes']) : 'No notes provided' ?>
                                                        </div>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="text-center py-4 text-muted">
                                                        <i class="fas fa-info-circle fa-2x mb-3"></i>
                                                        <p class="mb-0">No progress recorded for this exercise</p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <!-- Edit and Delete buttons for the plan -->
                        <div class="d-flex gap-2">
                            <a href="planedit.php?id=<?= $plan['plan_id'] ?>&return_to=uplan_details.php?user_id=<?= $client_id ?>" class="btn btn-primary mt-3">
                                <i class="fas fa-edit me-1"></i> Edit Plan
                            </a>
                            <form method="POST" class="delete-plan-btn mt-3" onsubmit="return confirm('Are you sure you want to delete this training plan?')">
                                <input type="hidden" name="delete_plan" value="1">
                                <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                                <input type="hidden" name="client_id" value="<?= $client_id ?>">
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash-alt me-1"></i> Delete Plan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto close success message after 3 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alert = document.querySelector('.alert-auto-close');
            if (alert) {
                setTimeout(() => {
                    alert.remove();
                }, 3000);
            }
        });
    </script>
</body>
</html>