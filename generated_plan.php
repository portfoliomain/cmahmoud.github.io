<?php
session_start();
include 'db.php';
include 'header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch the generated plans for the logged-in user
$sql = "SELECT * FROM generated_plans WHERE user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$plans = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Generated Plans</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.6.0/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h1 class="text-center my-4">Your Generated Plans</h1>

    <?php if ($plans): ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Weight (kg)</th>
                    <th>Height (cm)</th>
                    <th>Gender</th>
                    <th>Activity Level</th>
                    <th>Calories</th>
                    <th>Protein (g)</th>
                    <th>Fats (g)</th>
                    <th>Carbs (g)</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($plans as $plan): ?>
                    <tr>
                        <td><?= htmlspecialchars($plan['id']) ?></td>
                        <td><?= htmlspecialchars($plan['name']) ?></td>
                        <td><?= htmlspecialchars($plan['age']) ?></td>
                        <td><?= htmlspecialchars($plan['weight']) ?></td>
                        <td><?= htmlspecialchars($plan['height']) ?></td>
                        <td><?= htmlspecialchars($plan['gender']) ?></td>
                        <td><?= htmlspecialchars($plan['activity_level']) ?></td>
                        <td><?= htmlspecialchars($plan['calories']) ?></td>
                        <td><?= htmlspecialchars($plan['protein']) ?></td>
                        <td><?= htmlspecialchars($plan['fats']) ?></td>
                        <td><?= htmlspecialchars($plan['carbs']) ?></td>
                        <td><?= htmlspecialchars($plan['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">No generated plans found.</p>
    <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
