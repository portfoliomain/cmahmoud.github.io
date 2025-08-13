<?php
// plans_list.php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle delete action
if (isset($_POST['delete_plan'])) {
    $plan_id = $_POST['plan_id'];
    $stmt = $conn->prepare("DELETE FROM nutrition_plan WHERE id = ?");
    $stmt->bind_param("i", $plan_id);
    $stmt->execute();
    $_SESSION['message'] = "Plan deleted successfully";
    header("Location: plans_list.php");
    exit();
}

// Handle save plan action
if (isset($_POST['save_plan'])) {
    $plan_id = $_POST['plan_id'];
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("INSERT INTO saved_plans (plan_id, user_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $plan_id, $user_id);
    $stmt->execute();
    $_SESSION['message'] = "Plan saved successfully";
    header("Location: plans_list.php");
    exit();
}

// Handle send plan action
if (isset($_POST['send_plan'])) {
    $plan_id = $_POST['plan_id'];
    $recipients = $_POST['recipients'];
    
    foreach ($recipients as $user_id) {
        $stmt = $conn->prepare("INSERT INTO saved_plans (plan_id, user_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $plan_id, $user_id);
        $stmt->execute();
    }
    
    $_SESSION['message'] = "Plan sent to selected users";
    header("Location: plans_list.php");
    exit();
}

// Handle update plan action
if (isset($_POST['update_plan'])) {
    $plan_id = $_POST['plan_id'];
    $plan_name = mysqli_real_escape_string($conn, $_POST['plan_name']);
    
    // Process meals
    $meals = [];
    foreach ($_POST['meals'] as $meal) {
        if (!empty($meal)) {
            $meals[] = mysqli_real_escape_string($conn, $meal);
        }
    }
    
    // Process days
    $days = [];
    foreach ($_POST['days'] as $day) {
        if (!empty($day)) {
            $days[] = mysqli_real_escape_string($conn, $day);
        }
    }
    
    // Process items
    $items = [];
    for ($i = 0; $i < count($_POST['item_name']); $i++) {
        $items[] = [
            'id' => mysqli_real_escape_string($conn, $_POST['item_id'][$i]),
            'name' => mysqli_real_escape_string($conn, $_POST['item_name'][$i]),
            'count' => (int)$_POST['item_count'][$i],
            'quantity' => (int)$_POST['item_quantity'][$i],
            'quantity_type' => mysqli_real_escape_string($conn, $_POST['item_quantity_type'][$i]),
            'calories' => (int)$_POST['item_calories'][$i],
            'image' => mysqli_real_escape_string($conn, $_POST['item_image'][$i] ?? '')
        ];
    }
    
    $stmt = $conn->prepare("UPDATE nutrition_plan SET 
        plan_name = ?, 
        meals = ?, 
        days = ?, 
        items = ? 
        WHERE id = ?");
    $stmt->bind_param("ssssi", 
        $plan_name,
        json_encode($meals),
        json_encode($days),
        json_encode($items),
        $plan_id
    );
    $stmt->execute();
    
    $_SESSION['message'] = "Plan updated successfully";
    header("Location: plans_list.php");
    exit();
}

// Fetch all nutrition plans
$plans = $conn->query("SELECT * FROM nutrition_plan ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Nutrition Plans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .plan-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            background-color: #fff;
        }
        .plan-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .plan-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
        }
        .plan-date {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        .section-title {
            font-size: 1.1rem;
            font-weight: 500;
            color: #34495e;
            margin-top: 15px;
            margin-bottom: 10px;
        }
        .meal-list {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }
        .meal-list li {
            padding: 8px 12px;
            margin-bottom: 5px;
            background-color: #f8f9fa;
            border-radius: 4px;
            display: inline-block;
            margin-right: 8px;
        }
        .item-card {
            background-color: #f8f9fa;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 5px;
            border-left: 4px solid #3498db;
        }
        .item-name {
            font-weight: 500;
            margin-bottom: 5px;
        }
        .item-detail {
            font-size: 0.85rem;
            color: #555;
            margin-bottom: 3px;
        }
        .action-buttons {
            display: flex;
            gap: 8px;
            margin-top: 15px;
        }
        .action-buttons .btn {
            padding: 6px 12px;
            font-size: 0.85rem;
        }
        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 12px;
            margin-top: 10px;
        }
        .meal-input-group, .day-input-group {
            margin-bottom: 10px;
        }
        .item-edit-row {
            background-color: #f8f9fa;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        .alternative-item {
            background-color: #e9ecef;
            padding: 8px;
            margin-top: 5px;
            border-radius: 4px;
            border-left: 3px solid #6c757d;
        }
        .alternative-item .item-name {
            font-size: 0.85rem;
        }
        .alternative-item .item-detail {
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Nutrition Plans</h1>
            <a href="nutrition_plan.php" class="btn btn-primary">Create New Plan</a>
        </div>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $_SESSION['message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <div class="plans-list">
            <?php while ($plan = $plans->fetch_assoc()): 
                $meals = json_decode($plan['meals'], true);
                $days = json_decode($plan['days'], true);
                $items = json_decode($plan['items'], true);
            ?>
            <div class="plan-card">
                <div class="plan-header">
                    <h3 class="plan-title"><?= htmlspecialchars($plan['plan_name']) ?></h3>
                    <span class="plan-date">Created: <?= $plan['created_at'] ?></span>
                </div>
                
                <div class="plan-content">
                    <h6 class="section-title">Meals</h6>
                    <ul class="meal-list">
                        <?php foreach ($meals as $meal): ?>
                            <li><?= htmlspecialchars($meal) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <h6 class="section-title">Days</h6>
                    <ul class="meal-list">
                        <?php foreach ($days as $day): ?>
                            <li><?= htmlspecialchars($day) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <h6 class="section-title">Items</h6>
                    <div class="items-grid">
                        <?php foreach ($items as $item): 
                            // Fetch alternatives for this item
                            $alt_stmt = $conn->prepare("SELECT * FROM custom_items WHERE parent_id = ?");
                            $alt_stmt->bind_param("s", $item['id']);
                            $alt_stmt->execute();
                            $alternatives = $alt_stmt->get_result();
                        ?>
                            <div class="item-card">
                                <div class="item-name"><?= htmlspecialchars($item['name']) ?></div>
                                <?php if (!empty($item['image'])): ?>
                                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="max-width: 100px; max-height: 100px; margin-bottom: 10px;">
                                <?php endif; ?>
                                <div class="item-detail">Calories: <?= $item['calories'] ?> kcal</div>
                                <div class="item-detail">Quantity: <?= $item['quantity'] ?> <?= $item['quantity_type'] ?></div>
                                <div class="item-detail">Count: <?= $item['count'] ?></div>
                                
                                <?php if ($alternatives->num_rows > 0): ?>
                                    <div class="mt-3">
                                        <h6 class="section-title" style="font-size: 0.9rem;">Alternatives:</h6>
                                        <?php while ($alt = $alternatives->fetch_assoc()): ?>
                                            <div class="alternative-item">
                                                <div class="item-name"><?= htmlspecialchars($alt['name']) ?></div>
                                                <?php if (!empty($alt['image'])): ?>
                                                    <img src="<?= htmlspecialchars($alt['image']) ?>" alt="<?= htmlspecialchars($alt['name']) ?>" style="max-width: 80px; max-height: 80px; margin: 5px 0;">
                                                <?php endif; ?>
                                                <div class="item-detail">Calories: <?= $alt['calories'] ?> kcal</div>
                                                <div class="item-detail">Quantity: <?= $alt['quantity'] ?> <?= $alt['quantity_type'] ?></div>
                                                <div class="item-detail">Count: <?= $alt['count'] ?></div>
                                            </div>
                                        <?php endwhile; ?>
                                    </div>
                                <?php endif; 
                                $alt_stmt->close();
                                ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="action-buttons">
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editPlanModal<?= $plan['id'] ?>">
                            Edit
                        </button>
                        
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                            <button type="submit" name="save_plan" class="btn btn-success btn-sm">Save</button>
                        </form>
                        
                        <button class="btn btn-secondary btn-sm" onclick="window.print()">PDF</button>
                        
                        <form method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this plan?');">
                            <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                            <button type="submit" name="delete_plan" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                        
                        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#sendPlanModal<?= $plan['id'] ?>">
                            Send
                        </button>
                    </div>
                </div>
                
                <!-- Edit Plan Modal -->
                <div class="modal fade" id="editPlanModal<?= $plan['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Plan: <?= htmlspecialchars($plan['plan_name']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST">
                                    <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Plan Name</label>
                                        <input type="text" name="plan_name" class="form-control" value="<?= htmlspecialchars($plan['plan_name']) ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Meals</label>
                                        <div id="meals-container">
                                            <?php foreach ($meals as $index => $meal): ?>
                                                <div class="meal-input-group input-group mb-2">
                                                    <input type="text" name="meals[]" class="form-control" value="<?= htmlspecialchars($meal) ?>" required>
                                                    <button type="button" class="btn btn-outline-danger remove-meal">Remove</button>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" id="add-meal">Add Meal</button>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Days</label>
                                        <div id="days-container">
                                            <?php foreach ($days as $index => $day): ?>
                                                <div class="day-input-group input-group mb-2">
                                                    <input type="text" name="days[]" class="form-control" value="<?= htmlspecialchars($day) ?>" required>
                                                    <button type="button" class="btn btn-outline-danger remove-day">Remove</button>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" id="add-day">Add Day</button>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Items</label>
                                        <div id="items-container">
                                            <?php foreach ($items as $index => $item): 
                                                // Fetch alternatives for this item
                                                $alt_stmt = $conn->prepare("SELECT * FROM custom_items WHERE parent_id = ?");
                                                $alt_stmt->bind_param("s", $item['id']);
                                                $alt_stmt->execute();
                                                $alternatives = $alt_stmt->get_result();
                                            ?>
                                                <div class="item-edit-row">
                                                    <input type="hidden" name="item_id[]" value="<?= htmlspecialchars($item['id']) ?>">
                                                    <input type="hidden" name="item_image[]" value="<?= htmlspecialchars($item['image']) ?>">
                                                    
                                                    <div class="row g-3">
                                                        <div class="col-md-4">
                                                            <label class="form-label">Item Name</label>
                                                            <input type="text" name="item_name[]" class="form-control" value="<?= htmlspecialchars($item['name']) ?>" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">Count</label>
                                                            <input type="number" name="item_count[]" class="form-control" value="<?= $item['count'] ?>" min="1" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">Quantity</label>
                                                            <input type="number" name="item_quantity[]" class="form-control" value="<?= $item['quantity'] ?>" min="1" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">Unit</label>
                                                            <select name="item_quantity_type[]" class="form-select" required>
                                                                <option value="grams" <?= $item['quantity_type'] == 'grams' ? 'selected' : '' ?>>grams</option>
                                                                <option value="ml" <?= $item['quantity_type'] == 'ml' ? 'selected' : '' ?>>ml</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">Calories</label>
                                                            <input type="number" name="item_calories[]" class="form-control" value="<?= $item['calories'] ?>" min="0" required>
                                                        </div>
                                                    </div>
                                                    <?php if (!empty($item['image'])): ?>
                                                        <div class="mt-2">
                                                            <img src="<?= htmlspecialchars($item['image']) ?>" alt="Item image" style="max-width: 100px; max-height: 100px;">
                                                        </div>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($alternatives->num_rows > 0): ?>
                                                        <div class="alternatives-section mt-3" style="background-color: #f8f9fa; padding: 10px; border-radius: 5px;">
                                                            <h6 style="font-size: 0.9rem;">Alternatives</h6>
                                                            <?php while ($alt = $alternatives->fetch_assoc()): ?>
                                                                <div class="alternative-item-edit" style="background-color: #e9ecef; padding: 10px; margin: 5px 0; border-radius: 4px;">
                                                                    <input type="hidden" name="alt_item_id[]" value="<?= htmlspecialchars($alt['id']) ?>">
                                                                    <input type="hidden" name="alt_item_parent[]" value="<?= htmlspecialchars($item['id']) ?>">
                                                                    <input type="hidden" name="alt_item_image[]" value="<?= htmlspecialchars($alt['image']) ?>">
                                                                    
                                                                    <div class="row g-3">
                                                                        <div class="col-md-4">
                                                                            <label class="form-label">Name</label>
                                                                            <input type="text" name="alt_item_name[]" class="form-control form-control-sm" value="<?= htmlspecialchars($alt['name']) ?>" required>
                                                                        </div>
                                                                        <div class="col-md-2">
                                                                            <label class="form-label">Count</label>
                                                                            <input type="number" name="alt_item_count[]" class="form-control form-control-sm" value="<?= $alt['count'] ?>" min="1" required>
                                                                        </div>
                                                                        <div class="col-md-2">
                                                                            <label class="form-label">Quantity</label>
                                                                            <input type="number" name="alt_item_quantity[]" class="form-control form-control-sm" value="<?= $alt['quantity'] ?>" min="1" required>
                                                                        </div>
                                                                        <div class="col-md-2">
                                                                            <label class="form-label">Unit</label>
                                                                            <select name="alt_item_quantity_type[]" class="form-select form-select-sm" required>
                                                                                <option value="grams" <?= $alt['quantity_type'] == 'grams' ? 'selected' : '' ?>>grams</option>
                                                                                <option value="ml" <?= $alt['quantity_type'] == 'ml' ? 'selected' : '' ?>>ml</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-2">
                                                                            <label class="form-label">Calories</label>
                                                                            <input type="number" name="alt_item_calories[]" class="form-control form-control-sm" value="<?= $alt['calories'] ?>" min="0" required>
                                                                        </div>
                                                                    </div>
                                                                    <?php if (!empty($alt['image'])): ?>
                                                                        <div class="mt-2">
                                                                            <img src="<?= htmlspecialchars($alt['image']) ?>" alt="Alternative item image" style="max-width: 80px; max-height: 80px;">
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    <button type="button" class="btn btn-sm btn-outline-danger mt-2 remove-alt-item">Remove Alternative</button>
                                                                </div>
                                                            <?php endwhile; ?>
                                                        </div>
                                                    <?php endif; 
                                                    $alt_stmt->close();
                                                    ?>
                                                    <button type="button" class="btn btn-sm btn-outline-danger mt-2 remove-item">Remove Item</button>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" id="add-item">Add Item</button>
                                    </div>
                                    
                                    <button type="submit" name="update_plan" class="btn btn-primary">Update Plan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Send Plan Modal -->
                <div class="modal fade" id="sendPlanModal<?= $plan['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Send Plan: <?= htmlspecialchars($plan['plan_name']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST">
                                    <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Select Users</label>
                                        <select name="recipients[]" class="form-select" multiple>
                                            <?php 
                                            $users = $conn->query("SELECT id, username FROM users WHERE id != " . $_SESSION['user_id']);
                                            while ($user = $users->fetch_assoc()): 
                                            ?>
                                                <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['username']) ?></option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    
                                    <button type="submit" name="send_plan" class="btn btn-primary">Send Plan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script>
        // Add Meal
        document.getElementById('add-meal').addEventListener('click', function() {
            const container = document.getElementById('meals-container');
            const div = document.createElement('div');
            div.className = 'meal-input-group input-group mb-2';
            div.innerHTML = `
                <input type="text" name="meals[]" class="form-control" required>
                <button type="button" class="btn btn-outline-danger remove-meal">Remove</button>
            `;
            container.appendChild(div);
        });

        // Add Day
        document.getElementById('add-day').addEventListener('click', function() {
            const container = document.getElementById('days-container');
            const div = document.createElement('div');
            div.className = 'day-input-group input-group mb-2';
            div.innerHTML = `
                <input type="text" name="days[]" class="form-control" required>
                <button type="button" class="btn btn-outline-danger remove-day">Remove</button>
            `;
            container.appendChild(div);
        });

        // Add Item
        document.getElementById('add-item').addEventListener('click', function() {
            const container = document.getElementById('items-container');
            const div = document.createElement('div');
            div.className = 'item-edit-row';
            div.innerHTML = `
                <input type="hidden" name="item_id[]" value="new-${Date.now()}">
                <input type="hidden" name="item_image[]" value="">
                
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Item Name</label>
                        <input type="text" name="item_name[]" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Count</label>
                        <input type="number" name="item_count[]" class="form-control" value="1" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="item_quantity[]" class="form-control" value="100" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Unit</label>
                        <select name="item_quantity_type[]" class="form-select" required>
                            <option value="grams">grams</option>
                            <option value="ml">ml</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Calories</label>
                        <input type="number" name="item_calories[]" class="form-control" value="0" min="0" required>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger mt-2 remove-item">Remove Item</button>
            `;
            container.appendChild(div);
        });

        // Remove buttons
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-meal')) {
                e.target.closest('.meal-input-group').remove();
            }
            if (e.target.classList.contains('remove-day')) {
                e.target.closest('.day-input-group').remove();
            }
            if (e.target.classList.contains('remove-item')) {
                e.target.closest('.item-edit-row').remove();
            }
            if (e.target.classList.contains('remove-alt-item')) {
                e.target.closest('.alternative-item-edit').remove();
            }
        });
    </script>
</body>
</html>