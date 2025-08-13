<?php
session_start();
include 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Force the URL to have the user ID
if (!isset($_GET['id']) || $_GET['id'] != $user_id) {
    header("Location: users_plan.php?id=" . $user_id);
    exit;
}

// Check if the user has an existing plan in the database
$query = "SELECT * FROM users_plan WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $query);

// If a plan exists, fetch it
if ($result && mysqli_num_rows($result) > 0) {
    $plan = mysqli_fetch_assoc($result);
    $plan_items = json_decode($plan['plan_data'], true); // Existing plan data
} else {
    $plan_items = []; // No plan exists, start with an empty array
}

// Ensure 'state' and 'id' keys are always present and set to defaults if missing
foreach ($plan_items as &$item) {
    if (!isset($item['state'])) {
        $item['state'] = 'pending'; // Default to 'pending' if state is not set
    }
    if (!isset($item['id'])) {
        $item['id'] = $plan['id']; // Assign the correct plan ID
    }
}

// New data (example input)
$new_entries = [
    ["name" => "Arugula", "day" => "Day 2", "time" => "Pre-breakfast", "image_url" => "https://images.unsplash.com/photo-1474600056930-615c3d706456?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8YXJ1Z3VsYSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D"],
    ["name" => "Artichoke", "day" => "Day 1", "time" => "Post-workout", "image_url" => "https://images.unsplash.com/photo-1492015185162-70eff4d54ef5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YXJ0aWNob2tlJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy"]
];

// Update or add new items to the plan
foreach ($new_entries as $new_entry) {
    $found = false;
    foreach ($plan_items as &$item) {
        if ($item['name'] == $new_entry['name']) {
            // Update existing item
            $item['day'] = $new_entry['day'];
            $item['time'] = $new_entry['time'];
            $item['image_url'] = $new_entry['image_url'];
            $found = true;
            break;
        }
    }
    // If not found, add as a new item
    if (!$found) {
        $plan_items[] = $new_entry;
    }
}

// Encode the updated plan data back into JSON
$updated_plan_data = json_encode($plan_items);

// Update the existing plan row in the database (without adding new rows)
$update_query = "UPDATE users_plan SET plan_data = '$updated_plan_data' WHERE user_id = '$user_id'";
mysqli_query($conn, $update_query);

// Update the state if a checkbox is clicked
if (isset($_POST['update_state'])) {
    $item_id = $_POST['item_id'];
    $current_state = $_POST['current_state'];

    // Toggle between 'pending' and 'done'
    $new_state = ($current_state === 'pending') ? 'done' : 'pending';

    // Update the state in the plan data (in memory, not a new row)
    foreach ($plan_items as &$item) {
        if ($item['id'] == $item_id) {
            $item['state'] = $new_state; // Update the state here
            break;
        }
    }

    // Encode the updated plan data back into JSON
    $updated_plan_data = json_encode($plan_items);

    // Update the existing plan row in the database (without adding new rows)
    $update_query = "UPDATE users_plan SET plan_data = '$updated_plan_data' WHERE user_id = '$user_id'";
    mysqli_query($conn, $update_query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Plan</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Your Plan</h1>

        <form method="post" action="users_plan.php?id=<?php echo $user_id; ?>">
            <table class="table table-bordered mt-4">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Image</th>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($plan_items)): ?>
    <?php foreach ($plan_items as $item): ?>
        <tr>
            <td><?php echo htmlspecialchars($item['name']); ?></td>
            <td><img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="Item Image" width="100"></td>
            <td><?php echo htmlspecialchars($item['day']); ?></td>
            <td><?php echo htmlspecialchars($item['time']); ?></td>
            <td>
                <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                
                <!-- Ensure 'state' key exists and assign 'pending' if not set -->
                <input type="hidden" name="current_state" value="<?php echo isset($item['state']) ? htmlspecialchars($item['state']) : 'pending'; ?>">
                
                <!-- Checkbox will reflect the state -->
                <input type="checkbox" name="update_state" 
                       onChange="this.form.submit()" 
                       <?php echo (isset($item['state']) && $item['state'] === 'done') ? 'checked' : ''; ?>>
                <?php echo ucfirst(isset($item['state']) ? $item['state'] : 'pending'); ?>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="5" class="text-center">No items found in this plan.</td>
    </tr>
<?php endif; ?>
                </tbody>
            </table>
        </form>
    </div>
</body>
</html>
