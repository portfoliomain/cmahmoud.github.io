<?php
session_start();
require_once 'db.php';
require_once __DIR__ . '/navbar.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Get all saved training plans
$stmt = $conn->prepare("SELECT * FROM saved_training_plans ORDER BY saved_at DESC");
$stmt->execute();
$plans = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get all users except current user
$current_user_id = $_SESSION['user_id'];
$users_stmt = $conn->prepare("SELECT id, username, image FROM users WHERE id != ? AND role = 'client'");
$users_stmt->bind_param("i", $current_user_id);
$users_stmt->execute();
$users = $users_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved Training Plans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2ecc71;
            --light-bg: #f8f9fa;
            --dark-bg: #343a40;
            --border-color: #dee2e6;
            --shadow-color: rgba(0, 0, 0, 0.1);
            --exercise-card-bg: #ffffff;
            --alternative-card-bg: #f8f9fa;
        }

        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            max-width: 1200px;
        }

        /* Plan Cards */
        .plan-card {
            border: none;
            border-radius: 12px;
            margin-bottom: 40px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            background-color: white;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .plan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .plan-header {
            background: linear-gradient(135deg, var(--primary-color), #2980b9);
            padding: 18px 25px;
            color: white;
            border-bottom: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .plan-header h3 {
            font-weight: 600;
            margin: 0;
            font-size: 1.4rem;
        }

        /* Day Sections */
        .day-section {
            background-color: white;
            padding: 25px;
            margin: 20px;
            border-radius: 10px;
            border-left: 5px solid var(--primary-color);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .day-section:last-child {
            margin-bottom: 0;
        }

        .day-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--border-color);
        }

        .day-title {
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
        }

        .day-title i {
            margin-right: 10px;
            font-size: 1.1em;
        }

        /* Exercise Cards */
        .exercises-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .exercise-card {
            border: none;
            border-radius: 10px;
            padding: 20px;
            background-color: var(--exercise-card-bg);
            transition: transform 0.2s;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            flex: 0 1 calc(33.333% - 20px);
            min-width: 250px;
            position: relative;
        }

        .exercise-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .exercise-title {
            font-weight: 600;
            color: var(--dark-bg);
            margin-bottom: 15px;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
        }

        .exercise-title i.fa-running {
            color: var(--primary-color);
            margin-right: 10px;
        }

        .exercise-title .toggle-icon {
            margin-left: 10px;
            transition: transform 0.3s ease;
            color: var(--primary-color);
        }

        .exercise-title.active .toggle-icon {
            transform: rotate(180deg);
        }

        .exercise-image {
            max-height: 200px;
            width: 100%;
            border-radius: 8px;
            margin-bottom: 15px;
            object-fit: cover;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .exercise-content {
            display: none;
        }

        .exercise-content.show {
            display: block;
        }

        /* Alternative Exercises */
        .alternative-exercise {
            background-color: var(--alternative-card-bg);
            border-left: 4px solid var(--secondary-color);
            padding: 15px;
            margin-top: 15px;
            border-radius: 8px;
            position: relative;
        }

        .alternative-exercise::before {
            content: "Alternative";
            position: absolute;
            top: -10px;
            left: 15px;
            background-color: var(--secondary-color);
            color: white;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 0.7rem;
            font-weight: bold;
        }

        .alternative-title {
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
        }

        .alternative-title i.fa-exchange-alt {
            margin-right: 8px;
        }

        .alternative-title .toggle-icon {
            margin-left: 10px;
            transition: transform 0.3s ease;
            color: var(--secondary-color);
        }

        .alternative-title.active .toggle-icon {
            transform: rotate(180deg);
        }

        .alternative-content {
            display: none;
        }

        .alternative-content.show {
            display: block;
        }

        /* Set Info */
        .set-info {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .set-box {
            background-color: var(--light-bg);
            padding: 12px 15px;
            border-radius: 8px;
            min-width: 90px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            flex: 1;
        }

        .set-box strong {
            display: block;
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 5px;
        }

        .set-box span {
            font-weight: 600;
            color: var(--dark-bg);
            font-size: 1.05rem;
        }

        .arabic-label {
            font-size: 0.75rem;
            color: #6c757d;
            display: block;
            margin-top: 3px;
        }

        /* Exercise Details */
        .exercise-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .exercise-detail {
            background-color: var(--light-bg);
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 0.9rem;
            flex: 1;
            min-width: 120px;
        }

        .exercise-detail strong {
            color: #495057;
        }

        /* Video Container */
        .video-container {
            margin-top: 20px;
        }

        .video-btn {
            margin-right: 10px;
            border-radius: 20px;
            padding: 5px 15px;
        }

        /* User Selector */
        .user-selector {
            max-height: 400px;
            overflow-y: auto;
            display: none;
            margin-top: 15px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 15px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .user-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .user-item {
            display: flex;
            align-items: center;
            padding: 10px;
            border: 1px solid var(--border-color);
            cursor: pointer;
            transition: all 0.2s;
            border-radius: 6px;
            flex: 0 0 calc(33.333% - 10px);
            min-width: 200px;
        }

        .user-item:hover {
            background-color: #f0f7ff;
        }

        .user-item.active {
            background-color: #e7f5ff;
            border-left: 4px solid var(--primary-color);
        }

        .user-item img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 12px;
            border: 2px solid var(--border-color);
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            margin-right: 12px;
            background-color: #3498db;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
        }

        /* Plan Actions */
        .plan-actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            padding: 18px;
            background-color: var(--light-bg);
            border-top: 1px solid var(--border-color);
            flex-wrap: wrap;
        }

        .plan-actions .btn {
            border-radius: 6px;
            font-weight: 500;
            padding: 8px 16px;
        }

        /* Confirmation Options */
        .confirmation-options {
            display: flex;
            gap: 12px;
            margin-top: 15px;
        }

        .confirmation-options .btn {
            flex: 1;
        }

        /* Alerts */
        .alert {
            border-radius: 8px;
            padding: 12px 20px;
            margin-bottom: 20px;
        }

        /* Responsive Design */
        @media (max-width: 1199px) {
            .exercise-card {
                flex: 0 1 calc(50% - 20px);
            }
        }

        @media (max-width: 768px) {
            .exercise-card {
                flex: 0 1 calc(50% - 10px);
                min-width: auto;
            }
            
            .day-section {
                padding: 20px 15px;
                margin: 15px 10px;
            }

            .user-item {
                flex: 0 0 calc(50% - 10px);
            }

            .plan-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .plan-header h3 {
                font-size: 1.2rem;
            }
            
            .set-info {
                gap: 10px;
            }
            
            .set-box {
                min-width: 80px;
                padding: 10px;
            }
            
            .exercise-details {
                flex-direction: column;
                gap: 8px;
            }
            
            .exercise-detail {
                min-width: 100%;
            }
            
            .plan-actions {
                flex-direction: column;
                gap: 10px;
            }
            
            .confirmation-options {
                flex-direction: column;
            }
            
            .user-item img, .user-avatar {
                width: 36px;
                height: 36px;
            }
        }

        @media (max-width: 576px) {
            .exercise-card {
                flex: 0 1 calc(50% - 10px);
                min-width: auto;
                padding: 15px;
            }
            
            .day-title {
                font-size: 1.1rem;
            }
            
            .exercise-title {
                font-size: 1rem;
            }
            
            .set-box {
                min-width: 70px;
                padding: 8px;
            }
            
            .set-box span {
                font-size: 0.95rem;
            }

            .user-item {
                flex: 0 0 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container py-4 py-md-5">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $_SESSION['success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= $_SESSION['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <div class="d-flex justify-content-between align-items-center mb-4 mb-md-5">
            <h1 class="h3 mb-0">Saved Training Plans</h1>
            <div>
                <a href="created_plans-t.php" class="btn btn-outline-primary me-2">
                    <i class="fas fa-dumbbell me-1"></i> View Created Plans
                </a>
            </div>
        </div>
        
        <?php if (empty($plans)): ?>
            <div class="alert alert-info">No saved plans yet.</div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($plans as $plan): 
                    $sections = json_decode($plan['sections_json'], true);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        continue; // Skip invalid JSON
                    }
                ?>
                    <div class="col-12 mb-4">
                        <div class="plan-card" id="plan-<?= $plan['id'] ?>">
                            <div class="plan-header">
                                <h3 class="h4 mb-0"><i class="fas fa-dumbbell"></i> <?= htmlspecialchars($plan['plan_name']) ?></h3>
                                <small class="text-white-50">Saved on: <?= date('M d, Y H:i', strtotime($plan['saved_at'])) ?></small>
                            </div>
                            
                            <div class="plan-body">
                                <?php foreach ($sections as $section): ?>
                                    <div class="day-section">
                                        <div class="day-header">
                                            <h4 class="day-title">
                                                <i class="fas fa-calendar-day"></i> <?= htmlspecialchars(ucfirst($section['day_type'])) ?>
                                                <?php if (!empty($section['custom_day'])): ?>
                                                    <small class="text-muted ms-2">(<?= htmlspecialchars($section['custom_day']) ?>)</small>
                                                <?php endif; ?>
                                            </h4>
                                        </div>
                                        
                                        <div class="exercises-container">
                                            <?php foreach ($section['exercises'] as $exercise): ?>
                                                <div class="exercise-card">
                                                    <h5 class="exercise-title">
                                                        <span>
                                                            <i class="fas fa-running"></i> <?= htmlspecialchars($exercise['name']) ?>
                                                        </span>
                                                        <i class="fas fa-chevron-down toggle-icon"></i>
                                                    </h5>
                                                    
                                                    <?php if (!empty($exercise['image'])): ?>
                                                        <img src="<?= htmlspecialchars($exercise['image']) ?>" class="exercise-image" alt="<?= htmlspecialchars($exercise['name']) ?>">
                                                    <?php endif; ?>
                                                    
                                                    <div class="exercise-content">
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
                                                            <div class="exercise-detail">
                                                                <strong>Rest: <span class="arabic-label">(الراحة بين كل مجموعة)</span></strong> 
                                                                <?= htmlspecialchars($exercise['rest']) ?> sec
                                                            </div>
                                                            
                                                            <?php if (!empty($exercise['technique'])): ?>
                                                                <div class="exercise-detail">
                                                                    <strong>Technique: <span class="arabic-label">(التكنيك)</span></strong> 
                                                                    <?= htmlspecialchars($exercise['technique']) ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        
                                                        <div class="video-container">
                                                            <?php if (!empty($exercise['videoLink'])): ?>
                                                                <a href="<?= htmlspecialchars($exercise['videoLink']) ?>" target="_blank" class="btn btn-sm btn-outline-primary video-btn">
                                                                    <i class="fas fa-video me-1"></i> View Video
                                                                </a>
                                                            <?php endif; ?>
                                                            
                                                            <?php if (!empty($exercise['uploaded_video'])): ?>
                                                                <video controls style="max-width: 100%; border-radius: 6px;">
                                                                    <source src="<?= htmlspecialchars($exercise['uploaded_video']) ?>" type="video/mp4">
                                                                    Your browser does not support the video tag.
                                                                </video>
                                                            <?php endif; ?>
                                                        </div>
                                                        
                                                        <?php if (!empty($exercise['alternatives'])): ?>
                                                            <?php foreach ($exercise['alternatives'] as $alternative): ?>
                                                                <div class="alternative-exercise">
                                                                    <h6 class="alternative-title">
                                                                        <span>
                                                                            <i class="fas fa-exchange-alt"></i> <?= htmlspecialchars($alternative['name']) ?>
                                                                        </span>
                                                                        <i class="fas fa-chevron-down toggle-icon"></i>
                                                                    </h6>
                                                                    
                                                                    <div class="alternative-content">
                                                                        <?php if (!empty($alternative['image'])): ?>
                                                                            <img src="<?= htmlspecialchars($alternative['image']) ?>" class="exercise-image" alt="<?= htmlspecialchars($alternative['name']) ?>">
                                                                        <?php endif; ?>
                                                                        
                                                                        <div class="set-info">
                                                                            <div class="set-box">
                                                                                <strong>Set 1 <span class="arabic-label">(المجموعة الاولي)</span></strong>
                                                                                <span>
                                                                                    <?= !empty($alternative['set1']['value']) ? htmlspecialchars($alternative['set1']['value']) : 
                                                                                        (!empty($alternative['set1']['from']) ? htmlspecialchars($alternative['set1']['from'] . '-' . $alternative['set1']['to']) : '') ?>
                                                                                </span>
                                                                            </div>
                                                                            <div class="set-box">
                                                                                <strong>Set 2 <span class="arabic-label">(المجموعة الثانية)</span></strong>
                                                                                <span>
                                                                                    <?= !empty($alternative['set2']['value']) ? htmlspecialchars($alternative['set2']['value']) : 
                                                                                        (!empty($alternative['set2']['from']) ? htmlspecialchars($alternative['set2']['from'] . '-' . $alternative['set2']['to']) : '') ?>
                                                                                </span>
                                                                            </div>
                                                                            <div class="set-box">
                                                                                <strong>Set 3 <span class="arabic-label">(المجموعة الثالثة)</span></strong>
                                                                                <span>
                                                                                    <?= !empty($alternative['set3']['value']) ? htmlspecialchars($alternative['set3']['value']) : 
                                                                                        (!empty($alternative['set3']['from']) ? htmlspecialchars($alternative['set3']['from'] . '-' . $alternative['set3']['to']) : '') ?>
                                                                                </span>
                                                                            </div>
                                                                            <div class="set-box">
                                                                                <strong>Set 4 <span class="arabic-label">(المجموعة الرابعة)</span></strong>
                                                                                <span>
                                                                                    <?= !empty($alternative['set4']['value']) ? htmlspecialchars($alternative['set4']['value']) : 
                                                                                        (!empty($alternative['set4']['from']) ? htmlspecialchars($alternative['set4']['from'] . '-' . $alternative['set4']['to']) : '') ?>
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                        
                                                                        <div class="exercise-details">
                                                                            <div class="exercise-detail">
                                                                                <strong>Rest: <span class="arabic-label">(الراحة بين كل مجموعة)</span></strong> 
                                                                                <?= htmlspecialchars($alternative['rest']) ?> sec
                                                                            </div>
                                                                            
                                                                            <?php if (!empty($alternative['technique'])): ?>
                                                                                <div class="exercise-detail">
                                                                                    <strong>Technique: <span class="arabic-label">(التكنيك)</span></strong> 
                                                                                    <?= htmlspecialchars($alternative['technique']) ?>
                                                                                </div>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                        
                                                                        <div class="video-container">
                                                                            <?php if (!empty($alternative['videoLink'])): ?>
                                                                                <a href="<?= htmlspecialchars($alternative['videoLink']) ?>" target="_blank" class="btn btn-sm btn-outline-primary video-btn">
                                                                                    <i class="fas fa-video me-1"></i> View Video
                                                                                </a>
                                                                            <?php endif; ?>
                                                                            
                                                                            <?php if (!empty($alternative['uploaded_video'])): ?>
                                                                                <video controls style="max-width: 100%; border-radius: 6px;">
                                                                                    <source src="<?= htmlspecialchars($alternative['uploaded_video']) ?>" type="video/mp4">
                                                                                    Your browser does not support the video tag.
                                                                                </video>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                
                                <div class="plan-actions">
                                    <form method="POST" action="delete_saved_plan.php" class="d-inline">
                                        <input type="hidden" name="delete_plan" value="1">
                                        <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this saved plan?')">
                                            <i class="fas fa-trash me-1"></i> Delete Plan
                                        </button>
                                    </form>
                                    
                                    <button class="btn btn-outline-primary btn-sm toggle-user-selector" data-plan-id="<?= $plan['id'] ?>">
                                        <i class="fas fa-paper-plane me-1"></i> Send Plan
                                    </button>
                                </div>
                                
                                <div class="user-selector" id="user-selector-<?= $plan['id'] ?>">
                                    <form method="POST" action="send_saved_plan.php">
                                        <input type="hidden" name="send_plan" value="1">
                                        <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                                        
                                        <h6 class="h6 mb-2"><i class="fas fa-users me-1"></i> Select User to Send To:</h6>
                                        <div class="user-list">
                                            <?php foreach ($users as $user): ?>
                                                <div class="user-item" data-user-id="<?= $user['id'] ?>">
                                                    <input type="radio" name="user_id" value="<?= $user['id'] ?>" id="user-<?= $plan['id'] ?>-<?= $user['id'] ?>" style="display: none;">
                                                    <label for="user-<?= $plan['id'] ?>-<?= $user['id'] ?>" style="cursor: pointer; width: 100%; display: flex; align-items: center;">
                                                        <?php if ($user['image']): ?>
                                                            <img src="<?= htmlspecialchars($user['image']) ?>" class="rounded-circle me-2">
                                                        <?php else: ?>
                                                            <div class="user-avatar">
                                                                <?= strtoupper(substr($user['username'], 0, 1)) ?>
                                                            </div>
                                                        <?php endif; ?>
                                                        <?= htmlspecialchars($user['username']) ?>
                                                    </label>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm mt-2">
                                            <i class="fas fa-paper-plane me-1"></i> Confirm Send
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle user selector
            document.querySelectorAll('.toggle-user-selector').forEach(btn => {
                btn.addEventListener('click', function() {
                    const planId = this.getAttribute('data-plan-id');
                    const selector = document.getElementById(`user-selector-${planId}`);
                    
                    // Reset any previous selections
                    selector.querySelectorAll('.user-item').forEach(item => {
                        item.classList.remove('active');
                        item.querySelector('input[type="radio"]').checked = false;
                    });
                    
                    selector.style.display = selector.style.display === 'block' ? 'none' : 'block';
                });
            });

            // Select user
            document.querySelectorAll('.user-item').forEach(item => {
                item.addEventListener('click', function() {
                    const radio = this.querySelector('input[type="radio"]');
                    radio.checked = true;
                    
                    const selector = this.closest('.user-selector');
                    selector.querySelectorAll('.user-item').forEach(i => i.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            // Toggle exercise content
            document.querySelectorAll('.exercise-title').forEach(title => {
                title.addEventListener('click', function() {
                    this.classList.toggle('active');
                    const content = this.closest('.exercise-card').querySelector('.exercise-content');
                    content.classList.toggle('show');
                });
            });

            // Toggle alternative content
            document.querySelectorAll('.alternative-title').forEach(title => {
                title.addEventListener('click', function() {
                    this.classList.toggle('active');
                    const content = this.closest('.alternative-exercise').querySelector('.alternative-content');
                    content.classList.toggle('show');
                });
            });
        });
    </script>
</body>
</html>