<?php
session_start();
require_once 'db.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle plan sharing
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['share_plan'])) {
    $plan_id = (int)$_POST['plan_id'];
    $recipient_id = (int)$_POST['recipient_id'];

    // Check if already shared
    $check_stmt = $conn->prepare("SELECT id FROM uplan WHERE plan_id = ? AND sender_id = ? AND user_id = ?");
    $check_stmt->bind_param("iii", $plan_id, $user_id, $recipient_id);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows === 0) {
        // Insert into uplan table
        $stmt = $conn->prepare("INSERT INTO uplan (plan_id, sender_id, user_id) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $plan_id, $user_id, $recipient_id);
        $stmt->execute();
        $stmt->close();

        $_SESSION['share_success'] = "Plan has been successfully shared!";
    } else {
        $_SESSION['share_success'] = "This plan has already been shared with this user.";
    }
    $check_stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Get all training plans created by this user (assumed stored in uplan table)
$stmt = $conn->prepare("SELECT f.id, f.plan_name 
                        FROM ftraining f 
                        JOIN uplan u ON u.plan_id = f.id 
                        WHERE u.sender_id = ? 
                        GROUP BY f.id, f.plan_name 
                        ORDER BY f.id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$plans = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// If no shared plans, fallback to any plan (created_by assumption removed)
if (empty($plans)) {
    $fallback_stmt = $conn->prepare("SELECT id, plan_name FROM ftraining ORDER BY id DESC");
    $fallback_stmt->execute();
    $fallback_result = $fallback_stmt->get_result();
    $plans = $fallback_result->fetch_all(MYSQLI_ASSOC);
    $fallback_stmt->close();
}

// Get all users (except current user)
$user_stmt = $conn->prepare("SELECT id, username, image FROM users WHERE id != ? ORDER BY username ASC");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$users = $user_result->fetch_all(MYSQLI_ASSOC);
$user_stmt->close();

// Handle success message
$success_message = $_SESSION['share_success'] ?? null;
unset($_SESSION['share_success']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Share Training Plans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .plan-card {
            border: none;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }
        .plan-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
        }
        .user-card {
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid #e9ecef;
            background-color: #fff;
            transition: all 0.3s ease;
        }
        .user-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        }
        .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .user-name {
            font-weight: 600;
            margin-top: 10px;
        }
        .share-section {
            display: none;
            margin-top: 30px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
        .success-message {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            animation: fadeOut 3s forwards;
            animation-delay: 2s;
        }
        @keyframes fadeOut {
            to { opacity: 0; visibility: hidden; }
        }
        .close-message {
            cursor: pointer;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="mb-0">Share Training Plans</h1>
                <p class="text-muted">Select a plan to share with other users</p>
            </div>
        </div>
        
        <?php if ($success_message): ?>
            <div class="alert alert-success success-message">
                <?= htmlspecialchars($success_message) ?>
                <span class="close-message" onclick="this.parentElement.style.display='none'">&times;</span>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-6">
                <h3>Your Training Plans</h3>
                <?php if (empty($plans)): ?>
                    <div class="alert alert-info">You don't have any training plans yet.</div>
                <?php else: ?>
                    <?php foreach ($plans as $plan): ?>
                        <div class="plan-card">
                            <div class="plan-header">
                                <h5><?= htmlspecialchars($plan['plan_name']) ?></h5>
                            </div>
                            <div class="p-3">
                                <button class="btn btn-primary share-btn" data-plan-id="<?= $plan['id'] ?>">
                                    <i class="fas fa-share-alt me-2"></i> Share This Plan
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <div class="col-md-6">
                <div id="shareSection" class="share-section">
                    <h3>Select User to Share With</h3>
                    <form id="shareForm" method="post">
                        <input type="hidden" id="selectedPlan" name="plan_id" value="">
                        
                        <div class="row">
                            <?php foreach ($users as $user): ?>
                                <div class="col-md-6">
                                    <div class="user-card text-center">
                                        <label class="d-block">
                                            <input type="radio" name="recipient_id" value="<?= $user['id'] ?>" class="d-none">
                                            <?php if (!empty($user['image'])): ?>
                                                <img src="<?= htmlspecialchars($user['image']) ?>" class="user-avatar" alt="<?= htmlspecialchars($user['username']) ?>" onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($user['username']) ?>&background=random'">
                                            <?php else: ?>
                                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['username']) ?>&background=random" class="user-avatar" alt="<?= htmlspecialchars($user['username']) ?>">
                                            <?php endif; ?>
                                            <div class="user-name"><?= htmlspecialchars($user['username']) ?></div>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="mt-3 text-end">
                            <button type="button" class="btn btn-secondary me-2" id="cancelShare">Cancel</button>
                            <button type="submit" name="share_plan" class="btn btn-primary">Share Plan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle share button clicks
            document.querySelectorAll('.share-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const planId = this.getAttribute('data-plan-id');
                    document.getElementById('selectedPlan').value = planId;
                    document.getElementById('shareSection').style.display = 'block';
                    
                    // Scroll to share section
                    document.getElementById('shareSection').scrollIntoView({ behavior: 'smooth' });
                });
            });
            
            // Handle cancel button
            document.getElementById('cancelShare').addEventListener('click', function() {
                document.getElementById('shareSection').style.display = 'none';
            });
            
            // Style radio button selection
            document.querySelectorAll('input[name="recipient_id"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    // Remove active class from all cards
                    document.querySelectorAll('.user-card').forEach(card => {
                        card.style.borderColor = '#e9ecef';
                        card.style.backgroundColor = '#fff';
                    });
                    
                    // Add active class to selected card
                    if (this.checked) {
                        const card = this.closest('.user-card');
                        card.style.borderColor = '#667eea';
                        card.style.backgroundColor = '#f0f4ff';
                    }
                });
            });
            
            // Close success message manually
            document.querySelectorAll('.close-message').forEach(btn => {
                btn.addEventListener('click', function() {
                    this.parentElement.style.display = 'none';
                });
            });
        });
    </script>
</body>
</html>