<?php
session_start();
require_once 'db.php';
require_once __DIR__ . '/navbar.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Handle Save Plan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_plan'])) {
    $plan_id = intval($_POST['plan_id']);
    
    try {
        $stmt = $conn->prepare("SELECT id, plan_name, plan, sections_json FROM ftraining WHERE id = ?");
        $stmt->bind_param("i", $plan_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            throw new Exception("Plan not found");
        }
        
        $plan_data = $result->fetch_assoc();
        
        $insert_stmt = $conn->prepare("INSERT INTO saved_training_plans (original_plan_id, plan_name, plan_content, sections_json) VALUES (?, ?, ?, ?)");
        $insert_stmt->bind_param("isss", $plan_data['id'], $plan_data['plan_name'], $plan_data['plan'], $plan_data['sections_json']);
        
        if ($insert_stmt->execute()) {
            $_SESSION['save_success'] = 'Plan saved successfully';
        } else {
            throw new Exception("Failed to save plan: " . $conn->error);
        }
    } catch (Exception $e) {
        $_SESSION['save_error'] = $e->getMessage();
    }
    
    // Redirect back to prevent blank page
    header("Location: " . strtok($_SERVER["HTTP_REFERER"], '?'));
    exit();
}

// Rest of your existing PHP code (delete, send plan, etc.)
$stmt = $conn->prepare("SELECT * FROM ftraining ORDER BY id DESC");
$stmt->execute();
$plans = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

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

        .plan-card {
            border: none;
            border-radius: 12px;
            margin-bottom: 40px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            background-color: white;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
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

        .exercise-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .exercise-grid-item {
            margin-bottom: 20px;
        }

        .exercise-card {
            border: none;
            border-radius: 10px;
            padding: 20px;
            background-color: var(--exercise-card-bg);
            transition: transform 0.2s;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            height: 100%;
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
        }

        .exercise-title i {
            margin-right: 10px;
            color: var(--primary-color);
        }

        .exercise-image {
            max-height: 200px;
            width: 100%;
            border-radius: 8px;
            margin-bottom: 15px;
            object-fit: cover;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .alternative-exercises-container {
            margin-top: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            border-left: 4px solid var(--secondary-color);
        }

        .alternative-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .alternative-icon {
            background-color: var(--secondary-color);
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
        }

        .alternative-exercise {
            background-color: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .alternative-title {
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .alternative-title i {
            margin-right: 8px;
        }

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

        .video-container {
            margin-top: 20px;
        }

        .video-btn {
            margin-right: 10px;
            border-radius: 20px;
            padding: 5px 15px;
        }

        .floating-actions {
            position: fixed;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 1000;
        }

        .floating-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            position: relative;
            cursor: pointer;
        }

        .floating-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .floating-btn i {
            font-size: 1rem;
        }

        .floating-btn-label {
            position: absolute;
            left: 50px;
            top: 50%;
            transform: translateY(-50%);
            white-space: nowrap;
            background-color: white;
            padding: 5px 10px;
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .floating-btn:hover .floating-btn-label {
            opacity: 1;
        }

        .floating-actions-menu {
            position: absolute;
            left: 50px;
            top: 0;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            padding: 10px;
            width: 200px;
            max-height: 400px;
            overflow-y: auto;
            display: none;
            z-index: 1001;
        }

        .floating-actions-menu.show {
            display: block;
        }

        .plan-list-item {
            padding: 8px 10px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .plan-list-item:hover {
            background-color: #f0f7ff;
        }

        .plan-quick-actions {
            position: absolute;
            left: -60px;
            top: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 10;
        }

        .quick-action-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }

        .quick-action-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .quick-action-btn i {
            font-size: 1rem;
        }

        .quick-action-label {
            position: absolute;
            left: 45px;
            top: 50%;
            transform: translateY(-50%);
            white-space: nowrap;
            background-color: white;
            padding: 5px 10px;
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .quick-action-btn:hover .quick-action-label {
            opacity: 1;
        }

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

        .confirmation-options {
            display: flex;
            gap: 12px;
            margin-top: 15px;
        }

        .confirmation-options .btn {
            flex: 1;
        }

        .resend-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .resend-modal.show {
            opacity: 1;
            visibility: visible;
        }

        .resend-modal-content {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            transform: translateY(-20px);
            transition: transform 0.3s ease;
        }

        .resend-modal.show .resend-modal-content {
            transform: translateY(0);
        }

        .resend-modal-body {
            margin: 20px 0;
            font-size: 1.1rem;
        }

        .resend-modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .alert {
            border-radius: 8px;
            padding: 12px 20px;
            margin-bottom: 20px;
        }

        @media (max-width: 992px) {
            .exercise-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .user-item {
                flex: 0 0 calc(50% - 10px);
            }

            .floating-actions {
                left: 10px;
            }

            .plan-quick-actions {
                left: -50px;
            }
        }

        @media (max-width: 768px) {
            .exercise-grid {
                grid-template-columns: 1fr;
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

            .user-item {
                flex: 0 0 100%;
            }

            .floating-actions {
                display: none;
            }

            .plan-quick-actions {
                display: none;
            }
        }

        @media (max-width: 576px) {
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
        }
    </style>
</head>
<body>
    <div class="resend-modal" id="resendModal">
        <div class="resend-modal-content">
            <div class="resend-modal-header">
                <h5 class="modal-title"><i class="fas fa-exclamation-circle me-2"></i> Plan Already Sent</h5>
            </div>
            <div class="resend-modal-body">
                The plan is already sent to this user.<br>
                Would you like to send it again?
            </div>
            <div class="resend-modal-footer">
                <form method="POST" id="resendForm">
                    <input type="hidden" name="send_plan" value="1">
                    <input type="hidden" name="plan_id" id="modalPlanId">
                    <input type="hidden" name="user_id" id="modalUserId">
                    <input type="hidden" name="force_resend" value="1">
                    <button type="submit" class="btn btn-primary">Yes</button>
                    <button type="button" class="btn btn-secondary" id="cancelResend">No</button>
                </form>
            </div>
        </div>
    </div>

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
        
        <?php if (isset($_SESSION['save_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $_SESSION['save_success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['save_success']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['save_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= $_SESSION['save_error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['save_error']); ?>
        <?php endif; ?>

        <div class="floating-actions">
            <div class="floating-btn" id="scroll-to-plan-btn">
                <i class="fas fa-list"></i>
                <span class="floating-btn-label">Scroll to Plan</span>
            </div>
            <div class="floating-actions-menu" id="plan-list-menu">
                <?php foreach ($plans as $plan): ?>
                    <div class="plan-list-item" data-plan-id="<?= $plan['id'] ?>">
                        <?= htmlspecialchars($plan['plan_name']) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <?php if (empty($plans)): ?>
            <div class="alert alert-info">No plans created yet.</div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($plans as $plan): 
                    $sections = json_decode($plan['sections_json'], true);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        continue;
                    }
                ?>
                    <div class="col-12 mb-4">
                        <div class="plan-card" id="plan-<?= $plan['id'] ?>">
                            <div class="plan-quick-actions">
                                <a href="planedit.php?id=<?= $plan['id'] ?>" class="quick-action-btn">
                                    <i class="fas fa-edit"></i>
                                    <span class="quick-action-label">Edit Plan</span>
                                </a>
                                
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="delete_plan" value="1">
                                    <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                                    <button type="submit" class="quick-action-btn" onclick="return confirm('Are you sure you want to delete this plan?')">
                                        <i class="fas fa-trash"></i>
                                        <span class="quick-action-label">Delete Plan</span>
                                    </button>
                                </form>
                                
                                <button class="quick-action-btn toggle-user-selector" data-plan-id="<?= $plan['id'] ?>">
                                    <i class="fas fa-paper-plane"></i>
                                    <span class="quick-action-label">Send Plan</span>
                                </button>
                                
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="save_plan" value="1">
                                    <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                                    <button type="submit" class="quick-action-btn">
                                        <i class="fas fa-save"></i>
                                        <span class="quick-action-label">Save Plan</span>
                                    </button>
                                </form>
                            </div>
                            
                            <div class="plan-header">
                                <h3 class="h4 mb-0"><i class="fas fa-dumbbell"></i> <?= htmlspecialchars($plan['plan_name']) ?></h3>
                                <small class="text-white-50">ID: <?= $plan['id'] ?></small>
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
                                        
                                        <div class="exercise-grid">
                                            <?php foreach ($section['exercises'] as $exercise): ?>
                                                <div class="exercise-grid-item">
                                                    <?php if (!empty($exercise['alternatives'])): ?>
                                                        <div class="exercise-card" id="exercise-<?= $exercise['id'] ?>">
                                                            <h5 class="exercise-title"><i class="fas fa-running"></i> <?= htmlspecialchars($exercise['name']) ?></h5>
                                                            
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

                                                            <div class="alternative-exercises-container">
                                                                <div class="alternative-header">
                                                                    <div class="alternative-icon">
                                                                        <i class="fas fa-exchange-alt"></i>
                                                                    </div>
                                                                    <h6>Alternative Exercises</h6>
                                                                    <a href="#exercise-<?= $exercise['id'] ?>" class="btn btn-sm btn-outline-primary ms-auto">
                                                                        <i class="fas fa-arrow-up me-1"></i> Back to Main
                                                                    </a>
                                                                </div>
                                                                
                                                                <?php foreach ($exercise['alternatives'] as $index => $alternative): ?>
                                                                    <div class="alternative-exercise" id="alt-<?= $exercise['id'] ?>-<?= $index ?>">
                                                                        <div class="d-flex align-items-center mb-2">
                                                                            <h6 class="alternative-title mb-0">
                                                                                <i class="fas fa-exchange-alt me-2"></i> <?= htmlspecialchars($alternative['name']) ?>
                                                                            </h6>
                                                                            <a href="#exercise-<?= $exercise['id'] ?>" class="btn btn-sm btn-outline-secondary ms-2" title="Main Exercise">
                                                                                <i class="fas fa-link"></i>
                                                                            </a>
                                                                        </div>
                                                                        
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
                                                                <?php endforeach; ?>
                                                            </div>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="exercise-card h-100">
                                                            <h5 class="exercise-title"><i class="fas fa-running"></i> <?= htmlspecialchars($exercise['name']) ?></h5>
                                                            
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
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                
                                <div class="plan-actions">
                                    <a href="planedit.php?id=<?= $plan['id'] ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit me-1"></i> Edit Plan
                                    </a>
                                    
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="delete_plan" value="1">
                                        <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this plan?')">
                                            <i class="fas fa-trash me-1"></i> Delete Plan
                                        </button>
                                    </form>
                                    
                                    <button class="btn btn-outline-primary btn-sm toggle-user-selector" data-plan-id="<?= $plan['id'] ?>">
                                        <i class="fas fa-paper-plane me-1"></i> Send Plan
                                    </button>
                                    
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="save_plan" value="1">
                                        <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="fas fa-save me-1"></i> Save Plan
                                        </button>
                                    </form>
                                </div>
                                
                                <div class="user-selector" id="user-selector-<?= $plan['id'] ?>">
                                    <form method="POST" class="send-plan-form">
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
    // Save Plan Form Submission
    const saveForms = document.querySelectorAll('form[action*="save_plan"]');
    saveForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const button = this.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;
            
            // Show loading state
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
            
            // Submit form normally (will redirect back via PHP)
            this.submit();
        });
    });

    // Rest of your existing JavaScript (send plan, delete, etc.)
    document.querySelectorAll('.toggle-user-selector').forEach(btn => {
        btn.addEventListener('click', function() {
            const planId = this.getAttribute('data-plan-id');
            const selector = document.getElementById(`user-selector-${planId}`);
            selector.style.display = selector.style.display === 'block' ? 'none' : 'block';
        });
    });

    // User selection
    document.querySelectorAll('.user-item').forEach(item => {
        item.addEventListener('click', function() {
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
            this.closest('.user-selector').querySelectorAll('.user-item').forEach(i => {
                i.classList.remove('active');
            });
            this.classList.add('active');
        });
    });

    // Scroll to plan
    const scrollToPlanBtn = document.getElementById('scroll-to-plan-btn');
    const planListMenu = document.getElementById('plan-list-menu');
    scrollToPlanBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        planListMenu.classList.toggle('show');
    });
    document.addEventListener('click', () => planListMenu.classList.remove('show'));
});
</script>
</body>
</html>