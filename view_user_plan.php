<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id']) || $_GET['id'] != $user_id) {
    header("Location: view_user_plan.php?id=$user_id");
    exit;
}

$query = "SELECT * FROM meal_plans WHERE receiver_id = '$user_id'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $plans = mysqli_fetch_all($result, MYSQLI_ASSOC);
} else {
    $plans = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plans</title>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <style>
        @media (min-width: 767px) {
            .table img {
                max-width: 31%;
            }
        }
        @media (max-width: 600px) {
            .table thead {
                display: none;
            }
            .table tbody, .table tr {
                display: block;
                width: 100%;
            }
            .table td {
                display: flex;
                justify-content: space-between;
                padding: 8px;
                border: 1px solid #ddd;
            }
            .table td:before {
                content: attr(data-label);
                font-weight: bold;
                flex: 1;
            }
        }
        .status-updated {
            background-color: #d4edda;
            transition: background-color 1s;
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
                <li><a href="index.php">
                    <i class="uil uil-user"></i>
                    <span class="link-name">Profile</span>
                </a></li>
                <li class="active"><a href="view_user_plan.php">
                    <i class="uil uil-utensils"></i>
                    <span class="link-name">Nutrition Plans</span>
                </a></li>
                <li><a href="uplan.php">
                    <i class="uil uil-clipboard-alt"></i>
                    <span class="link-name">Training Plans</span>
                </a></li>
                <li><a href="auto_plan.php">
                    <i class="uil uil-utensils"></i>
                    <span class="link-name">Auto Generated Plans</span>
                </a></li>
                <li><a href="show_chat.php">
                    <i class="uil uil-comments-alt"></i>
                    <span class="link-name">Live Chat</span>
                </a></li>
                <li><a href="session_details.php">
                    <i class="uil uil-comments-alt"></i>
                    <span class="link-name">Sessions</span>
                </a></li>
                <li><a href="help.php">
                    <i class="uil uil-question-circle"></i>
                    <span class="link-name">Help</span>
                </a></li>
                <li><a href="logout.php">
                    <i class="uil uil-signout"></i>
                    <span class="link-name">Logout</span>
                </a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container mt-5 profile_container">
    <div class="row"> 
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
            <h1 class="text-center">User Meal Plans</h1>

            <?php if (empty($plans)): ?>
                <div class="alert alert-warning text-center">
                    No meal plans found for this user.
                </div>
            <?php else: ?>
                <table class="table table-bordered mt-4">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Image</th>
                            <th>Day</th>
                            <th>Time</th>
                             <th>Calories</th> 

                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($plans as $plan): ?>
                            <?php 
                                $plan_items = json_decode($plan['plan_data'], true); 
                                $item_count = is_array($plan_items) ? count($plan_items) : 0;
                            ?>
                            <?php if ($item_count > 0): ?>
                                <?php foreach ($plan_items as $index => $item): ?>
                        <tr id="row-<?php echo $plan['id'] . '-' . $index; ?>">
    <td><?php echo htmlspecialchars($item['name'] ?? ''); ?></td>
    <td>
        <?php if (!empty($item['image_url'])): ?>
            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" width="100">
        <?php else: ?>
            <span>No Image</span>
        <?php endif; ?>
    </td>
    <td><?php echo htmlspecialchars($item['day'] ?? ''); ?></td>
    <td><?php echo htmlspecialchars($item['time'] ?? ''); ?></td>
    <td><?php echo isset($item['calories']) ? (int) $item['calories'] : 0; ?></td> <!-- New Calories Column -->
    <td>
        <select class="status-select" 
                data-plan-id="<?php echo $plan['id']; ?>" 
                data-item-index="<?php echo $index; ?>">
            <option value="pending" <?php echo (empty($item['status']) || $item['status'] == 'pending' ? 'selected' : ''); ?>>Pending</option>
            <option value="done" <?php echo (!empty($item['status']) && $item['status'] == 'done' ? 'selected' : ''); ?>>Done</option>
        </select>
        <span class="status-message"></span>
    </td>
</tr>

                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">No items found in this plan.</td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                
                
                <?php
    // Total Calories Calculation
    $total_calories = 0;
    foreach ($plans as $plan) {
        $items = json_decode($plan['plan_data'], true);
        if (is_array($items)) {
            foreach ($items as $item) {
                $total_calories += isset($item['calories']) ? (int)$item['calories'] : 0;
            }
        }
    }
?>

<!-- Styled Total Calories Display -->
<div class="alert alert-info text-center" style="font-size: 18px; font-weight: bold; background-color: #e0f7fa; border: 1px solid #b2ebf2;">
    Total Calories: <?php echo $total_calories; ?>
</div>

                
                
                
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.status-select').change(function() {
            var status = $(this).val();
            var planId = $(this).data('plan-id');
            var itemIndex = $(this).data('item-index');
            var $row = $('#row-' + planId + '-' + itemIndex);
            var $message = $(this).siblings('.status-message');
            var $select = $(this);
            
            // Store current value in case we need to revert
            var currentValue = $select.data('current-value') || $select.val();
            $select.data('current-value', currentValue);
            
            $row.addClass('status-updated');
            $message.text('Updating...').show().css('color', 'blue');

            $.ajax({
                url: 'update_status.php',
                type: 'POST',
                dataType: 'json',
                data: { 
                    plan_id: planId,
                    item_index: itemIndex,
                    status: status
                },
                success: function(response) {
                    if (response.success) {
                        $select.data('current-value', status);
                        $message.text('Updated!').css('color', 'green');
                        setTimeout(function() {
                            $row.removeClass('status-updated');
                            $message.fadeOut(1000);
                        }, 1500);
                    } else {
                        $message.text('Error: ' + response.message).css('color', 'red');
                        $select.val(currentValue);
                    }
                },
                error: function() {
                    $message.text('Update failed').css('color', 'red');
                    $select.val(currentValue);
                }
            });
        });
    });
</script>

</body>
</html>