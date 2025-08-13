<?php
session_start();
require_once 'db.php';
require_once __DIR__ . '/navbar.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all plans
$result = $conn->query("SELECT * FROM ftraining");
$plans = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $plans[] = $row;
    }
}

// Fetch all users
$userResult = $conn->query("SELECT * FROM users WHERE role = 'client'");
$users = [];

if ($userResult && $userResult->num_rows > 0) {
    while ($row = $userResult->fetch_assoc()) {
        $users[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Plans</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <style>
        .plan-card {
            margin-bottom: 30px;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
        }
        .exercise-img {
            width: 100%;
            height: auto;
        }
        .quick-action-btn {
            margin-right: 10px;
        }
        .user-avatar {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
        }
        .user-card {
            text-align: center;
            margin-bottom: 20px;
        }
        .send-plan-section {
            display: none;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2>Plans</h2>
    <?php foreach ($plans as $plan): ?>
        <div class="plan-card">
            <h4><?php echo htmlspecialchars($plan['plan_name']); ?></h4>
            <?php
            $sections = json_decode($plan['sections_json'], true);
            foreach ($sections as $section):
                $exercises = $section['exercises'];
                $i = 0;
                while ($i < count($exercises)):
                    echo '<div class="row">';
                    for ($col = 0; $col < 3 && $i < count($exercises); $col++, $i++) {
                        $exercise = $exercises[$i];
                        echo '<div class="col-md-4">';
                        echo '<h5>' . htmlspecialchars($exercise['name']) . '</h5>';
                        echo '<img src="' . htmlspecialchars($exercise['image']) . '" alt="' . htmlspecialchars($exercise['name']) . '" class="exercise-img">';
                        for ($set = 1; $set <= 4; $set++) {
                            $setKey = 'set' . $set;
                            if (isset($exercise[$setKey])) {
                                echo '<p>Set ' . $set . ' (المجموعة ' . $set . '): ' . htmlspecialchars($exercise[$setKey]['value']) . '</p>';
                            }
                        }
                        echo '<p>Rest (الراحة بين كل مجموعة): ' . htmlspecialchars($exercise['rest']) . '</p>';
                        echo '<p>Technique (التكنيك): ' . htmlspecialchars($exercise['technique']) . '</p>';
                        if (!empty($exercise['videoLink'])) {
                            echo '<a href="' . htmlspecialchars($exercise['videoLink']) . '" class="btn btn-primary" target="_blank">Show Video</a>';
                        }
                        if (!empty($exercise['uploaded_video'])) {
                            echo '<a href="' . htmlspecialchars($exercise['uploaded_video']) . '" class="btn btn-secondary" target="_blank">Custom Video</a>';
                        }
                        echo '</div>';
                        if (isset($exercise['alternatives']) && is_array($exercise['alternatives']) && count($exercise['alternatives']) > 0) {
                            $alt = $exercise['alternatives'][0];
                            echo '<div class="col-md-4">';
                            echo '<h5>' . htmlspecialchars($alt['name']) . '</h5>';
                            echo '<img src="' . htmlspecialchars($alt['image']) . '" alt="' . htmlspecialchars($alt['name']) . '" class="exercise-img">';
                            for ($set = 1; $set <= 4; $set++) {
                                $setKey = 'set' . $set;
                                if (isset($alt[$setKey])) {
                                    echo '<p>Set ' . $set . ' (المجموعة ' . $set . '): ' . htmlspecialchars($alt[$setKey]['value']) . '</p>';
                                }
                            }
                            echo '<p>Rest (الراحة بين كل مجموعة): ' . htmlspecialchars($alt['rest']) . '</p>';
                            echo '<p>Technique (التكنيك): ' . htmlspecialchars($alt['technique']) . '</p>';
                            if (!empty($alt['videoLink'])) {
                                echo '<a href="' . htmlspecialchars($alt['videoLink']) . '" class="btn btn-primary" target="_blank">Show Video</a>';
                            }
                            if (!empty($alt['uploaded_video'])) {
                                echo '<a href="' . htmlspecialchars($alt['uploaded_video']) . '" class="btn btn-secondary" target="_blank">Custom Video</a>';
                            }
                            echo '</div>';
                        }
                    }
                    echo '</div>';
                endwhile;
            endforeach;
            ?>
            <div class="mt-3">
                <a href="planedit.php?id=<?php echo $plan['id']; ?>" class="btn btn-warning quick-action-btn">Edit Plan</a>
                <form method="POST" action="delete_plan.php" class="d-inline">
                    <input type="hidden" name="delete_plan" value="1">
                    <input type="hidden" name="plan_id" value="<?php echo $plan['id']; ?>">
                    <button type="submit" class="btn btn-danger quick-action-btn" onclick="return confirm('Are you sure you want to delete this plan?')">
                        Delete Plan
                    </button>
                </form>
                <button class="btn btn-info quick-action-btn" onclick="toggleSendPlanSection(<?php echo $plan['id']; ?>)">Send Plan</button>
            </div>
            <div id="send-plan-section-<?php echo $plan['id']; ?>" class="send-plan-section">
                <form method="POST" action="sending_gym_plan.php">
                    <input type="hidden" name="plan_id" value="<?php echo $plan['id']; ?>">
                    <div class="row">
                        <?php foreach ($users as $user): ?>
                            <div class="col-md-3 user-card">
                                <img src="<?php echo htmlspecialchars($user['image'] ?: 'default_avatar.png'); ?>" alt="<?php echo htmlspecialchars($user['username']); ?>" class="user-avatar">
                                <p><?php echo htmlspecialchars($user['username']); ?></p>
                                <input type="checkbox" name="user_ids[]" value="<?php echo $user['id']; ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="submit" class="btn btn-success">Send Plan</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script>
    function toggleSendPlanSection(planId) {
        var section = document.getElementById('send-plan-section-' + planId);
        if (section.style.display === 'none' || section.style.display === '') {
            section.style.display = 'block';
        } else {
            section.style.display = 'none';
        }
    }
</script>
</body>
</html>
