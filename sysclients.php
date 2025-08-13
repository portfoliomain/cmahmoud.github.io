<?php
// Enable detailed error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'db.php';

// Set timezone to Cairo
date_default_timezone_set('Africa/Cairo');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (!$conn) {
    die("Database connection error. Please try again later.");
}

// Handle delete action
if (isset($_POST['delete_user'])) {
    $user_id = (int)$_POST['user_id'];
    
    try {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        
        $_SESSION['message'] = ['type' => 'success', 'text' => 'Client deleted successfully!'];
    } catch (Exception $e) {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'Error deleting client!'];
    } finally {
        header("Location: sysclients.php");
        exit();
    }
}

// Handle lock user action - SIMPLIFIED TO LOCK IMMEDIATELY
if (isset($_POST['lock_user'])) {
    $user_id = (int)$_POST['user_id'];
    
    try {
        if (!empty($_POST['lock_after_period_value']) && !empty($_POST['lock_after_period_unit'])) {
            $period_value = (int)$_POST['lock_after_period_value'];
            $period_unit = $_POST['lock_after_period_unit'];
            
            // Validate the period unit
            $valid_units = ['Minute', 'Hour', 'Day', 'Month', 'Year'];
            if (!in_array($period_unit, $valid_units)) {
                throw new Exception("Invalid time unit specified");
            }
            
            // Calculate lock time based on current Cairo time
            $lock_time = date('Y-m-d H:i:s', strtotime("+$period_value " . strtolower($period_unit)));
            
            // LOCK USER IMMEDIATELY (no waiting)
            $stmt = $conn->prepare("UPDATE users SET locked = 'Yes', locked_on = ? WHERE id = ?");
            $stmt->bind_param("si", $lock_time, $user_id);
            $stmt->execute();
            
            $_SESSION['message'] = [
                'type' => 'success', 
                'text' => 'User has been locked until manually unlocked! Scheduled lock time: '.date('M j, Y g:i A', strtotime($lock_time))
            ];
        } else {
            throw new Exception("No lock parameters provided");
        }
    } catch (Exception $e) {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'Error locking user!'];
    } finally {
        header("Location: sysclients.php");
        exit();
    }
}

// Handle unlock user action
if (isset($_POST['unlock_user'])) {
    $user_id = (int)$_POST['user_id'];
    
    try {
        $stmt = $conn->prepare("UPDATE users SET locked = 'No', locked_on = NULL WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        
        $_SESSION['message'] = ['type' => 'success', 'text' => 'User unlocked successfully!'];
    } catch (Exception $e) {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'Error unlocking user!'];
    } finally {
        header("Location: sysclients.php");
        exit();
    }
}

