<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id']; // Logged-in user ID

$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "nutrition";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all training plans for all users
$plan_query = "SELECT * FROM training_plan";
$plan_result = $conn->query($plan_query);

if ($plan_result->num_rows === 0) {
    echo "<div class='alert alert-danger'>No training plans found!</div>";
    exit;
}

$training_plans = [];
while ($row = $plan_result->fetch_assoc()) {
    $training_plans[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Plans</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .training-table { margin-top: 20px; }
        .training-table th, .training-table td { text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center mt-4">All Training Plans</h1>

        <table class="table table-bordered training-table">
            <thead class="thead-dark">
                <tr>
                    <th>Client ID</th>
                    <th>Day</th>
                    <th>Exercise</th>
                    <th>Extra</th>
                    <th>Exercise Name</th>
                    <th>Sets</th>
                    <th>Reps</th>
                    <th>RPE</th>
                    <th>Rest</th>
                    <th>Technique</th>
                    <th>Image</th>
                    <th>Video</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($training_plans as $training_plan): ?>
                <tr>
                    <td><?php echo htmlspecialchars($training_plan['client_id']); ?></td>
                    <td><?php echo htmlspecialchars($training_plan['day']); ?></td>
                    <td><?php echo htmlspecialchars($training_plan['exercise']); ?></td>
                    <td><?php echo htmlspecialchars($training_plan['extra']); ?></td>
                    <td><?php echo htmlspecialchars($training_plan['exercise_name']); ?></td>
                    <td><?php echo htmlspecialchars($training_plan['sets']); ?></td>
                    <td><?php echo htmlspecialchars($training_plan['reps']); ?></td>
                    <td><?php echo htmlspecialchars($training_plan['rpe']); ?></td>
                    <td><?php echo htmlspecialchars($training_plan['rest']); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($training_plan['technique'])); ?></td>
                    <td><img src="<?php echo htmlspecialchars($training_plan['image']); ?>" alt="Image" width="100"></td>
                    <td><a href="<?php echo htmlspecialchars($training_plan['video']); ?>" target="_blank">Watch Video</a></td>
                    <td>
                        <a href="training.php?id=<?php echo htmlspecialchars($user_id); ?>&client_id=<?php echo htmlspecialchars($training_plan['client_id']); ?>" class="btn btn-primary">View Plan</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
