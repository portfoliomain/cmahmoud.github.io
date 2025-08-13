<?php
// Enable errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// DB connection
$conn = new mysqli("127.0.0.1:3306", "u397573888_nutrition", "Eldiary@01154365122", "u397573888_nutrition");

// Check connection
if ($conn->connect_error) {
    die("<div style='color:red;'>❌ DB Connection Failed: " . $conn->connect_error . "</div>");
}

// Handle delete request
if (isset($_POST['delete_saved_plan'])) {
    $planId = (int)$_POST['plan_id'];
    
    $sql = "DELETE FROM saved_plans WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $planId);
    $stmt->execute();
    
    header("Location: saved_plans.php");
    exit();
}

// Fetch all saved plans
$sql = "SELECT sp.*, nt.created_at, nt.day 
        FROM saved_plans sp
        JOIN new_training nt ON sp.original_plan_id = nt.id
        GROUP BY sp.plan_name
        ORDER BY sp.id DESC";
$result = $conn->query($sql);

$savedPlans = [];
while ($row = $result->fetch_assoc()) {
    $savedPlans[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>📋 Saved Gym Plans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .plan-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .plan-header {
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .delete-confirm {
            display: none;
            background-color: #fff3cd;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">📌 Saved Training Plans</h1>
            <a href="new_plans.php" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Back to All Plans
            </a>
        </div>

        <?php if (!empty($savedPlans)): ?>
            <div class="row">
                <?php foreach ($savedPlans as $plan): ?>
                    <div class="col-md-6">
                        <div class="plan-card">
                            <div class="plan-header">
                                <h3><?= htmlspecialchars($plan['plan_name']) ?></h3>
                                <p class="text-muted mb-0">
                                    <small>Saved on: <?= htmlspecialchars($plan['created_at']) ?></small>
                                </p>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="new_plans.php?highlight=<?= urlencode($plan['plan_name']) ?>" 
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye"></i> View Plan
                                </a>
                                
                                <div>
                                    <button class="btn btn-danger btn-sm delete-btn" 
                                            data-plan-id="<?= $plan['id'] ?>">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                    <div class="delete-confirm" id="confirm-<?= $plan['id'] ?>">
                                        <p>Are you sure you want to delete this saved plan?</p>
                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                                            <button type="submit" name="delete_saved_plan" class="btn btn-danger btn-sm">Yes</button>
                                            <button type="button" class="btn btn-secondary btn-sm cancel-delete">No</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                No saved plans found. Save plans from the All Plans page to see them here.
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Delete confirmation logic
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const planId = this.getAttribute('data-plan-id');
                const confirmDiv = document.getElementById('confirm-' + planId);
                
                // Hide all other confirm dialogs first
                document.querySelectorAll('.delete-confirm').forEach(d => {
                    d.style.display = 'none';
                });
                
                // Show this one
                confirmDiv.style.display = 'block';
            });
        });

        // Cancel delete
        document.querySelectorAll('.cancel-delete').forEach(btn => {
            btn.addEventListener('click', function() {
                this.closest('.delete-confirm').style.display = 'none';
            });
        });
    </script>
</body>
</html>