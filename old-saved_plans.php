<?php
// saved_plans.php
require_once 'db.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch saved plans for current user
$stmt = $conn->prepare("
    SELECT np.* FROM saved_plans sp
    JOIN nutrition_plan np ON sp.plan_id = np.id
    WHERE sp.user_id = ?
    ORDER BY sp.saved_at DESC
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$saved_plans = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Saved Nutrition Plans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .plan-card {
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <h1 class="mb-4">Saved Nutrition Plans</h1>
        
        <div class="row">
            <?php while ($plan = $saved_plans->fetch_assoc()): 
                $meals = json_decode($plan['meals'], true);
                $days = json_decode($plan['days'], true);
                $items = json_decode($plan['items'], true);
            ?>
            <div class="col-md-6">
                <div class="plan-card">
                    <h3><?= htmlspecialchars($plan['plan_name']) ?></h3>
                    <p class="text-muted">Created: <?= $plan['created_at'] ?></p>
                    
                    <h5>Meals</h5>
                    <ul>
                        <?php foreach ($meals as $meal): ?>
                            <li><?= htmlspecialchars($meal) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <h5>Days</h5>
                    <ul>
                        <?php foreach ($days as $day): ?>
                            <li><?= htmlspecialchars($day) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <button class="btn btn-secondary mt-2" onclick="window.print()">Save as PDF</button>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>