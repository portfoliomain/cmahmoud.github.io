<?php
session_start();
include 'db.php';

// Check if user is owner (afathy.eldiary@gmail.com)
$owner_email = 'afathy.eldiary@gmail.com';
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    header('Location: login.php');
    exit();
}

$user_query = "SELECT email FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

if ($user['email'] !== $owner_email) {
    header('Location: login.php');
    exit();
}

// Handle approval/denial
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $request_id = $_POST['request_id'];
    $action = $_POST['action'];
    
    if ($action === 'approve') {
        // Update request status
        mysqli_query($conn, "UPDATE admin_requests SET status = 'approved' WHERE id = $request_id");
        
        // Update user role and status in users table
        $request_query = "SELECT user_id FROM admin_requests WHERE id = $request_id";
        $request_result = mysqli_query($conn, $request_query);
        $request = mysqli_fetch_assoc($request_result);
        
        mysqli_query($conn, "UPDATE users SET role = 'admin', status = 'active' WHERE id = {$request['user_id']}");
        
        $success = "Request approved successfully";
    } elseif ($action === 'deny') {
        mysqli_query($conn, "UPDATE admin_requests SET status = 'denied' WHERE id = $request_id");
        
        // Update user status to pending
        $request_query = "SELECT user_id FROM admin_requests WHERE id = $request_id";
        $request_result = mysqli_query($conn, $request_query);
        $request = mysqli_fetch_assoc($request_result);
        
        mysqli_query($conn, "UPDATE users SET status = 'pending' WHERE id = {$request['user_id']}");
        
        $success = "Request denied successfully";
    }
}

// Get all pending requests
$requests = mysqli_query($conn, "SELECT * FROM admin_requests WHERE status = 'pending'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Requests Approval</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        .container {
            margin-top: 50px;
        }
        .table {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Admin Requests Approval</h2>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Request Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($request = mysqli_fetch_assoc($requests)): ?>
                <tr>
                    <td><?php echo $request['id']; ?></td>
                    <td><?php echo htmlspecialchars($request['username']); ?></td>
                    <td><?php echo htmlspecialchars($request['email']); ?></td>
                    <td><?php echo $request['request_date']; ?></td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                            <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">Approve</button>
                            <button type="submit" name="action" value="deny" class="btn btn-danger btn-sm">Deny</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>