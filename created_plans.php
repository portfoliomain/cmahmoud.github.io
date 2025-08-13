<?php
session_start();
require_once 'db.php';
require_once __DIR__ . '/navbar.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_plan'])) {
    $plan_id = intval($_POST['plan_id']);
    
    $stmt = $conn->prepare("DELETE FROM ftraining WHERE id = ?");
    $stmt->bind_param("i", $plan_id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Plan deleted successfully";
    } else {
        $_SESSION['error'] = "Failed to delete plan";
    }
    
    header("Location: created_plans-t.php");
    exit();
}

// Handle plan sending
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_plan'])) {
    $plan_id = intval($_POST['plan_id']);
    $user_id = intval($_POST['user_id']);
    $force_resend = isset($_POST['force_resend']) ? true : false;
    $sender_id = $_SESSION['user_id'];

    try {
        // Check if plan exists
        $check_plan = $conn->prepare("SELECT id, plan_name, plan, sections_json FROM ftraining WHERE id = ?");
        $check_plan->bind_param("i", $plan_id);
        $check_plan->execute();
        $plan_result = $check_plan->get_result();
        
        if ($plan_result->num_rows === 0) {
            throw new Exception("Plan not found");
        }
        $plan_data = $plan_result->fetch_assoc();

        // Check if user exists
        $check_user = $conn->prepare("SELECT id FROM users WHERE id = ?");
        $check_user->bind_param("i", $user_id);
        $check_user->execute();
        $check_user->store_result();
        
        if ($check_user->num_rows === 0) {
            throw new Exception("User not found");
        }

        // Check if plan already exists for this user
        $check_existing = $conn->prepare("SELECT id FROM uplan WHERE plan_id = ? AND user_id = ?");
        $check_existing->bind_param("ii", $plan_id, $user_id);
        $check_existing->execute();
        $check_existing->store_result();
        
        if ($check_existing->num_rows > 0 && !$force_resend) {
            $_SESSION['error'] = 'This plan already exists for the selected user.';
            $_SESSION['confirm_resend'] = true;
            $_SESSION['resend_data'] = ['plan_id' => $plan_id, 'user_id' => $user_id];
            header("Location: created_plans-t.php");
            exit();
        }

        // If resending with "New" label
        if ($force_resend) {
            $new_plan_name = $plan_data['plan_name'] . " (New)";
            $insert_new_plan = $conn->prepare("INSERT INTO ftraining (plan_name, plan, sections_json) VALUES (?, ?, ?)");
            $insert_new_plan->bind_param("sss", $new_plan_name, $new_plan_name, $plan_data['sections_json']);
            
            if (!$insert_new_plan->execute()) {
                throw new Exception("Failed to create new plan version");
            }
            
            $plan_id = $conn->insert_id;
        }

        // Link plan to user
        $stmt = $conn->prepare("INSERT INTO uplan (plan_id, user_id, sender_id) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $plan_id, $user_id, $sender_id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = $force_resend ? 'New version of plan sent successfully' : 'Plan sent successfully';
            unset($_SESSION['confirm_resend']);
            unset($_SESSION['resend_data']);
        } else {
            throw new Exception("Failed to send plan: " . $conn->error);
        }
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }
    header("Location: created_plans-t.php");
    exit();
}

