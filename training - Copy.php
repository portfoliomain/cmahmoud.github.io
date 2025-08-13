<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = isset($_GET['id']) ? intval($_GET['id']) : $_SESSION['user_id']; // Get user ID from URL if available

$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "nutrition";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch the client_id from the URL
$client_id = isset($_GET['client_id']) ? intval($_GET['client_id']) : $user_id; // Default to user_id if client_id not specified

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
    $day = $_POST['day'];
    $exercise = $_POST['exercise'];
    $extra = $_POST['extra'];
    $exercise_name = $_POST['exercise_name'];
    $sets = $_POST['sets'];
    $reps = $_POST['reps'];
    $rpe = $_POST['rpe'];
    $rest = $_POST['rest'];
    $technique = $_POST['technique'];
    
    // Initialize variables for image and video
    $image = '';
    $video = isset($_POST['video']) ? $_POST['video'] : '';

    // Check if an image file was uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/'; // Make sure this directory exists and is writable
        $image = $upload_dir . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    } else {
        // If no new image is uploaded, fetch the existing one from the database
        $existing_query = "SELECT image FROM training_plan WHERE id = '$id' AND client_id = '$client_id'";
        $existing_result = $conn->query($existing_query);
        if ($existing_result->num_rows > 0) {
            $existing_row = $existing_result->fetch_assoc();
            $image = $existing_row['image'];
        }
    }

    // Check if a new video link is provided
    if (!empty($_POST['video'])) {
        $video = $_POST['video'];
    } else {
        // If no new video is provided, fetch the existing one from the database
        $existing_query = "SELECT video FROM training_plan WHERE id = '$id' AND client_id = '$client_id'";
        $existing_result = $conn->query($existing_query);
        if ($existing_result->num_rows > 0) {
            $existing_row = $existing_result->fetch_assoc();
            $video = $existing_row['video'];
        }
    }

    $update_query = "UPDATE training_plan SET 
                        day = '$day', 
                        exercise = '$exercise', 
                        extra = '$extra', 
                        exercise_name = '$exercise_name', 
                        sets = '$sets', 
                        reps = '$reps', 
                        rpe = '$rpe', 
                        rest = '$rest', 
                        technique = '$technique',
                        image = '$image',
                        video = '$video' 
                    WHERE id = '$id' AND client_id = '$client_id'";

    if ($conn->query($update_query) === TRUE) {
        echo "<div class='alert alert-success'>Training plan updated successfully.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error updating training plan: " . $conn->error . "</div>";
    }
}

$user_query = "SELECT id, role FROM users WHERE id = '$user_id'";
$user_result = $conn->query($user_query);

if ($user_result->num_rows === 0) {
    echo "<div class='alert alert-danger'>User not found!</div>";
    exit;
}

$user_data = $user_result->fetch_assoc();
$current_user_id = $user_data['id'];
$user_role = $user_data['role'];

if (!isset($_GET['id'])) {
    header("Location: training.php?id=$current_user_id&client_id=$client_id");
    exit;
}

// Fetch the training plans for the specified client_id
$query = "SELECT * FROM training_plan WHERE client_id = '$client_id'";
$result = $conn->query($query);

if ($result->num_rows === 0) {
    echo "<div class='alert alert-danger'>No training plans found for this user!</div>";
    exit;
}

$training_plans = [];
while ($row = $result->fetch_assoc()) {
    $training_plans[] = $row;
}

$conn->close();
?>



<?php include 'header.php'; ?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Plans</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <style>
                @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&display=swap');

        body{  font-family: "Montserrat", sans-serif!important;}
        p{ font-family: "Oswald", sans-serif!important}

        .training-table { margin-top: 20px; }
        .training-table th, .training-table td { text-align: center; }
        .edit-form { display: none; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center mt-4">Your Training Plans</h1>

        <table class="table table-bordered training-table">
            <thead class="thead-dark">
                <tr>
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
                    <?php if ($user_role === 'admin'): ?>
                        <th>Edit</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($training_plans as $training_plan): ?>
                <tr id="row-<?php echo htmlspecialchars($training_plan['id']); ?>">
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
                    <?php if ($user_role === 'admin'): ?>
                        <td><button class="btn btn-warning edit-button" data-id="<?php echo htmlspecialchars($training_plan['id']); ?>">Edit</button></td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="edit-form" id="edit-form">
            <h2>Edit Training Plan</h2>
            <form id="update-form" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="edit-id">
                <div class="form-group">
                    <label for="edit-day">Day</label>
                    <input type="text" class="form-control" name="day" id="edit-day" required>
                </div>
                <div class="form-group">
                    <label for="edit-exercise">Exercise</label>
                    <input type="text" class="form-control" name="exercise" id="edit-exercise" required>
                </div>
                <div class="form-group">
                    <label for="edit-extra">Extra</label>
                    <input type="text" class="form-control" name="extra" id="edit-extra">
                </div>
                <div class="form-group">
                    <label for="edit-exercise-name">Exercise Name</label>
                    <input type="text" class="form-control" name="exercise_name" id="edit-exercise-name" required>
                </div>
                <div class="form-group">
                    <label for="edit-sets">Sets</label>
                    <input type="number" class="form-control" name="sets" id="edit-sets" required>
                </div>
                <div class="form-group">
                    <label for="edit-reps">Reps</label>
                    <input type="number" class="form-control" name="reps" id="edit-reps" required>
                </div>
                <div class="form-group">
                    <label for="edit-rpe">RPE</label>
                    <input type="number" class="form-control" name="rpe" id="edit-rpe">
                </div>
                <div class="form-group">
                    <label for="edit-rest">Rest</label>
                    <input type="text" class="form-control" name="rest" id="edit-rest">
                </div>
                <div class="form-group">
                    <label for="edit-technique">Technique</label>
                    <textarea class="form-control" name="technique" id="edit-technique"></textarea>
                </div>
                <div class="form-group">
                    <label for="edit-image">Image</label>
                    <input type="file" class="form-control-file" name="image" id="edit-image">
                </div>
                <div class="form-group">
                    <label for="edit-video">Video URL</label>
                    <input type="url" class="form-control" name="video" id="edit-video">
                </div>
                <button type="submit" class="btn btn-primary">Update Plan</button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.edit-button').click(function() {
                var id = $(this).data('id');
                $('#edit-id').val(id);
                $('#edit-form').show();
                var row = $('#row-' + id);
                $('#edit-day').val(row.find('td').eq(0).text());
                $('#edit-exercise').val(row.find('td').eq(1).text());
                $('#edit-extra').val(row.find('td').eq(2).text());
                $('#edit-exercise-name').val(row.find('td').eq(3).text());
                $('#edit-sets').val(row.find('td').eq(4).text());
                $('#edit-reps').val(row.find('td').eq(5).text());
                $('#edit-rpe').val(row.find('td').eq(6).text());
                $('#edit-rest').val(row.find('td').eq(7).text());
                $('#edit-technique').val(row.find('td').eq(8).text().replace(/<br>/g, '\n'));
                $('#edit-video').val(row.find('a').attr('href'));
            });
        });
    </script>
        <?php include 'footer.php'; ?>

</body>
</html>
