<?php
// Enable full error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
include 'db.php';
if (!$conn) {
    die("Database connection failed. Please try again later.");
}

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Plan ID validation
if (!isset($_GET['id'])) {
    die("Error: Plan ID is required");
}

$plan_id = $_GET['id'];
if (!is_numeric($plan_id)) {
    die("Error: Invalid plan ID format");
}

// Fetch plan details
$query = "SELECT *, status FROM meal_plans WHERE id = '$plan_id'";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Database error: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) == 0) {
    die("Error: Meal plan not found");
}

$plan = mysqli_fetch_assoc($result);

// Decode plan data
$plan_items = [];
$total_calories = 0;

if (!empty($plan['plan_data'])) {
    $plan_items = json_decode($plan['plan_data'], true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $plan_items = [];
    } else {
        // Sum all calories without decimals
        foreach ($plan_items as $item) {
            $calories = isset($item['calories']) ? (int) $item['calories'] : 0;
            $total_calories += $calories;
        }
    }
}


// Fetch all clients for the dropdown
$clients_query = "SELECT id, username FROM users WHERE role = 'client'";
$clients_result = mysqli_query($conn, $clients_query);
$clients = [];
if ($clients_result) {
    $clients = mysqli_fetch_all($clients_result, MYSQLI_ASSOC);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['send_plan'])) {
        // Handle sending plan to user
        $receiver_id = $_POST['receiver_id'];
        $update_query = "UPDATE meal_plans SET receiver_id = '$receiver_id' WHERE id = '$plan_id'";
        if (mysqli_query($conn, $update_query)) {
            $success_message = "Plan successfully sent to user!";
        } else {
            $error_message = "Error sending plan: " . mysqli_error($conn);
        }
    } else {
        // Handle plan items update
        $updated_items = [];
        if (isset($_POST['items']) && is_array($_POST['items'])) {
            foreach ($_POST['items'] as $index => $item) {
                $updated_item = [
                    'name' => isset($item['name']) ? mysqli_real_escape_string($conn, $item['name']) : '',
                    'day' => isset($item['day']) ? mysqli_real_escape_string($conn, $item['day']) : '',
                    'time' => isset($item['time']) ? mysqli_real_escape_string($conn, $item['time']) : '',
                    'image_url' => isset($item['image_url']) ? mysqli_real_escape_string($conn, $item['image_url']) : '',
                    'weight' => isset($item['weight']) ? mysqli_real_escape_string($conn, $item['weight']) : '',
                    'quantity' => isset($item['quantity']) ? mysqli_real_escape_string($conn, $item['quantity']) : '',
                    'calories' => isset($item['calories']) ? mysqli_real_escape_string($conn, $item['calories']) : ''
                ];
                $updated_items[] = $updated_item;
            }
        }

        $updated_plan_data = json_encode($updated_items);
        $update_query = "UPDATE meal_plans SET plan_data = '" . mysqli_real_escape_string($conn, $updated_plan_data) . "' WHERE id = '$plan_id'";
        mysqli_query($conn, $update_query);
        echo "<script>window.location.href = 'view_plan.php?id=$plan_id';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Plan - <?php echo htmlspecialchars($plan['name']); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        .user-selection {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .user-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
        }
        .send-btn {
            background: #28a745;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            color: white;
            transition: all 0.3s;
        }
        .send-btn:hover {
            background: #218838;
            transform: scale(1.05);
        }
        .alert {
            margin-top: 20px;
        }
        .navbar-nav .dropdown-menu {
            position: absolute;
        }
        .caret {
            display: inline-block !important;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-inverse">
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
                <li ><a href="clients.php">
                    <i class="uil uil-users-alt"></i>
                    <span class="link-name">Clients</span>
                </a></li>
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="uil uil-utensils"></i>
                        Nutrition <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="active"><a href="plan.php">Nutrition Plans</a></li>
                        <li><a href="meal_plan.php">Create New Plan</a></li>
                    </ul>
                </li>
                <li class="dropdown">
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

    <div class="container">
        <h1 class="text-center mb-4"><?php echo htmlspecialchars($plan['name']); ?></h1>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- User Selection Section -->
        <div class="user-selection">
            <h3 class="text-center mb-4">Send Plan to Client</h3>
            <form method="POST" class="text-center">
                <div class="form-group">
                    <select name="receiver_id" class="form-control" required>
                        <option value="">Select a Client</option>
                        <?php foreach ($clients as $client): ?>
                            <option value="<?php echo $client['id']; ?>">
                                <?php echo htmlspecialchars($client['username']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" name="send_plan" class="btn send-btn">
                    <i class="uil uil-paper-plane"></i> Send Plan
                </button>
            </form>
        </div>

        <!-- Plan Editing Section -->
        <form method="POST" action="">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Image</th>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Weight</th>
                        <th>Quantity</th>
                        <th>Calories</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($plan_items)): ?>
                        <?php foreach ($plan_items as $index => $item): ?>
                            <tr>
                                <td>
                                    <input type="text" name="items[<?php echo $index; ?>][name]" class="form-control" 
                                        value="<?php echo htmlspecialchars($item['name'] ?? ''); ?>">
                                </td>
                                <td>
                                    <img src="<?php echo htmlspecialchars($item['image_url'] ?? ''); ?>" width="100">
                                    <input type="hidden" name="items[<?php echo $index; ?>][image_url]" 
                                        value="<?php echo htmlspecialchars($item['image_url'] ?? ''); ?>">
                                </td>
                                <td>
                                    <input type="text" name="items[<?php echo $index; ?>][day]" class="form-control" 
                                        value="<?php echo htmlspecialchars($item['day'] ?? ''); ?>">
                                </td>
                                <td>
                                    <input type="text" name="items[<?php echo $index; ?>][time]" class="form-control" 
                                        value="<?php echo htmlspecialchars($item['time'] ?? ''); ?>">
                                </td>
                                <td>
                                    <input type="text" name="items[<?php echo $index; ?>][weight]" class="form-control" 
                                        value="<?php echo htmlspecialchars($item['weight'] ?? ''); ?>">
                                </td>
                                <td>
                                    <input type="text" name="items[<?php echo $index; ?>][quantity]" class="form-control" 
                                        value="<?php echo htmlspecialchars($item['quantity'] ?? ''); ?>">
                                </td>
                                <td>
                                    <input type="text" name="items[<?php echo $index; ?>][calories]" class="form-control" 
                                        value="<?php echo htmlspecialchars($item['calories'] ?? ''); ?>">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center">No items found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <!-- Total Calories Display -->
<div class="alert alert-info text-center" style="font-size: 18px; font-weight: bold; background-color: #e0f7fa; border: 1px solid #b2ebf2;">
    Total Calories: <?php echo $total_calories; ?>
</div>



            <div class="text-center">
                <button type="submit" class="btn btn-primary">
                    <i class="uil uil-save"></i> Save Changes
                </button>
            </div>
        </form>
    </div>

    <!-- jQuery and Bootstrap JS (must be in this order) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script>
        // Ensure dropdowns work on mobile
        $(document).ready(function() {
            $('.dropdown-toggle').dropdown();
        });
    </script>
</body>
</html>