// Get all training plans
$stmt = $conn->prepare("SELECT * FROM ftraining ORDER BY id DESC");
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
    <title>Created Plans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
      <link rel="stylesheet" href="css/styles.css">

    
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
        .plan-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            overflow: hidden;
        }
        .plan-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .day-section {
            margin: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .day-title {
            text-align: center;
            margin: 30px 0;
            position: relative;
        }
        .day-title h4 {
            display: inline-block;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 10px 30px;
            border-radius: 30px;
            color: #2c3e50;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .exercise-container {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -15px;
        }
        .exercise-wrapper {
            flex: 0 0 100%;
            max-width: 100%;
            padding: 0 15px;
            margin-bottom: 30px;
        }
        .exercise-pair {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }
        .exercise-col {
            flex: 0 0 50%;
            max-width: 50%;
            padding: 0 10px;
        }
        .exercise-card {
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            height: 100%;
            border: 1px solid #eee;
        }
        .exercise-title {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }
        .exercise-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 15px;
            border: 1px solid #eee;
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
    color: white;
    display: block;
    text-align: center;
            
        }
        .exercise-details {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }
        .exercise-detail {
            background-color: #f8f9fa;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 0.85rem;
            border: 1px solid #eee;
        }
        .video-section {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        .video-label {
            text-align: center;
            margin-bottom: 10px;
            font-weight: 600;
            color: #2c3e50;
        }
        .custom-video-label {
            text-align: center;
            margin: 15px 0;
            font-weight: 600;
            color: #2c3e50;
            position: relative;
        }
        .custom-video-label::before,
        .custom-video-label::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #ddd;
            margin: auto 10px;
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
        .plan-actions {
            display: flex;
            gap: 10px;
            padding: 15px 20px;
            background-color: #f8f9fa;
            border-top: 1px solid #eee;
        }
        .user-selector {
            max-height: 300px;
            overflow-y: auto;
            display: none;
            margin-top: 10px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            background-color: #fff;
        }
        .user-item {
            display: flex;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .user-item:hover {
            background-color: #f8f9fa;
        }
        .user-item.active {
            background-color: #e7f5ff;
            border-left: 4px solid #0d6efd;
        }
        .user-item img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 10px;
        }
        @media (max-width: 768px) {
            .exercise-col {
                flex: 0 0 100%;
                max-width: 100%;
            }
            .plan-actions {
                flex-direction: column;
            }
            .plan-actions .btn {
                width: 100%;
                margin-bottom: 10px;
            }
        }
        
        .exercise-image{height: 350px;}
    </style>
</head>
<body>
    <div class="plan-container">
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
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Created Training Plans</h1>
            <a href="dashboard.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
            </a>
        </div>
        
        <?php if (empty($plans)): ?>
            <div class="alert alert-info">No plans created yet.</div>
        <?php else: ?>
            <?php foreach ($plans as $plan): 
                $sections = json_decode($plan['sections_json'], true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    continue;
                }
            ?>
                <div class="plan-card" id="plan-<?= $plan['id'] ?>">
                    <div class="plan-header">
                        <h3 class="h4 mb-0"><?= htmlspecialchars($plan['plan_name']) ?></h3>
                        <small>ID: <?= $plan['id'] ?></small>
                    </div>
                    
                    <div class="plan-body">
                        <?php foreach ($sections as $section): ?>
                            <div class="day-section">
                                <div class="day-title">
                                    <h4><?= htmlspecialchars(ucfirst($section['day_type'])) ?>
                                        <?php if (!empty($section['custom_day'])): ?>
                                            <small class="text-muted">(<?= htmlspecialchars($section['custom_day']) ?>)</small>
                                        <?php endif; ?>
                                    </h4>
                                </div>
                                
                                <div class="exercise-container">
                                    <?php foreach ($section['exercises'] as $exercise): ?>
                                        <div class="exercise-wrapper">
                                            <div class="exercise-pair">
                                                <div class="exercise-col">
                                                    <div class="exercise-card">
                                                        <h5 class="exercise-title"><?= htmlspecialchars($exercise['name']) ?></h5>
                                                        
                                                        <?php if (!empty($exercise['image'])): ?>
                                                            <img src="<?= htmlspecialchars($exercise['image']) ?>" class="exercise-image" alt="<?= htmlspecialchars($exercise['name']) ?>">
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
                                                            <div class="exercise-detail">
                                                                <strong>Rest <span class="arabic-label">(الراحة بين كل مجموعة)</span></strong> 
                                                                <?= htmlspecialchars($exercise['rest']) ?> sec
                                                            </div>
                                                            
                                                            <?php if (!empty($exercise['technique'])): ?>
                                                                <div class="exercise-detail">
                                                                    <strong>Technique <span class="arabic-label">(التكنيك)</span></strong> 
                                                                    <?= htmlspecialchars($exercise['technique']) ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        
                                                        <?php if (!empty($exercise['videoLink']) || !empty($exercise['uploaded_video'])): ?>
                                                            <div class="video-section">
                                                                <div class="video-label">
                                                                    Videos <span class="arabic-label">(الفيديوهات)</span>
                                                                </div>
                                                                
                                                                <?php if (!empty($exercise['videoLink'])): ?>
                                                                    <a href="<?= htmlspecialchars($exercise['videoLink']) ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                                                        <i class="fas fa-video me-1"></i> Reference Video
                                                                    </a>
                                                                <?php endif; ?>
                                                                
                                                                <?php if (!empty($exercise['uploaded_video'])): ?>
                                                                    <div class="custom-video-label">
                                                                        Custom Video <span class="arabic-label">(فيديو مخصص)</span>
                                                                    </div>
                                                                    <video controls style="width: 100%; border-radius: 6px;">
                                                                        <source src="<?= htmlspecialchars($exercise['uploaded_video']) ?>" type="video/mp4">
                                                                        Your browser does not support the video tag.
                                                                    </video>
                                                                <?php endif; ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                
                                                <?php if (!empty($exercise['alternatives'])): ?>
                                                    <div class="exercise-col">
                                                        <div class="alternative-connector">
                                                            <i class="fas fa-exchange-alt"></i>
                                                        </div>
                                                        
                                                        <div class="exercise-card" style="position: relative;">
                                                            <div class="alternative-label">
                                                                Alternative <span class="arabic-label">(بديل)</span>
                                                            </div>
                                                            
                                                            <?php foreach ($exercise['alternatives'] as $alternative): ?>
                                                                <h5 class="exercise-title"><?= htmlspecialchars($alternative['name']) ?></h5>
                                                                
                                                                <?php if (!empty($alternative['image'])): ?>
                                                                    <img src="<?= htmlspecialchars($alternative['image']) ?>" class="exercise-image" alt="<?= htmlspecialchars($alternative['name']) ?>">
                                                                <?php endif; ?>
                                                                
                                                                <div class="set-info">
                                                                    <div class="set-box">
                                                                        <strong>Set 1 <span class="arabic-label">(المجموعة الاولي)</span></strong>
                                                                        <span>
                                                                            <?= isset($alternative['set1']['value']) && $alternative['set1']['value'] !== '' ? 
                                                                                htmlspecialchars($alternative['set1']['value']) : 
                                                                                (isset($alternative['set1']) && !is_array($alternative['set1']) ? 
                                                                                    htmlspecialchars($alternative['set1']) : 
                                                                                    (isset($alternative['set1']['from']) ? 
                                                                                        htmlspecialchars($alternative['set1']['from'] . '-' . $alternative['set1']['to']) : '')) ?>
                                                                        </span>
                                                                    </div>
                                                                    <div class="set-box">
                                                                        <strong>Set 2 <span class="arabic-label">(المجموعة الثانية)</span></strong>
                                                                        <span>
                                                                            <?= isset($alternative['set2']['value']) && $alternative['set2']['value'] !== '' ? 
                                                                                htmlspecialchars($alternative['set2']['value']) : 
                                                                                (isset($alternative['set2']) && !is_array($alternative['set2']) ? 
                                                                                    htmlspecialchars($alternative['set2']) : 
                                                                                    (isset($alternative['set2']['from']) ? 
                                                                                        htmlspecialchars($alternative['set2']['from'] . '-' . $alternative['set2']['to']) : '')) ?>
                                                                        </span>
                                                                    </div>
                                                                    <div class="set-box">
                                                                        <strong>Set 3 <span class="arabic-label">(المجموعة الثالثة)</span></strong>
                                                                        <span>
                                                                            <?= isset($alternative['set3']['value']) && $alternative['set3']['value'] !== '' ? 
                                                                                htmlspecialchars($alternative['set3']['value']) : 
                                                                                (isset($alternative['set3']) && !is_array($alternative['set3']) ? 
                                                                                    htmlspecialchars($alternative['set3']) : 
                                                                                    (isset($alternative['set3']['from']) ? 
                                                                                        htmlspecialchars($alternative['set3']['from'] . '-' . $alternative['set3']['to']) : '')) ?>
                                                                        </span>
                                                                    </div>
                                                                    <div class="set-box">
                                                                        <strong>Set 4 <span class="arabic-label">(المجموعة الرابعة)</span></strong>
                                                                        <span>
                                                                            <?= isset($alternative['set4']['value']) && $alternative['set4']['value'] !== '' ? 
                                                                                htmlspecialchars($alternative['set4']['value']) : 
                                                                                (isset($alternative['set4']) && !is_array($alternative['set4']) ? 
                                                                                    htmlspecialchars($alternative['set4']) : 
                                                                                    (isset($alternative['set4']['from']) ? 
                                                                                        htmlspecialchars($alternative['set4']['from'] . '-' . $alternative['set4']['to']) : '')) ?>
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="exercise-details">
                                                                    <div class="exercise-detail">
                                                                        <strong>Rest <span class="arabic-label">(الراحة بين كل مجموعة)</span></strong> 
                                                                        <?= htmlspecialchars($alternative['rest']) ?> sec
                                                                    </div>
                                                                    
                                                                    <?php if (!empty($alternative['technique'])): ?>
                                                                        <div class="exercise-detail">
                                                                            <strong>Technique <span class="arabic-label">(التكنيك)</span></strong> 
                                                                            <?= htmlspecialchars($alternative['technique']) ?>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                </div>
                                                                
                                                                <?php if (!empty($alternative['videoLink']) || !empty($alternative['uploaded_video'])): ?>
                                                                    <div class="video-section">
                                                                        <div class="video-label">
                                                                            Videos <span class="arabic-label">(الفيديوهات)</span>
                                                                        </div>
                                                                        
                                                                        <?php if (!empty($alternative['videoLink'])): ?>
                                                                            <a href="<?= htmlspecialchars($alternative['videoLink']) ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                                                                <i class="fas fa-video me-1"></i> Reference Video
                                                                            </a>
                                                                        <?php endif; ?>
                                                                        
                                                                        <?php if (!empty($alternative['uploaded_video'])): ?>
                                                                            <div class="custom-video-label">
                                                                                Custom Video <span class="arabic-label">(فيديو مخصص)</span>
                                                                            </div>
                                                                            <video controls style="width: 100%; border-radius: 6px;">
                                                                                <source src="<?= htmlspecialchars($alternative['uploaded_video']) ?>" type="video/mp4">
                                                                                Your browser does not support the video tag.
                                                                            </video>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="plan-actions">
                            <a href="planedit.php?id=<?= $plan['id'] ?>" class="btn btn-primary">
                                <i class="fas fa-edit me-1"></i> Edit Plan
                            </a>
                            
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="delete_plan" value="1">
                                <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this plan?')">
                                    <i class="fas fa-trash me-1"></i> Delete Plan
                                </button>
                            </form>
                            
                            <button class="btn btn-success toggle-user-selector" data-plan-id="<?= $plan['id'] ?>">
                                <i class="fas fa-paper-plane me-1"></i> Send Plan
                            </button>
                        </div>
                        
                        <div class="user-selector" id="user-selector-<?= $plan['id'] ?>">
                            <form method="POST">
                                <input type="hidden" name="send_plan" value="1">
                                <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                                
                                <?php if (isset($_SESSION['confirm_resend']) && $_SESSION['resend_data']['plan_id'] == $plan['id']): ?>
                                    <input type="hidden" name="force_resend" value="1">
                                    <input type="hidden" name="user_id" value="<?= $_SESSION['resend_data']['user_id'] ?>">
                                    <div class="alert alert-warning mb-3">
                                        This plan already exists for the selected user. Send again with "(New)" label?
                                    </div>
                                <?php else: ?>
                                    <h6 class="h6 mb-2">Select User to Send To:</h6>
                                    <div class="user-list">
                                        <?php foreach ($users as $user): ?>
                                            <div class="user-item" data-user-id="<?= $user['id'] ?>">
                                                <input type="radio" name="user_id" value="<?= $user['id'] ?>" id="user-<?= $plan['id'] ?>-<?= $user['id'] ?>" style="display: none;">
                                                <label for="user-<?= $plan['id'] ?>-<?= $user['id'] ?>" style="cursor: pointer; width: 100%;">
                                                    <?php if ($user['image']): ?>
                                                        <img src="<?= htmlspecialchars($user['image']) ?>" class="rounded-circle me-2">
                                                    <?php endif; ?>
                                                    <?= htmlspecialchars($user['username']) ?>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <button type="submit" class="btn btn-primary mt-2">
                                    <i class="fas fa-paper-plane me-1"></i> Confirm Send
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
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle user selector
            document.querySelectorAll('.toggle-user-selector').forEach(btn => {
                btn.addEventListener('click', function() {
                    const planId = this.getAttribute('data-plan-id');
                    const selector = document.getElementById(`user-selector-${planId}`);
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
        });
    </script>
</body>
</html>