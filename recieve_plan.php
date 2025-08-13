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

// Fetch plan details for user_id 3 in the receiver column
$query = "SELECT * FROM meal_plans WHERE receiver LIKE '%\"user_id\":\"3\"%' AND id = '$plan_id'";
$result = mysqli_query($conn, $query);

// Check if the query returned any result
if ($result && mysqli_num_rows($result) > 0) {
    $plan = mysqli_fetch_assoc($result);
    // Decode the 'plan_data' field
    $plan_items = json_decode($plan['plan_data'], true);
} else {
    // If no plan is found, redirect back or show an error message
    echo "Meal plan not found for user ID 3!";
    exit;
}

// Fetch users for the multi-select
$user_query = "SELECT id, username FROM users";
$user_result = mysqli_query($conn, $user_query);

// Handle form submission for updating the plan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update the plan items from the POST request
    $updated_items = [];
    foreach ($_POST['items'] as $index => $item) {
        $updated_items[] = [
            'name' => mysqli_real_escape_string($conn, $item['name']),
            'day' => mysqli_real_escape_string($conn, $item['day']),
            'time' => mysqli_real_escape_string($conn, $item['time']),
            'image_url' => mysqli_real_escape_string($conn, $item['image_url']),
        ];
    }

    // Encode the updated items back to JSON and update the database
    $updated_plan_data = json_encode($updated_items);
    $update_query = "UPDATE meal_plans SET plan_data = '$updated_plan_data' WHERE id = '$plan_id'";
    mysqli_query($conn, $update_query);

    // Get the selected user from the multi-select list
    if (isset($_POST['send_to_user']) && !empty($_POST['users'])) {
        $selected_user_id = $_POST['users'][0]; // Assuming you send the plan to only one user for now
        
        // Fetch the selected user's details
        $selected_user_query = "SELECT id, username FROM users WHERE id = '$selected_user_id'";
        $selected_user_result = mysqli_query($conn, $selected_user_query);

        if ($selected_user_result && mysqli_num_rows($selected_user_result) > 0) {
            $selected_user = mysqli_fetch_assoc($selected_user_result);
            $receiver_info = json_encode([
                'user_id' => $selected_user['id'],
                'user_name' => $selected_user['username'],
            ]);

            // Update the receiver information in the database
            $receiver_query = "UPDATE meal_plans SET receiver = '$receiver_info' WHERE id = '$plan_id'";
            mysqli_query($conn, $receiver_query);
        }
    }

    // Redirect to the same page to show updated data
    header('Location: view_plan.php?id=' . $plan_id);
    exit;
}

// Handle plan deletion
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    // Delete the plan
    $delete_query = "DELETE FROM meal_plans WHERE id = '$plan_id'";
    mysqli_query($conn, $delete_query);

    // Redirect to the plan list page
    header('Location: plan.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Plan</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <!-- Heading in the center -->
        <h1 class="text-center"><?php echo htmlspecialchars($plan['name']); ?></h1>

        <!-- Plan items displayed in a table -->
        <form method="POST" action="">
            <table class="table table-bordered mt-4">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Image</th>
                        <th>Day</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($plan_items)): ?>
                        <?php foreach ($plan_items as $index => $item): ?>
                            <tr>
                                <td>
                                    <input type="text" name="items[<?php echo $index; ?>][name]" class="form-control" value="<?php echo htmlspecialchars($item['name']); ?>" readonly>
                                </td>
                                <td>
                                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="Item Image" width="100">
                                    <input type="hidden" name="items[<?php echo $index; ?>][image_url]" value="<?php echo htmlspecialchars($item['image_url']); ?>">
                                </td>
                                <td>
                                    <input type="text" name="items[<?php echo $index; ?>][day]" class="form-control" value="<?php echo htmlspecialchars($item['day']); ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" name="items[<?php echo $index; ?>][time]" class="form-control" value="<?php echo htmlspecialchars($item['time']); ?>" readonly>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">No items found in this plan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- Buttons -->
            <div class="text-center mt-4">
                <button type="button" class="btn btn-warning" id="editButton">Edit</button>
                <a href="?id=<?php echo htmlspecialchars($plan_id); ?>&action=delete" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this plan?');">Delete</a>

                <div class="form-group mt-4">
                    <label for="users">Select User to Send Plan</label>
                    <select id="users" name="users[]" class="form-control" multiple>
                        <?php if ($user_result && mysqli_num_rows($user_result) > 0): ?>
                            <?php while ($user = mysqli_fetch_assoc($user_result)): ?>
                                <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['username']); ?></option>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <button type="submit" name="send_to_user" class="btn btn-success">Send Plan</button>
                <button type="submit" class="btn btn-primary d-none" id="saveButton">Save Changes</button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('editButton').addEventListener('click', function() {
            document.querySelectorAll('input').forEach(input => {
                input.removeAttribute('readonly');
            });
            document.getElementById('saveButton').classList.remove('d-none');
        });
    </script>
</body>
</html>
