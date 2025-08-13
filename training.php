<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = isset($_GET['id']) ? intval($_GET['id']) : $_SESSION['user_id'];
$client_id = isset($_GET['client_id']) ? intval($_GET['client_id']) : $user_id;

// Database connection
$servername = "127.0.0.1:3306";
$username = "u397573888_nutrition";
$password = "Eldiary@01154365122";
$dbname = "u397573888_nutrition";

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    // Handle form submissions
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['id'])) {
            $id = $_POST['id'];
            
            // Check user role to determine which fields to update
            $user_query = "SELECT role FROM users WHERE id = ?";
            $stmt = $conn->prepare($user_query);
            $stmt->bind_param("i", $_SESSION['user_id']);
            $stmt->execute();
            $user_result = $stmt->get_result();
            $user_data = $user_result->fetch_assoc();
            $user_role = $user_data['role'];
            $stmt->close();
            
            if ($user_role === 'admin') {
                // Admin can edit Sets, Reps, RPE, Rest, Technique
                $sets = isset($_POST['sets']) ? $_POST['sets'] : null;
                $reps = isset($_POST['reps']) ? $_POST['reps'] : null;
                $rpe = isset($_POST['rpe']) ? $_POST['rpe'] : null;
                $rest = isset($_POST['rest']) ? $_POST['rest'] : null;
                $technique = isset($_POST['technique']) ? $_POST['technique'] : null;
                
                $update_query = "UPDATE training_plan SET 
                    sets = ?,
                    reps = ?,
                    rpe = ?,
                    rest = ?,
                    technique = ?
                WHERE id = ? AND client_id = ?";
                
                $stmt = $conn->prepare($update_query);
                $stmt->bind_param("iidssii", $sets, $reps, $rpe, $rest, $technique, $id, $client_id);
            } else {
                // Regular user can only edit completion data
                $sets_done = isset($_POST['sets_done']) ? $_POST['sets_done'] : null;
                $reps_done = isset($_POST['reps_done']) ? $_POST['reps_done'] : null;
                $RPE_done = isset($_POST['RPE_done']) ? $_POST['RPE_done'] : null;
                $Rest_done = isset($_POST['Rest_done']) ? $_POST['Rest_done'] : null;
                $Technique_done = isset($_POST['Technique_done']) ? $_POST['Technique_done'] : null;
                $last_set = isset($_POST['last_set']) ? $_POST['last_set'] : null;
                
                $update_query = "UPDATE training_plan SET 
                    sets_done = ?,
                    reps_done = ?,
                    RPE_done = ?,
                    Rest_done = ?,
                    Technique_done = ?,
                    last_set = ?
                WHERE id = ? AND client_id = ?";
                
                $stmt = $conn->prepare($update_query);
                $stmt->bind_param("iidsssii", $sets_done, $reps_done, $RPE_done, $Rest_done, $Technique_done, $last_set, $id, $client_id);
            }
            
            if ($stmt->execute()) {
                $_SESSION['success_message'] = "Training data updated successfully.";
            } else {
                throw new Exception("Error updating training data: " . $stmt->error);
            }
            $stmt->close();
            
            header("Location: training.php?id=$user_id&client_id=$client_id");
            exit;
        }
    }

    // Fetch user data
    $user_query = "SELECT id, role FROM users WHERE id = ?";
    $stmt = $conn->prepare($user_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user_result = $stmt->get_result();

    if ($user_result->num_rows === 0) {
        throw new Exception("User not found!");
    }

    $user_data = $user_result->fetch_assoc();
    $current_user_id = $user_data['id'];
    $user_role = $user_data['role'];
    $stmt->close();

    if (!isset($_GET['id'])) {
        header("Location: training.php?id=$current_user_id&client_id=$client_id");
        exit;
    }

    // Fetch training plans
    $query = "SELECT * FROM training_plan WHERE client_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $client_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $training_plans = [];
    while ($row = $result->fetch_assoc()) {
        $training_plans[] = $row;
    }
    $stmt->close();
    
} catch (Exception $e) {
    $_SESSION['error_message'] = "ERROR: " . $e->getMessage();
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}