// Fetch all clients
$users = [];
try {
    $result = $conn->query("SELECT * FROM users WHERE role = 'client' ORDER BY created_at DESC");
    $users = $result->fetch_all(MYSQLI_ASSOC);
} catch (Exception $e) {
    $_SESSION['message'] = ['type' => 'danger', 'text' => 'Error loading client data!'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Clients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Disable caching to prevent screenshots from being saved -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <!-- Disable right click and text selection -->
    <script>
        document.addEventListener('contextmenu', event => event.preventDefault());
        document.addEventListener('selectstart', event => event.preventDefault());
    </script>
    
    <style>
        /* Add DRM-like protection styles */
        body {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            cursor: default;
        }
        
        /* Add flickering background to make screenshots difficult */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: -1;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            animation: flicker 0.01s infinite alternate;
            opacity: 0.02;
            pointer-events: none;
        }
        
        @keyframes flicker {
            0% { opacity: 0.02; }
            100% { opacity: 0.05; }
        }
        
        /* Add watermark pattern to content */
        .content-protection {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 9999;
            pointer-events: none;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" opacity="0.02"><text x="10" y="20" font-family="Arial" font-size="10" fill="black">%20CONFIDENTIAL%20</text></svg>');
            background-repeat: repeat;
            mix-blend-mode: overlay;
        }
        
        .user-card {
            transition: all 0.3s;
            margin-bottom: 20px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #dee2e6;
            position: relative;
        }
        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .user-avatar {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
        }
        .locked-badge {
            background-color: #dc3545;
            color: white;
        }
        .unlocked-badge {
            background-color: #28a745;
            color: white;
        }
        .pending-lock-badge {
            background-color: #ffc107;
            color: #212529;
        }
        .period-input-group {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        .period-input {
            flex: 1;
            min-width: 60px;
        }
        .period-select {
            width: 120px;
        }
        .lock-info {
            font-size: 0.8rem;
            margin-top: 5px;
        }
        .lock-btn.disabled {
            pointer-events: none;
            opacity: 0.5;
        }
        .btn-locked {
            background-color: #dc3545;
            color: white;
        }
        
        /* Add dynamic noise to images */
        .user-avatar img {
            position: relative;
        }
        .user-avatar img::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" opacity="0.02"><rect width="100" height="100" fill="black"/><circle cx="50" cy="50" r="40" fill="white"/></svg>');
            background-repeat: repeat;
            mix-blend-mode: overlay;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <!-- Add protection overlay -->
    <div class="content-protection"></div>
    
    <div class="container py-5">
        <h1 class="mb-4">System Clients</h1>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?= $_SESSION['message']['type'] ?> alert-dismissible fade show">
                <?= htmlspecialchars($_SESSION['message']['text']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        
        <div class="row">
            <?php foreach ($users as $user): 
                $is_locked = ($user['locked'] === 'Yes');
            ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="user-card h-100">
                        <div class="user-avatar">
                            <?php if (!empty($user['image']) && file_exists($user['image'])): ?>
                                <img src="<?= htmlspecialchars($user['image']) ?>" alt="<?= htmlspecialchars($user['username']) ?>" class="img-fluid">
                            <?php else: ?>
                                <i class="fas fa-user-circle fa-5x text-secondary"></i>
                            <?php endif; ?>
                        </div>
                        <div class="card-body text-center">
                            <h5 class="card-title"><?= htmlspecialchars($user['username']) ?></h5>
                            <p class="card-text">
                                <span class="badge bg-primary"><?= ucfirst($user['role']) ?></span>
                                <span class="badge <?= $user['state'] === 'online' ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= ucfirst($user['state']) ?>
                                </span>
                            </p>
                            
                            <div class="mb-3">
                                <?php if ($is_locked): ?>
                                    <button class="btn btn-locked btn-sm" disabled>
                                        <i class="fas fa-lock"></i> LOCKED
                                    </button>
                                    <?php if (!empty($user['locked_on'])): ?>
                                        <div class="lock-info">
                                            Locked until: <?= date('M j, Y g:i A', strtotime($user['locked_on'])) ?>
                                        </div>
                                    <?php endif; ?>
                                    <form method="POST" class="mt-2">
                                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                        <button type="submit" name="unlock_user" class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-unlock"></i> Unlock Now
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-warning btn-sm lock-btn" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#lockModal"
                                            data-userid="<?= $user['id'] ?>"
                                            data-username="<?= htmlspecialchars($user['username']) ?>">
                                        <i class="fas fa-lock"></i> Lock User
                                    </button>
                                <?php endif; ?>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button class="btn btn-danger delete-btn" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteModal"
                                        data-userid="<?= $user['id'] ?>"
                                        data-username="<?= htmlspecialchars($user['username']) ?>">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Delete user <strong id="deleteUserName"></strong>?</p>
                        <input type="hidden" name="user_id" id="deleteUserId">
                        <input type="hidden" name="delete_user" value="1">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Lock Modal -->
    <div class="modal fade" id="lockModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Lock User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Lock user <strong id="lockUserName"></strong> for:</p>
                        
                        <div class="period-input-group">
                            <input type="number" class="form-control period-input" name="lock_after_period_value" min="1" placeholder="Enter number" required>
                            <select class="form-select period-select" name="lock_after_period_unit" required>
                                <option value="Minute">Minutes</option>
                                <option value="Hour">Hours</option>
                                <option value="Day">Days</option>
                                <option value="Month">Months</option>
                                <option value="Year">Years</option>
                            </select>
                        </div>
                        
                        <input type="hidden" name="user_id" id="lockUserId">
                        <input type="hidden" name="lock_user" value="1">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Lock User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Delete modal handler
            document.getElementById('deleteModal').addEventListener('show.bs.modal', function(e) {
                document.getElementById('deleteUserId').value = e.relatedTarget.dataset.userid;
                document.getElementById('deleteUserName').textContent = e.relatedTarget.dataset.username;
            });
            
            // Lock modal handler
            document.getElementById('lockModal').addEventListener('show.bs.modal', function(e) {
                document.getElementById('lockUserId').value = e.relatedTarget.dataset.userid;
                document.getElementById('lockUserName').textContent = e.relatedTarget.dataset.username;
            });
            
            // Detect screen capture attempts
            document.addEventListener('visibilitychange', function() {
                if (document.hidden) {
                    // Page might be in screenshot preview or user switched tabs
                    alert('Warning: Unauthorized capture attempt detected!');
                    window.location.reload();
                }
            });
            
            // Prevent print screen
            document.addEventListener('keydown', function(e) {
                // Disable Print Screen, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+Shift+C, F12
                if ((e.key === 'PrintScreen') || 
                    (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J' || e.key === 'C')) || 
                    (e.key === 'F12')) {
                    e.preventDefault();
                    alert('Screen capture disabled!');
                    return false;
                }
            });
            
            // Add additional protection against right-click
            document.addEventListener('contextmenu', function(e) {
                e.preventDefault();
                alert('Right-click disabled!');
                return false;
            });
            
            // Add dynamic noise to make OCR difficult
            setInterval(function() {
                const noise = document.createElement('div');
                noise.style.position = 'fixed';
                noise.style.top = '0';
                noise.style.left = '0';
                noise.style.width = '100%';
                noise.style.height = '100%';
                noise.style.zIndex = '99999';
                noise.style.pointerEvents = 'none';
                noise.style.background = 'url("data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'100\' height=\'100\' opacity=\'0.01\'><rect width=\'100\' height=\'100\' fill=\'black\'/><circle cx=\'50\' cy=\'50\' r=\'40\' fill=\'white\'/></svg>")';
                noise.style.backgroundRepeat = 'repeat';
                noise.style.mixBlendMode = 'overlay';
                document.body.appendChild(noise);
                setTimeout(() => noise.remove(), 50);
            }, 1000);
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>