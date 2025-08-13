<?php
session_start();
require_once 'db.php';

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_plan'])) {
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
            header("Location: ".$_SERVER['PHP_SELF']);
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
    header("Location: ".$_SERVER['PHP_SELF']);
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
    <title>Training Plans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .plan-card { border: 1px solid #dee2e6; border-radius: 10px; margin-bottom: 20px; }
        .user-selector { max-height: 300px; overflow-y: auto; display: none; margin-top: 10px; }
        .user-item { cursor: pointer; padding: 8px; border-bottom: 1px solid #eee; }
        .user-item:hover { background-color: #f8f9fa; }
        .user-item.active { background-color: #e7f5ff; border-left: 4px solid #0d6efd; }
    </style>
</head>
<body>
    <div class="container py-4">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <h1 class="mb-4">Training Plans</h1>
        
        <?php foreach ($plans as $plan): ?>
        <div class="plan-card" id="plan-<?= $plan['id'] ?>">
            <div class="card-body">
                <h3><?= htmlspecialchars($plan['plan_name']) ?></h3>
                
                <button class="btn btn-outline-primary toggle-user-selector" 
                        data-plan-id="<?= $plan['id'] ?>">
                    <i class="fas fa-paper-plane me-2"></i>Send Plan
                </button>
                
                <div class="user-selector" id="user-selector-<?= $plan['id'] ?>">
                    <form method="POST" action="">
                        <input type="hidden" name="send_plan" value="1">
                        <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                        
                        <div class="user-list">
                            <?php foreach ($users as $user): ?>
                            <div class="user-item" data-user-id="<?= $user['id'] ?>">
                                <input type="radio" name="user_id" value="<?= $user['id'] ?>" id="user-<?= $plan['id'] ?>-<?= $user['id'] ?>" style="display: none;">
                                <label for="user-<?= $plan['id'] ?>-<?= $user['id'] ?>" style="cursor: pointer; width: 100%;">
                                    <?php if ($user['image']): ?>
                                        <img src="<?= htmlspecialchars($user['image']) ?>" width="30" height="30" class="rounded-circle me-2">
                                    <?php endif; ?>
                                    <?= htmlspecialchars($user['username']) ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <?php if (isset($_SESSION['confirm_resend']) && $_SESSION['resend_data']['plan_id'] == $plan['id']): ?>
                            <input type="hidden" name="force_resend" value="1">
                            <div class="alert alert-warning mt-2">
                                This plan already exists for the selected user. Send again with "(New)" label?
                            </div>
                        <?php endif; ?>
                        
                        <button type="submit" class="btn btn-primary mt-2">
                            <i class="fas fa-paper-plane me-2"></i>Confirm Send
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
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