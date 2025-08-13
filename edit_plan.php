<?php
session_start();
include 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$plan_id = $_GET['id'];

// Fetch the existing plan details
$query = "SELECT * FROM meal_plans WHERE id = '$plan_id'";
$result = mysqli_query($conn, $query);
$plan = mysqli_fetch_assoc($result);

// Decode the 'plan_data' to get the food items
$plan_items = json_decode($plan['plan_data'], true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Plan</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h1>Edit Meal Plan</h1>
        <form id="edit-plan-form" method="POST" action="update_plan.php">
            <input type="hidden" name="plan_id" value="<?php echo $plan['id']; ?>">
            <div class="form-group">
                <label for="plan-name">Plan Name</label>
                <input type="text" name="plan_name" id="plan-name" class="form-control" value="<?php echo htmlspecialchars($plan['name']); ?>" required>
            </div>

            <h3>Food Items</h3>

            <?php if (!empty($plan_items)): ?>
                <?php foreach ($plan_items as $category => $items): ?>
                    <h4><?php echo htmlspecialchars($category); ?></h4>
                    <?php foreach ($items as $item_name => $item): ?>
                        <div class="form-group">
                            <label><?php echo htmlspecialchars($item_name); ?> (Day: <?php echo htmlspecialchars($item['day']); ?>, Time: <?php echo htmlspecialchars($item['time']); ?>)</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="<?php echo $category . '_' . $item_name . '_day'; ?>">Day</label>
                                    <select name="plan[<?php echo $category; ?>][<?php echo $item_name; ?>][day]" id="<?php echo $category . '_' . $item_name . '_day'; ?>" class="form-control">
                                        <?php for ($i = 1; $i <= 10; $i++): ?>
                                            <option value="<?php echo $i; ?>" <?php echo ($item['day'] == $i) ? 'selected' : ''; ?>>Day <?php echo $i; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="<?php echo $category . '_' . $item_name . '_time'; ?>">Time</label>
                                    <select name="plan[<?php echo $category; ?>][<?php echo $item_name; ?>][time]" id="<?php echo $category . '_' . $item_name . '_time'; ?>" class="form-control">
                                        <option value="Pre-breakfast" <?php echo ($item['time'] == 'Pre-breakfast') ? 'selected' : ''; ?>>Pre-breakfast</option>
                                        <option value="Pre-workout" <?php echo ($item['time'] == 'Pre-workout') ? 'selected' : ''; ?>>Pre-workout</option>
                                        <option value="Post-workout" <?php echo ($item['time'] == 'Post-workout') ? 'selected' : ''; ?>>Post-workout</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No items found in this plan.</p>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary mt-3">Update Plan</button>
        </form>
    </div>
</body>
</html>
