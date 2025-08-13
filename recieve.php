<?php
session_start();
include 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Fetch the user ID from the URL
if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
} else {
    // Redirect to an error page or show a notification if no ID is provided
    echo "No user ID specified!";
    exit;
}

// Fetch the meal plan details for the given user ID
$query = "SELECT * FROM meal_plans WHERE receiver_id = '$user_id'";
$result = mysqli_query($conn, $query);

// Check if the query returned any result
if ($result && mysqli_num_rows($result) > 0) {
    $plans = mysqli_fetch_all($result, MYSQLI_ASSOC);
} else {
    // If no plans are found for this user, show a notification
    $plans = [];
}

// Display the page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Meal Plans</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">User Meal Plans</h1>

        <?php if (empty($plans)): ?>
            <div class="alert alert-warning text-center">
                No meal plans found for this user.
            </div>
        <?php else: ?>
            <table class="table table-bordered mt-4">
                <thead>
                    <tr>
                        <th>Plan Name</th>
                        <th>Plan Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($plans as $plan): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($plan['name']); ?></td>
                            <td><?php echo htmlspecialchars($plan['plan_data']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