// Safe htmlspecialchars wrapper that handles null values
function safe_html($value) {
    return $value !== null ? htmlspecialchars($value) : '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Plans</title>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&display=swap');

        body { font-family: "Montserrat", sans-serif!important; }
        p { font-family: "Oswald", sans-serif!important }

        .training-table { margin-top: 20px; }
        .training-table th, .training-table td { text-align: center; vertical-align: middle; }
        #trainingplans_table { padding: 40px }

        .profile_container {
            padding: 62px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            margin: auto;
            max-width: 80%;
        }

        .editable-field {
            position: relative;
        }
        .edit-icon {
            position: absolute;
            right: 5px;
            top: 5px;
            cursor: pointer;
            color: #ffc107;
            display: none;
        }
        .editable-field:hover .edit-icon {
            display: inline-block;
        }
        .edit-input {
            width: 60px;
            display: inline-block;
            margin: 0 5px;
        }
        .technique-edit {
            width: 100%;
        }
        .completion-input {
            width: 80px;
            display: inline-block;
            margin: 5px 0;
        }

        .error-message {
            color: #f44336;
            background-color: #ffebee;
            padding: 15px;
            margin: 15px 0;
            border-radius: 4px;
            border-left: 4px solid #f44336;
        }

        @media (max-width: 900px) {
            .profile_container { max-width: 92% }
        }

        @media (max-width: 800px) {
            .training-table thead { display: none; }
            .training-table tr { 
                display: flex; 
                flex-direction: column; 
                border-bottom: 1px solid #ddd; 
                margin-bottom: 10px; 
                padding: 10px; 
            }
            .training-table td { 
                display: flex; 
                justify-content: unset; 
                padding: 8px 0; 
            }
            .training-table td:nth-child(1)::before { content: "Day"; }
            .training-table td:nth-child(2)::before { content: "Exercise"; }
            .training-table td:nth-child(3)::before { content: "Extra"; }
            .training-table td:nth-child(4)::before { content: "Sets"; }
            .training-table td:nth-child(5)::before { content: "Reps"; }
            .training-table td:nth-child(6)::before { content: "RPE"; }
            .training-table td:nth-child(7)::before { content: "Rest"; }
            .training-table td:nth-child(8)::before { content: "Technique"; }
            .training-table td:nth-child(9)::before { content: "Image"; }
            .training-table td:nth-child(10)::before { content: "Video"; }
            .training-table td:nth-child(11)::before { content: "Completion Data"; }
            
            .training-table td::before {
                font-weight: bold;
                flex-basis: 50%;
            }
            
            .edit-input, .technique-edit, .completion-input {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-inverse">
  <div class="container-fluid">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>                        
      </button>
      <a class="navbar-brand" href="#"></a>
    </div>
    <div class="collapse navbar-collapse" id="myNavbar">
      <ul class="nav navbar-nav">
        <li><a href="profile.php">
            <i class="uil uil-user"></i>
            <span class="link-name">Profile</span>
        </a></li>
        <li><a href="view_user_plan.php">
            <i class="uil uil-utensils"></i>
            <span class="link-name">Nutrition Plans</span>
        </a></li>
        <li class="active"><a href="training.php">
            <i class="uil uil-clipboard-alt"></i>
            <span class="link-name">Training Plans</span>
        </a></li>
        <li><a href="auto_plan.php">
            <i class="uil uil-utensils"></i>
            <span class="link-name">Auto Generated Plans</span>
        </a></li>
        <li><a href="show_chat.php">
            <i class="uil uil-comments-alt"></i>
            <span class="link-name">Live Chat</span>
        </a></li>
        <li><a href="session_details.php">
            <i class="uil uil-comments-alt"></i>
            <span class="link-name">Sessions</span>
        </a></li>
        <li><a href="help.php">
            <i class="uil uil-question-circle"></i>
            <span class="link-name">Help</span>
        </a></li>
        <li><a href="logout.php">
            <i class="uil uil-signout"></i>
            <span class="link-name">Logout</span>
        </a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="fluid-container profile_container" id="trainingplans_table">
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="error-message">
            <?php echo htmlspecialchars($_SESSION['error_message']); unset($_SESSION['error_message']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($_SESSION['success_message']); unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>

    <h1 class="text-center mt-4">Your Training Plans</h1>

    <table class="table table-bordered training-table">
        <thead class="thead-dark">
            <tr>
                <th>Day</th>
                <th>Exercise</th>
                <th>Extra</th>
                <th>Sets</th>
                <th>Reps</th>
                <th>RPE</th>
                <th>Rest</th>
                <th>Technique</th>
                <th>Image</th>
                <th>Video</th>
                <th>Completion Data</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($training_plans as $training_plan): ?>
            <tr id="row-<?php echo safe_html($training_plan['id']); ?>">
                <td><?php echo safe_html($training_plan['day']); ?></td>
                <td><?php echo safe_html($training_plan['exercise']); ?></td>
                <td><?php echo safe_html($training_plan['extra']); ?></td>
                
                <!-- Sets Column -->
                <td class="editable-field">
                    <?php if ($user_role === 'admin'): ?>
                        <form method="post" class="inline-edit-form" data-id="<?php echo safe_html($training_plan['id']); ?>">
                            <input type="hidden" name="id" value="<?php echo safe_html($training_plan['id']); ?>">
                            <span class="edit-icon" onclick="enableEdit(this, 'sets')"><i class="uil uil-edit"></i></span>
                            <span class="field-value"><?php echo safe_html($training_plan['sets']); ?></span>
                            <input type="number" class="form-control edit-input" name="sets" value="<?php echo safe_html($training_plan['sets']); ?>" style="display: none;">
                        </form>
                    <?php else: ?>
                        <?php echo safe_html($training_plan['sets']); ?>
                    <?php endif; ?>
                </td>
                
                <!-- Reps Column -->
                <td class="editable-field">
                    <?php if ($user_role === 'admin'): ?>
                        <form method="post" class="inline-edit-form" data-id="<?php echo safe_html($training_plan['id']); ?>">
                            <input type="hidden" name="id" value="<?php echo safe_html($training_plan['id']); ?>">
                            <span class="edit-icon" onclick="enableEdit(this, 'reps')"><i class="uil uil-edit"></i></span>
                            <span class="field-value"><?php echo safe_html($training_plan['reps']); ?></span>
                            <input type="number" class="form-control edit-input" name="reps" value="<?php echo safe_html($training_plan['reps']); ?>" style="display: none;">
                        </form>
                    <?php else: ?>
                        <?php echo safe_html($training_plan['reps']); ?>
                    <?php endif; ?>
                </td>
                
                <!-- RPE Column -->
                <td class="editable-field">
                    <?php if ($user_role === 'admin'): ?>
                        <form method="post" class="inline-edit-form" data-id="<?php echo safe_html($training_plan['id']); ?>">
                            <input type="hidden" name="id" value="<?php echo safe_html($training_plan['id']); ?>">
                            <span class="edit-icon" onclick="enableEdit(this, 'rpe')"><i class="uil uil-edit"></i></span>
                            <span class="field-value"><?php echo safe_html($training_plan['rpe']); ?></span>
                            <input type="number" step="0.1" class="form-control edit-input" name="rpe" value="<?php echo safe_html($training_plan['rpe']); ?>" style="display: none;">
                        </form>
                    <?php else: ?>
                        <?php echo safe_html($training_plan['rpe']); ?>
                    <?php endif; ?>
                </td>
                
                <!-- Rest Column -->
                <td class="editable-field">
                    <?php if ($user_role === 'admin'): ?>
                        <form method="post" class="inline-edit-form" data-id="<?php echo safe_html($training_plan['id']); ?>">
                            <input type="hidden" name="id" value="<?php echo safe_html($training_plan['id']); ?>">
                            <span class="edit-icon" onclick="enableEdit(this, 'rest')"><i class="uil uil-edit"></i></span>
                            <span class="field-value"><?php echo safe_html($training_plan['rest']); ?></span>
                            <input type="text" class="form-control edit-input" name="rest" value="<?php echo safe_html($training_plan['rest']); ?>" style="display: none;">
                        </form>
                    <?php else: ?>
                        <?php echo safe_html($training_plan['rest']); ?>
                    <?php endif; ?>
                </td>
                
                <!-- Technique Column -->
                <td class="editable-field">
                    <?php if ($user_role === 'admin'): ?>
                        <form method="post" class="inline-edit-form" data-id="<?php echo safe_html($training_plan['id']); ?>">
                            <input type="hidden" name="id" value="<?php echo safe_html($training_plan['id']); ?>">
                            <span class="edit-icon" onclick="enableEdit(this, 'technique')"><i class="uil uil-edit"></i></span>
                            <span class="field-value"><?php echo nl2br(safe_html($training_plan['technique'])); ?></span>
                            <textarea class="form-control technique-edit" name="technique" style="display: none;"><?php echo safe_html($training_plan['technique']); ?></textarea>
                        </form>
                    <?php else: ?>
                        <?php echo nl2br(safe_html($training_plan['technique'])); ?>
                    <?php endif; ?>
                </td>
                
                <!-- Image Column -->
                <td>
                    <?php
                    $imagePath = $training_plan['image'];
                    if (strpos($imagePath, 'gifs') === 0 && strpos($imagePath, 'gifs/') !== 0) {
                        $imagePath = 'gifs/' . substr($imagePath, 4);
                    }
                    if (!preg_match('/^https?:\/\//', $imagePath) && $imagePath[0] !== '/') {
                        $imagePath = '/' . $imagePath;
                    }
                    ?>
                    <img src="<?php echo safe_html($imagePath); ?>" alt="Image" width="100">
                </td>
                
                <!-- Video Column -->
                <td><a href="<?php echo safe_html($training_plan['video']); ?>" target="_blank">Watch Video</a></td>
                
                <!-- Completion Data Column -->
                <td>
                    <form method="post">
                        <input type="hidden" name="id" value="<?php echo safe_html($training_plan['id']); ?>">
                        <div class="form-group">
                            <span class="completion-label">Sets Done</span>
                            <input type="number" class="form-control completion-input" name="sets_done" 
                                value="<?php echo safe_html($training_plan['sets_done'] ?? ''); ?>"
                                <?php echo $user_role === 'admin' ? 'disabled' : ''; ?>>
                        </div>
                        <div class="form-group">
                            <span class="completion-label">Reps Done</span>
                            <input type="number" class="form-control completion-input" name="reps_done" 
                                value="<?php echo safe_html($training_plan['reps_done'] ?? ''); ?>"
                                <?php echo $user_role === 'admin' ? 'disabled' : ''; ?>>
                        </div>
                        <div class="form-group">
                            <span class="completion-label">RPE Done</span>
                            <input type="number" step="0.1" class="form-control completion-input" name="RPE_done" 
                                value="<?php echo safe_html($training_plan['RPE_done'] ?? ''); ?>"
                                <?php echo $user_role === 'admin' ? 'disabled' : ''; ?>>
                        </div>
                        <div class="form-group">
                            <span class="completion-label">Rest Done</span>
                            <input type="text" class="form-control completion-input" name="Rest_done" 
                                value="<?php echo safe_html($training_plan['Rest_done'] ?? ''); ?>"
                                <?php echo $user_role === 'admin' ? 'disabled' : ''; ?>>
                        </div>
                        <div class="form-group">
                            <span class="completion-label">Technique Done</span>
                            <input type="text" class="form-control completion-input" name="Technique_done" 
                                value="<?php echo safe_html($training_plan['Technique_done'] ?? ''); ?>"
                                <?php echo $user_role === 'admin' ? 'disabled' : ''; ?>>
                        </div>
                        <div class="form-group">
                            <span class="completion-label">Last Set</span>
                            <input type="text" class="form-control completion-input" name="last_set" 
                                value="<?php echo safe_html($training_plan['last_set'] ?? ''); ?>"
                                <?php echo $user_role === 'admin' ? 'disabled' : ''; ?>>
                        </div>
                        <?php if ($user_role !== 'admin'): ?>
                            <button type="submit" class="btn btn-primary btn-sm">Save</button>
                        <?php endif; ?>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
function enableEdit(element, fieldName) {
    const td = $(element).closest('td');
    const form = td.find('.inline-edit-form');
    const valueSpan = form.find('.field-value');
    const inputField = form.find('input, textarea');
    
    // Hide the value and show the input field
    valueSpan.hide();
    inputField.show().focus();
    
    // Handle saving when focus is lost
    inputField.off('blur').on('blur', function() {
        const newValue = $(this).val();
        valueSpan.text(newValue);
        inputField.hide();
        valueSpan.show();
        
        // Submit the form
        form.submit();
    });
    
    // Also handle Enter key press
    inputField.off('keypress').on('keypress', function(e) {
        if (e.which === 13) { // Enter key
            const newValue = $(this).val();
            valueSpan.text(newValue);
            inputField.hide();
            valueSpan.show();
            
            // Submit the form
            form.submit();
        }
    });
}

// Submit handler for inline edit forms
$(document).ready(function() {
    $('.inline-edit-form').submit(function(e) {
        e.preventDefault();
        
        const form = $(this);
        const formData = form.serialize();
        
        $.ajax({
            type: "POST",
            url: window.location.href,
            data: formData,
            success: function() {
                window.location.reload();
            },
            error: function(xhr, status, error) {
                alert("Error updating data. Please try again.");
            }
        });
    });
});
</script>
<?php include 'footer.php'; ?>
</body>
</html>