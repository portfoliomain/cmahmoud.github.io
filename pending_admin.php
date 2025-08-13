<?php
session_start();
include 'db.php';

// Check if user is pending admin
if (!isset($_SESSION['pending_admin'])) {
    header('Location: login.php');
    exit();
}

// Check if admin request has been processed
$user_id = $_SESSION['user_id'];
$request_query = "SELECT status FROM admin_requests WHERE user_id = $user_id";
$request_result = mysqli_query($conn, $request_query);
$request = mysqli_fetch_assoc($request_result);

if ($request['status'] === 'approved') {
    // Update user status to active
    mysqli_query($conn, "UPDATE users SET status = 'active' WHERE id = $user_id");
    
    // Redirect to admin dashboard
    header('Location: admin_dashboard.php?id='.$user_id);
    exit();
} elseif ($request['status'] === 'denied') {
    // Show denial message and logout
    $denied = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Approval Pending</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Check approval status every 2 seconds
    const checkInterval = setInterval(checkApprovalStatus, 2000);
    
    function checkApprovalStatus() {
        $.ajax({
            url: 'check_approval.php',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'approved') {
                    clearInterval(checkInterval);
                    window.location.href = 'admin_dashboard.php?id=' + response.user_id;
                } else if (response.status === 'denied') {
                    clearInterval(checkInterval);
                    $('.alert-info').replaceWith(
                        '<div class="alert alert-danger">' +
                        '<h4>Your admin request has been denied</h4>' +
                        '<p>The owner has declined your admin access request.</p>' +
                        '<a href="logout.php" class="btn btn-primary">Logout</a>' +
                        '</div>'
                    );
                }
                // Update last checked time
                $('#lastChecked').text('Last checked: ' + new Date().toLocaleTimeString());
            },
            error: function(xhr, status, error) {
                console.error("Error checking status:", error);
                $('#lastChecked').text('Error checking status. Retrying...');
            }
        });
    }
});
</script>

<style>
        .container {
            margin-top: 100px;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (isset($denied)): ?>
            <div class="alert alert-danger">
                <h4>Your admin request has been denied</h4>
                <p>The owner has declined your admin access request. <br> you can contact the owner at afathy.eldiary@gmail.com </p>
                <a href="logout.php" class="btn btn-primary">Logout</a>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <h4>Your admin request is pending approval</h4>
                <p>Please wait for the owner to review and approve your request. This page will automatically refresh every 30 seconds.</p>
                 <p id="lastChecked">Last checked: <?php echo date('H:i:s'); ?></p>
            <br>
            </div>
            <a href="logout.php" class="btn btn-primary">Logout</a>
        <?php endif; ?>
    </div>
</body>
</html>