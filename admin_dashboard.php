<?php
// Ensure session starts before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Then include necessary files
include 'db.php';
?>

<?php

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Fetch admin details
$user_id = $_SESSION['user_id'];
$query = "SELECT username, image, email FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$admin = mysqli_fetch_assoc($result);

// Handle profile updates
if (isset($_POST['save_changes'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $image_name = $admin['image']; // Default to the current image

    // Handle image upload
    if (isset($_FILES['new_image']) && $_FILES['new_image']['error'] == 0) {
        $image_name = $_FILES['new_image']['name']; // Store only the image name
        move_uploaded_file($_FILES['new_image']['tmp_name'], $image_name); // Save directly without 'images/' prefix
    } elseif (isset($_POST['image_from_gallery']) && $_POST['image_from_gallery'] !== '') {
        $selected_image = $_POST['image_from_gallery'];
        // Ensure 'images/' is added only if it's not already there
        $image_name = (strpos($selected_image, 'images/') === 0) ? $selected_image : 'images/' . $selected_image;
    }
        // Update the database
    $update_query = "UPDATE users SET username = '$username', email = '$email', image = '$image_name' WHERE id = '$user_id'";
    mysqli_query($conn, $update_query);

    // Refresh the page to reflect changes
    header("Location: admin_dashboard.php");
    exit;
}

// Handle image deletion
if (isset($_POST['delete_image']) && $_POST['delete_image'] == '1') {
    if (!empty($admin['image']) && file_exists('images/' . $admin['image'])) {
        unlink('images/' . $admin['image']); // Delete the image file
    }

    // Update the database to clear the image name
    $update_query = "UPDATE users SET image = '' WHERE id = '$user_id'";
    mysqli_query($conn, $update_query);

    // Refresh the page to reflect the changes
    header("Location: admin_dashboard.php");
    exit;
}

// Fetch gallery images
$gallery_images = array_diff(scandir('images'), array('.', '..'));
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>webrise</title>

    <link rel="stylesheet" href="css/style.css">

    <!----===== Iconscout CSS ===== -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <title>Admin Dashboard</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Oswald:wght@200..700&display=swap');

        body{  font-family: "Montserrat", sans-serif!important;}
        p{ font-family: "Oswald", sans-serif!important}
        .profile-image {
            max-width: 21%;
            height: auto;
            margin-bottom: 20px;
            border-radius: 12%;
            margin-top: 20px;
            border: 1px solid #dcdcdc;
            padding: 2px;
        }
        .gallery-image {
            max-width: 100%;
            height: auto;
            cursor: pointer;
        }

        .container-fluid {
        margin-top: 20px;
        padding: 15px;
    }
    .card {
        margin-bottom: 20px;
        padding: 20px;
    }
    .card-body {
        margin-bottom: 20px;
    }
    .mt-4 a {
        margin-right: 10px; /* Add space between buttons */
        margin-top: 10px;
    }
    .modal-body .form-group {
        margin-bottom: 15px;
    }
    .modal-footer button {
        margin-right: 10px; /* Add space between modal footer buttons */
    }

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

        #admin_dashboard {}

        .admin_username{text-align:center; color: #135495;
    font-size: 25px;
    margin-bottom: 20px;
    font-weight: 600; }

.admin_email{text-align:center; margin-bottom:37px}
            

.admin_button{padding:15px; font-weight:600}
.modal-title {
    margin: 0;
    line-height: 1.42857143;
    text-align: center;
    font-weight: bold;
    font-size: 19px;}

#chooseFromGallery{margin-bottom:25px}

#admin_dashboard{margin-top:80px}

@media only screen and (max-width: 768px) {
    .modal-dialog {
        width: 654px;}

    }

/* animations */ 

@keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-15px);
            }
            60% {
                transform: translateY(-7px);
            }
        }

        .bounce:hover {
            animation: bounce 2s infinite;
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
  </div>
  <div class="collapse navbar-collapse" id="myNavbar">
    <ul class="nav navbar-nav">
      <li class="active"><a href="admin_dashboard.php">
      <i class="uil uil-user"></i>
      <span class="link-name">Profile</span>
</a>
  </li>



  <li><a href="clients.php">
      <i class="uil uil-users-alt"></i>
      <span class="link-name">Clients</span>
</a>
  </li>

      <li class="dropdown">

        <a class="dropdown-toggle" data-toggle="dropdown" href="#">         <i class="uil uil-utensils"></i>
        Nutrition <span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li><a href="plan.php">Nutrition Plans</a></li>
          <li><a href="meal_plan.php">Create New Plan</a></li>
        </ul>
      </li>


      <li class="dropdown">

<a class="dropdown-toggle" data-toggle="dropdown" href="#">     <i class="uil uil-dumbbell"></i>
Gym Training <span class="caret"></span></a>
<ul class="dropdown-menu">
<li><a href="created_plans.php">Training Plans</a></li>
          <li><a href="gym-.php">Create Training Plan</a></li>
</ul>
</li>



<li><a href="chat.php">
      <i class="uil uil-comments-alt"></i>
      <span class="link-name">Live Chat</span>
</a>
  </li>


  <li class="dropdown">

<a class="dropdown-toggle" data-toggle="dropdown" href="#">     <i class="uil uil-utensils"></i>
Sessions <span class="caret"></span></a>
<ul class="dropdown-menu">
<li><a href="view_sessions.php">View Sessions</a></li>
          <li><a href="sessions.php">Create New Session</a></li>
</ul>
</li>


  <li><a href="logout.php">
      <i class="uil uil-signout"></i>
      <span class="link-name">Logout</span>
</a>
  </li>



  </ul>
  </div>
</div>
</nav>






<div class="col-lg-9 col-md-9 col-sm-9 col-xs-9" id="admin_sec" style="float:right"> 

    <div class="container-fluid profile_container" id="admin_dashboard">
        <h1>Admin Dashboard</h1>
        <div class="card">
            <div class="card-body">
                
                <h5 class="admin_username"><?php echo $admin['username']; ?></h5>
                <p class="admin_email"> <?php echo $admin['email']; ?></p>

<img src="<?php echo (!empty($admin['image']) && file_exists('images/'.$admin['image'])) ? 'images/'.$admin['image'] : 'images/avatar.png'; ?>" alt="Admin Image" class="img-fluid profile-image" id="adminImage">
                <br> <br>
                <!-- Button to Edit Personal Details -->
                <button class="btn btn-warning mt-3 admin_button bounce" data-toggle="modal" data-target="#editDetailsModal">Edit Personal Details</button>
                </div>
        </div>

        <div class="mt-4">
            <a href="meal_plan.php?id=<?php echo $user_id; ?>" class="btn btn-primary admin_button ">Create Plan</a>
            <a href="auto_plan.php?id=<?php echo $user_id; ?>" class="btn btn-info admin_button ">Generate Automatic Plan</a>
            <a href="clients.php?id=<?php echo $user_id; ?>" class="btn btn-warning admin_button ">Clients</a>
        </div>
    </div>

    <!-- Modal for Editing Personal Details -->
    <div class="modal fade" id="editDetailsModal" tabindex="-1" role="dialog" aria-labelledby="editDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editDetailsModalLabel">Edit Personal Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" class="form-control" name="username" value="<?php echo $admin['username']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" name="email" value="<?php echo $admin['email']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="image">Image</label><br>
                            <img src="<?php echo !empty($admin['image']) && strpos($admin['image'], 'images/') === false ? 'images/' . $admin['image'] : ($admin['image'] ?: 'default_image.png'); ?>" alt="Admin Image" class="img-fluid profile-image" id="adminImagePreview">
                            <div class="mt-2">
                                <button type="button" class="btn btn-warning admin_button" id="chooseFromGallery">Choose from Gallery</button>
                                <input type="file" name="new_image" class="mt-2">
                                <input type="hidden" name="image_from_gallery" value="">
                            </div>
                           
                            <div id="gallerySection" class="mt-3" style="display: none;">
    <div class="row">
        <?php foreach ($gallery_images as $image): ?>
            <div class="col-6 col-md-6">
                <img src="images/<?php echo $image; ?>" alt="<?php echo $image; ?>" class="gallery-image" onclick="selectImage('<?php echo $image; ?>')">
            </div>
        <?php endforeach; ?>
    </div>
</div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary admin_button" data-dismiss="modal">Close</button>
                        <button type="submit" name="save_changes" class="btn btn-primary admin_button">Save Changes</button>
                    </div>
                </form>
                
                <!-- Separate form for Deleting the Image -->
                <form method="POST" class="mt-2">
                    <button type="submit" name="delete_image" value="1" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete the image?')" style="margin-top: -126px;">Delete Image</button>
                </form>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>

    <script>
        document.getElementById('chooseFromGallery').addEventListener('click', function() {
            var gallerySection = document.getElementById('gallerySection');
            gallerySection.style.display = gallerySection.style.display === 'none' ? 'block' : 'none';
        });

function selectImage(imageName) {
    document.getElementById('adminImagePreview').src = 'images/' + imageName;
    document.querySelector('input[name="image_from_gallery"]').value = imageName; // Store the selected image name
    document.getElementById('adminImage').src = 'images/' + imageName; // Update main profile image
    document.getElementById('gallerySection').style.display = 'none'; // Hide the gallery
}
    </script>


<style>
#admin_sec{right:7%; margin-top:50px}

@media only screen and (max-width: 850px) {

.profile-image {
    max-width: 77%;}
}


@media only screen and (max-width: 550px) {

h1 {
  font-size: 27px;}
}

#admin_dashboard {
    margin-top: 24px;
}
    
