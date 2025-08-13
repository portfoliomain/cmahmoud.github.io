<?php
// Ensure session starts before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Then include necessary files
include 'db.php';
?>
<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Redirect to login if not logged in
    exit;
}

// Ensure user ID exists in URL, redirect if not present
if (!isset($_GET['id'])) {
    header('Location: profile.php?id=' . $_SESSION['user_id']);
    exit;
}

$user_id = $_GET['id'];

// Fetch user details
$query = "SELECT * FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);


// Handle profile update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Initialize $image with the current image
    $image = $user['image'];

    // Check if an image is chosen from the gallery
    if (isset($_POST['image_choice'])) {
        $image = $_POST['image_choice']; // Use selected image from gallery
    } elseif (!empty($_FILES['uploaded_image']['name'])) {
        // If user uploads a new image, process the image upload
        $image_name = $_FILES['uploaded_image']['name'];
        $image_tmp_name = $_FILES['uploaded_image']['tmp_name'];
        move_uploaded_file($image_tmp_name, 'images/' . $image_name);
        $image = $image_name; // Update image to the newly uploaded image
    }

    // Update user details in the database
    $query = "UPDATE users SET username = '$username', email = '$email', image = '$image' WHERE id = '$user_id'";
    mysqli_query($conn, $query);

    header('Location: profile.php?id=' . $user_id); // Refresh the page after update
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>

    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

<link rel="stylesheet" href="css/style.css">



<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>



    <style>
        .profile_container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
        .hidden-section {
            display: none;
        }

        .profile_container h1{text-align:center}
        p{font-size: 19px;}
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
    <li class="active"><a href="profile.php">
        
        <i class="uil uil-user"></i>
        <span class="link-name">Profile</span>
</a>
    </li>


    <li ><a href="view_user_plan.php">
        
        <i class="uil uil-utensils"></i>
        <span class="link-name">Nutrition Plans</span>
</a>
    </li>



    <li><a href="uplan.php">
        <i class="uil uil-clipboard-alt"></i>
        <span class="link-name">Training Plans</span>
</a>
    </li>

    <li><a href="auto_plan.php">
        <i class="uil uil-utensils"></i>
        <span class="link-name">Auto Generated Plans</span>
</a>
    </li>



    <li> <a href="show_chat.php">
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






<div class="container profile_container">
    <h1>Profile Information</h1>
    <p><br> <?php echo $user['username']; ?></p>
    <p> <br> <?php echo $user['email']; ?></p>
<p> <br> 
    <?php
    $imageFile = !empty($user['image']) ? $user['image'] : 'avatar.png';
    $imagePath = 'images/' . $imageFile;
    ?>
    <img src="<?php echo $imagePath; ?>" alt="Profile Image" 
         style="width:100px; height:100px; border-radius:50%; object-fit:cover; border:2px solid #eee;">
</p>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="username">Edit Username:</label>
            <input type="text" id="username" name="username" class="form-control" value="<?php echo $user['username']; ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Edit Email:</label>
            <input type="email" id="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
        </div>
        <div class="form-group">
            <label for="image">Change Image:</label>
            <input type="file" name="uploaded_image" class="form-control">
        </div>

        <button type="button" class="btn btn-info" id="chooseFromGalleryBtn">Choose from Gallery</button>

        <div id="gallery" class="hidden-section">
            <h4>Select an Image:</h4>
            <div class="row">
                <?php
                $dir = 'images/';
                $images = scandir($dir);
                foreach ($images as $img) {
                    if ($img !== '.' && $img !== '..') {
                        // Only add images/ if it doesn't already exist in the image path
                        $image_path = strpos($img, 'images/') === false ? 'images/' . $img : $img;
                        echo '
                        <div class="col-xs-4">
                            <img src="' . $image_path . '" alt="' . $img . '" style="width:100%;" class="img-thumbnail">
                            <input type="radio" name="image_choice" value="' . $img . '"> Select
                        </div>';
                    }
                }
                ?>
            </div>
        </div>

    <br> <br>        <br>
        <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
    </form>

    <hr>

    <!-- Nutrition Information Section -->
    <div>
        <h2>Nutrition and Plans</h2>
        <p>Nutrition is essential for maintaining a healthy lifestyle. Having a well-balanced nutrition plan can significantly improve your health and fitness levels. At our site, you can explore various plans that are designed to meet your specific dietary needs.</p>
        <div class="text-center">
            <a href="view_user_plan.php?id=<?php echo $user_id; ?>" class="btn btn-success">View Plans</a>
            <a href="auto_plan.php?id=<?php echo $user_id; ?>" class="btn btn-warning">Create Your Own Plan</a>
        </div>
    </div>
</div>

<script>
    // Toggle gallery visibility
    document.getElementById('chooseFromGalleryBtn').addEventListener('click', function() {
        document.getElementById('gallery').classList.toggle('hidden-section');
    });

    // Debugging Bootstrap Dropdown Issue
    $(document).ready(function() {
        $('.dropdown-toggle').dropdown(); // Reinitialize Bootstrap dropdown
        console.log('Bootstrap dropdown initialized.');

        // Close dropdown on item click
        $('.dropdown-menu li a').click(function() {
            $('.dropdown-menu').parent().removeClass('open');
        });
    });
    
    
    </script>

<br><br>




<style>
    .profile_container p{text-align:center; font-weight:bold}
</style>


</body>
</html>
