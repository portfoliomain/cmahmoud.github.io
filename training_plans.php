<?php
session_start();
include 'db.php';

// Check admin authentication
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}

// Fetch all training plans
$training_query = "SELECT * FROM training_plan ORDER BY created_at DESC";
$training_result = mysqli_query($conn, $training_query);
$training_plans = $training_result ? mysqli_fetch_all($training_result, MYSQLI_ASSOC) : [];

// Fetch all clients
$clients_query = "SELECT id, username FROM users WHERE role = 'client' ORDER BY username";
$clients_result = mysqli_query($conn, $clients_query);
$clients = $clients_result ? mysqli_fetch_all($clients_result, MYSQLI_ASSOC) : [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_plan'])) {
    $plan_id = (int)$_POST['plan_id'];
    $client_id = (int)$_POST['client_id'];
    
    $update_query = "UPDATE training_plan SET client_id = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($stmt, "ii", $client_id, $plan_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $success_message = "Training plan successfully assigned to client!";
    } else {
        $error_message = "Error assigning plan: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Plans Management</title>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <!-- Changed to Bootstrap 3.4.1 to match your navigation style -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .card .panel-heading {
            background-color: #343a40;
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px;
        }
        .table th {
            background-color: #f8f9fa;
        }
        .user-card {
            transition: all 0.3s;
            cursor: pointer;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        .assign-btn {
            background: #28a745;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            color: white;
            transition: all 0.3s;
        }
        .assign-btn:hover {
            background: #218838;
            transform: scale(1.05);
        }
        .exercise-img {
            max-width: 100px;
            border-radius: 5px;
        }
        .video-link {
            color: #007bff;
        }
        .alert {
            margin-top: 20px;
        }
        .navbar-inverse {
            background-color: #222;
            border-color: #080808;
        }
        .navbar-inverse .navbar-nav > .active > a {
            background-color: #333;
        }
        .navbar-inverse .navbar-nav > .dropdown > a .caret {
            border-top-color: #fff;
            border-bottom-color: #fff;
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
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-5">Training Plans Management</h1>
                
                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger"><?php echo $error_message; ?></div>
                <?php endif; ?>

                <div class="panel panel-default card">
                    <div class="panel-heading">
                        <h4 class="mb-0">All Training Plans</h4>
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Day</th>
                                        <th>Exercise</th>
                                        <th>Sets/Reps</th>
                                        <th>Media</th>
                                        <th>Details</th>
                                        <th>Assigned To</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($training_plans as $plan): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($plan['day']); ?></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($plan['exercise_name']); ?></strong><br>
                                                <small class="text-muted"><?php echo htmlspecialchars($plan['extra']); ?></small>
                                            </td>
                                            <td>
                                                <span class="label label-info"><?php echo htmlspecialchars($plan['sets']); ?> sets</span><br>
                                                <span class="label label-primary"><?php echo htmlspecialchars($plan['reps']); ?> reps</span>
                                            </td>
                                            <td>
                                                <?php if (!empty($plan['image'])): ?>
                                                    <img src="<?php echo htmlspecialchars($plan['image']); ?>" class="exercise-img" alt="Exercise image">
                                                <?php endif; ?>
                                                <?php if (!empty($plan['video'])): ?>
                                                    <a href="<?php echo htmlspecialchars($plan['video']); ?>" class="video-link" target="_blank">Video</a>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <small>
                                                    <strong>RPE:</strong> <?php echo htmlspecialchars($plan['rpe']); ?><br>
                                                    <strong>Rest:</strong> <?php echo htmlspecialchars($plan['rest']); ?><br>
                                                    <strong>Technique:</strong> <?php echo substr(htmlspecialchars($plan['technique']), 0, 30) . '...'; ?>
                                                </small>
                                            </td>
                                            <td>
                                                <?php 
                                                    $client_name = "Unassigned";
                                                    foreach ($clients as $client) {
                                                        if ($client['id'] == $plan['client_id']) {
                                                            $client_name = $client['username'];
                                                            break;
                                                        }
                                                    }
                                                    echo $client_name;
                                                ?>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-primary assign-training" 
                                                        data-toggle="modal" 
                                                        data-target="#assignModal"
                                                        data-plan-id="<?php echo $plan['id']; ?>">
                                                    Assign
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Assign Plan Modal -->
    <div class="modal fade" id="assignModal" tabindex="-1" role="dialog" aria-labelledby="assignModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="assignModalLabel">Assign Training Plan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="plan_id" id="assignPlanId" value="">
                        <div class="form-group">
                            <label for="clientSelect">Select Client</label>
                            <select class="form-control" id="clientSelect" name="client_id" required>
                                <option value="">-- Select a Client --</option>
                                <?php foreach ($clients as $client): ?>
                                    <option value="<?php echo $client['id']; ?>">
                                        <?php echo htmlspecialchars($client['username']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" name="assign_plan" class="btn btn-primary assign-btn">
                            <i class="uil uil-paper-plane"></i> Assign Plan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Using Bootstrap 3.4.1 JS to match the navigation style -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.assign-training').click(function() {
                var planId = $(this).data('plan-id');
                $('#assignPlanId').val(planId);
            });
        });
    </script>
</body>
</html>