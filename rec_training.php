<?php
// rec_training.php

session_start();
include 'db.php';

if ($_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Fetch the data from the query string
$data = isset($_GET['data']) ? json_decode($_GET['data'], true) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <title>Training Data</title>
</head>
<body>
<div class="container mt-5">
    <h2>Training Data</h2>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Day</th>
                <th>Exercise</th>
                <th>Extra</th>
                <th>Details</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($data as $entry): ?>
            <tr>
                <td><?php echo htmlspecialchars($entry['day']); ?></td>
                <td><?php echo htmlspecialchars($entry['exercise']); ?></td>
                <td><?php echo htmlspecialchars($entry['extra']); ?></td>
                <td>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Exercise</th>
                                <th>Image</th>
                                <th>Video</th>
                                <th>Input Data</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($entry['data'] as $exercise): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($exercise['exercise']); ?></td>
                                <td><img src="<?php echo htmlspecialchars($exercise['image']); ?>" alt="Exercise Image" style="width: 50px; height: auto;"></td>
                                <td><a href="<?php echo htmlspecialchars($exercise['video']); ?>" target="_blank">Video</a></td>
                                <td>
                                    <?php foreach ($exercise as $key => $value): ?>
                                        <?php if ($key !== 'exercise' && $key !== 'image' && $key !== 'video'): ?>
                                            <strong><?php echo htmlspecialchars($key); ?>:</strong> <?php echo htmlspecialchars($value); ?><br>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
