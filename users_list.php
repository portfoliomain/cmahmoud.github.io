<?php
session_start();
include 'db.php';

// Check admin authentication
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}

// Fetch all users
$users_query = "SELECT id, username, image, status FROM users ORDER BY username";
$users_result = mysqli_query($conn, $users_query);
$users = $users_result ? mysqli_fetch_all($users_result, MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        .user-table {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-active {
            background-color: #d4edda;
            color: #155724;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-offline {
            background-color: #f8d7da;
            color: #721c24;
        }
        .action-btn {
            padding: 5px 15px;
            border-radius: 4px;
            font-size: 14px;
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
                            <li><a href="exercise.php">Create Training Plan</a></li>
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

<br> <br> <br> <br>
    <div class="container py-5">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-5">User Management</h1>

                <div class="table-responsive user-table">
                    <table class="table table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>#</th>
                                <th>Username</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $index => $user): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td>
                                        <a href="user_training_plans.php?user_id=<?php echo $user['id']; ?>" 
                                           class="btn btn-primary action-btn">
                                            <i class="uil uil-dumbbell"></i> Show Plan
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>