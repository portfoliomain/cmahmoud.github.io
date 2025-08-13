
<?php
// Ensure session starts before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Then include necessary files
include 'db.php';
require_once __DIR__ . '/navbar.php';

?>

<?php
// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Fetch users from the database
$query = "SELECT id, username, image, state FROM users";
$result = mysqli_query($conn, $query);
?>

<br> <br>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Chat</title>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

<link rel="stylesheet" href="css/style.css">



<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <style>
        .user-card {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 15px;
            text-align: center;
            transition: transform 0.2s;
        }
        .user-card:hover {
            transform: scale(1.03);
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .user-image {
            width: 120px;
            height: 50%;        }

            
        .online-status {
            font-weight: bold;
            color: green;
        }
        .offline-status {
            font-weight: bold;
            color: gray;
        }
    </style>
</head>
<body>







    <div class="container">
        <h1 class="text-center my-4">Users</h1>
        <div class="row" id="usersContainer">
            <?php
            // Display each user in a Bootstrap-styled card
            while ($user = mysqli_fetch_assoc($result)) {
                $imagePath = strpos($user['image'], 'images/') === false ? 'images/' . htmlspecialchars($user['image']) : htmlspecialchars($user['image']);
                $username = htmlspecialchars($user['username']);
                $state = htmlspecialchars($user['state']);
                $statusClass = $state === 'online' ? 'online-status' : 'offline-status';
            ?>
            <div class="col-md-3 user-card" id="user-<?php echo $user['id']; ?>">
                <img src="<?php echo $imagePath; ?>" alt="<?php echo $username; ?>" class="user-image mb-3">
                <h5><?php echo $username; ?></h5>
                <p class="<?php echo $statusClass; ?>" id="status-<?php echo $user['id']; ?>"><?php echo ucfirst($state); ?></p>
                <a href="chat_window.php?user_id=<?php echo $user['id']; ?>" class="btn btn-primary">Chat</a>
            </div>
            <?php } ?>
        </div>
    </div>


    <style>
.user-card{height:242.812px; }

    </style>

    <script>
        // Function to fetch online statuses periodically
        function fetchStatuses() {
        fetch('fetch_statuses.php')
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                console.log("Fetched statuses:", data); // Log data for troubleshooting
                if (data.error) {
                    console.error("Error:", data.error);
                    return;
                }

                // Loop through each user status and update it
                data.forEach(user => {
                    const statusElement = document.getElementById(`status-${user.id}`);
                    if (statusElement) {
                        statusElement.className = user.state === 'online' ? 'online-status' : 'offline-status';
                        statusElement.textContent = user.state.charAt(0).toUpperCase() + user.state.slice(1);
                    }
                });
            })
            .catch(error => console.error("Error fetching statuses:", error));
    }

    // Update statuses every 30 seconds
    setInterval(fetchStatuses, 1000);
    // Initial call to fetch statuses on page load
    fetchStatuses();

    // Function to update the user's status to offline on page unload (logout or close)
    function updateLogoutStatus() {
        fetch('update_logout_status.php', { // New script to handle logout status update
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ action: 'logout' })
        }).catch(error => console.error("Error logging out:", error));
    }

    // Call updateLogoutStatus on window close or refresh
    window.addEventListener('beforeunload', updateLogoutStatus);
    </script>
</body>
</html>
