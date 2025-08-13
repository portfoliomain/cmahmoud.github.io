<?php
session_start();
include 'db.php';

// Check admin authentication
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}

// Get user ID from URL
if (!isset($_GET['user_id']) || !is_numeric($_GET['user_id'])) {
    header('Location: users_list.php');
    exit;
}

$user_id = (int)$_GET['user_id'];

// Fetch user details
$user_query = "SELECT username, image FROM users WHERE id = ?";
$user_stmt = mysqli_prepare($conn, $user_query);
mysqli_stmt_bind_param($user_stmt, "i", $user_id);
mysqli_stmt_execute($user_stmt);
$user_result = mysqli_stmt_get_result($user_stmt);
$user = mysqli_fetch_assoc($user_result);

if (!$user) {
    header('Location: users_list.php');
    exit;
}

// Fetch training plans for this user
$plans_query = "SELECT * FROM training_plan WHERE client_id = ? ORDER BY day, created_at";
$plans_stmt = mysqli_prepare($conn, $plans_query);
mysqli_stmt_bind_param($plans_stmt, "i", $user_id);
mysqli_stmt_execute($plans_stmt);
$plans_result = mysqli_stmt_get_result($plans_stmt);
$plans = $plans_result ? mysqli_fetch_all($plans_result, MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Plans for <?php echo htmlspecialchars($user['username']); ?></title>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        .user-header {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
        }
        .user-avatar-lg {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 20px;
        }
        .plan-table {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .exercise-img {
            max-width: 100px;
            border-radius: 5px;
        }
        .video-link {
            color: #007bff;
        }
        .completion-badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
        }
        .completed {
            background-color: #d4edda;
            color: #155724;
        }
        .pending {
            background-color: #fff3cd;
            color:  #856404;
        }
        .back-btn {
            margin-bottom: 20px;
        }
        .badge-info {
            background-color: #5bc0de;
        }
        .badge-primary {
            background-color: #337ab7;
        }
        .badge-warning {
            background-color: #f0ad4e;
        }
        .badge-secondary {
            background-color: #777;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-inverse navbar-fixed-top">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>                        
                </button>
            </div>
            <div class="collapse navbar-collapse" id="myNavbar">
                <ul class="nav navbar-nav">
                    <li><a href="admin_dashboard.php">
                        <i class="uil uil-user"></i>
                        <span class="link-name">Profile</span>
                    </a></li>
                    <li><a href="clients.php">
                        <i class="uil uil-users-alt"></i>
                        <span class="link-name">Clients</span>
                    </a></li>
                    <li class="dropdown ">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                            <i class="uil uil-utensils"></i>
                            Nutrition <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="plan.php">Nutrition Plans</a></li>
                            <li><a href="meal_plan.php">Create New Plan</a></li>
                        </ul>
                    </li>
                    <li class="dropdown active">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                            <i class="uil uil-dumbbell"></i>
                            Gym Training <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="users_list.php">Training Plans</a></li>
                            <li><a href="send.php">Create Training Plan</a></li>
                        </ul>
                    </li>
                    <li><a href="chat.php">
                        <i class="uil uil-comments-alt"></i>
                        <span class="link-name">Live Chat</span>
                    </a></li>
                    <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                            <i class="uil uil-utensils"></i>
                            Sessions <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="view_sessions.php">View Sessions</a></li>
                            <li><a href="sessions.php">Create New Session</a></li>
                        </ul>
                    </li>
                    <li><a href="logout.php">
                        <i class="uil uil-signout"></i>
                        <span class="link-name">Logout</span>
                    </a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 70px;">
        <a href="users_list.php" class="btn btn-default back-btn">
            <i class="uil uil-arrow-left"></i> Back to Users
        </a>

        <div class="user-header">
            <div>
                <h2><?php echo htmlspecialchars($user['username']); ?></h2>
                <p class="text-muted">Training Plan Details</p>
            </div>
        </div>

        <?php if (empty($plans)): ?>
            <div class="alert alert-info">
                No training plans found for this user.
            </div>
        <?php else: ?>
            <div class="table-responsive plan-table">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Day</th>
                            <th>Exercise</th>
                            <th>Sets/Reps</th>
                            <th>Intensity</th>
                            <th>Media</th>
                            <th>Completion</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($plans as $plan): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($plan['day']); ?></strong></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($plan['exercise_name']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($plan['extra']); ?></small>
                                </td>
                                <td>
                                    <span class="badge badge-info"><?php echo htmlspecialchars($plan['sets']); ?> sets</span><br>
                                    <span class="badge badge-primary"><?php echo htmlspecialchars($plan['reps']); ?> reps</span>
                                </td>
                                <td>
                                    <span class="badge badge-warning">RPE: <?php echo htmlspecialchars($plan['rpe']); ?></span><br>
                                    <span class="badge badge-secondary">Rest: <?php echo htmlspecialchars($plan['rest']); ?></span>
                                </td>
                                <td>
                                    <?php if (!empty($plan['image'])): ?>
                                        <img src="<?php echo htmlspecialchars($plan['image']); ?>" class="exercise-img" alt="Exercise image"><br>
                                    <?php endif; ?>
                                    <?php if (!empty($plan['video'])): ?>
                                        <a href="<?php echo htmlspecialchars($plan['video']); ?>" class="video-link" target="_blank">Video</a>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                        $completion_status = 'pending';
                                        $completion_text = 'Pending';
                                        if ($plan['sets_done'] > 0 || $plan['reps_done'] > 0) {
                                            $completion_status = 'completed';
                                            $completion_text = 'In Progress';
                                        }
                                        if ($plan['sets_done'] >= $plan['sets'] && $plan['reps_done'] >= $plan['reps']) {
                                            $completion_text = 'Completed';
                                        }
                                    ?>
                                    <span class="completion-badge <?php echo $completion_status; ?>">
                                        <?php echo $completion_text; ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-toggle="modal" data-target="#detailsModal<?php echo $plan['id']; ?>">
                                        <i class="uil uil-eye"></i> View
                                    </button>
                                </td>
                            </tr>

                            <!-- Details Modal -->
                            <div class="modal fade" id="detailsModal<?php echo $plan['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="detailsModalLabel<?php echo $plan['id']; ?>" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="detailsModalLabel<?php echo $plan['id']; ?>">
                                                <?php echo htmlspecialchars($plan['exercise_name']); ?> - <?php echo htmlspecialchars($plan['day']); ?>
                                            </h4>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6>Exercise Details</h6>
                                                    <p><strong>Sets:</strong> <?php echo htmlspecialchars($plan['sets']); ?></p>
                                                    <p><strong>Reps:</strong> <?php echo htmlspecialchars($plan['reps']); ?></p>
                                                    <p><strong>RPE:</strong> <?php echo htmlspecialchars($plan['rpe']); ?></p>
                                                    <p><strong>Rest:</strong> <?php echo htmlspecialchars($plan['rest']); ?></p>
                                                    <p><strong>Notes:</strong> <?php echo htmlspecialchars($plan['extra']); ?></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6>Completion Data</h6>
                                                    <p><strong>Sets Done:</strong> <?php echo htmlspecialchars($plan['sets_done'] ?? '0'); ?></p>
                                                    <p><strong>Reps Done:</strong> <?php echo htmlspecialchars($plan['reps_done'] ?? '0'); ?></p>
                                                    <p><strong>RPE Done:</strong> <?php echo htmlspecialchars($plan['RPE_done'] ?? 'N/A'); ?></p>
                                                    <p><strong>Rest Done:</strong> <?php echo htmlspecialchars($plan['Rest_done'] ?? 'N/A'); ?></p>
                                                    <p><strong>Last Set:</strong> <?php echo htmlspecialchars($plan['last_set'] ?? 'N/A'); ?></p>
                                                </div>
                                            </div>
                                            <div class="mt-3">
                                                <h6>Technique Instructions</h6>
                                                <p><?php echo nl2br(htmlspecialchars($plan['technique'])); ?></p>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>