.profile-image{margin:auto;     display: table;}





    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Oswald:wght@400;500;600;700&display=swap');
    
    :root {
        --primary-color: #1a3e72;
        --secondary-color: #e74c3c;
        --dark-color: #0d2b57;
        --light-color: #f8f9fa;
        --accent-color: #3498db;
    }
    
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f5f7fa;
        color: #333;
        line-height: 1.6;
    }
    
    .navbar-inverse {
        background-color: var(--primary-color);
        border: none;
        border-radius: 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .navbar-inverse .navbar-nav > li > a {
        color: white;
        transition: all 0.3s;
    }
    
    .navbar-inverse .navbar-nav > li > a:hover {
        color: var(--secondary-color);
        background-color: transparent;
    }
    
    .navbar-inverse .dropdown-menu {
        background-color: var(--primary-color);
    }
    
    .navbar-inverse .dropdown-menu > li > a {
        color: white;
    }
    
    .navbar-inverse .dropdown-menu > li > a:hover {
        background-color: var(--dark-color);
    }
    
    .profile_container {
        max-width: 900px;
        margin: 20px auto;
        padding: 30px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border-top: 5px solid var(--primary-color);
    }
    
    .profile_container h1 {
        text-align: center;
        color: var(--primary-color);
        font-family: 'Oswald', sans-serif;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 30px;
    }
    
    .admin_username {
        text-align: center;
        color: var(--primary-color);
        font-size: 28px;
        margin-bottom: 15px;
        font-weight: 700;
        font-family: 'Oswald', sans-serif;
    }
    
    .admin_email {
        text-align: center;
        color: #555;
        margin-bottom: 30px;
        font-size: 18px;
    }
    
    .profile-image {
        width: 200px;
        height: 200px;
        object-fit: cover;
        border-radius: 50%;
        margin: 0 auto 25px;
        display: block;
        border: 5px solid var(--primary-color);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }
    
    .profile-image:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    
    .admin_button {
        padding: 12px 25px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        border-radius: 6px;
        transition: all 0.3s;
        margin: 5px;
        border: none;
    }
    
    .btn-primary {
        background-color: var(--primary-color);
    }
    
    .btn-primary:hover {
        background-color: var(--dark-color);
        transform: translateY(-2px);
    }
    
    .btn-warning {
        background-color: var(--secondary-color);
        color: white;
    }
    
    .btn-warning:hover {
        background-color: #c0392b;
        color: white;
        transform: translateY(-2px);
    }
    
    .btn-info {
        background-color: var(--accent-color);
    }
    
    .btn-info:hover {
        background-color: #2980b9;
        transform: translateY(-2px);
    }
    
    .modal-content {
        border-radius: 10px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    .modal-header {
        background-color: var(--primary-color);
        color: white;
        border-radius: 10px 10px 0 0;
    }
    
    .modal-title {
        font-family: 'Oswald', sans-serif;
        font-weight: 600;
    }
    
    .gallery-image {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 5px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: all 0.3s;
        border: 2px solid transparent;
    }
    
    .gallery-image:hover {
        transform: scale(1.05);
        border-color: var(--primary-color);
    }
    
    #gallerySection {
        max-height: 400px;
        overflow-y: auto;
    }
    
    /* Animations */
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
        40% { transform: translateY(-15px); }
        60% { transform: translateY(-7px); }
    }
    
    .bounce:hover {
        animation: bounce 1s;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .profile_container {
            padding: 20px;
        }
        
        .profile-image {
            width: 150px;
            height: 150px;
        }
        
        .admin_username {
            font-size: 24px;
        }
        
        .admin_email {
            font-size: 16px;
        }
    }
    
    @media (max-width: 576px) {
        .profile_container {
            margin-top: 10px;
        }
        
        .admin_button {
            width: 100%;
            margin-bottom: 10px;
        }
    }
    
    #admin_sec {
        transition: all 0.3s;
    }


.navbar-inverse .navbar-nav>.active>a{color:#1a3e72; background-color: white;}
.navbar-inverse .navbar-nav>.active>a:hover{color:#1a3e72; background-color: white;}

.navbar-inverse .navbar-nav > li > a:hover{color:white;}


</style>


<script src="script.js"></script>


</body>
</html>
