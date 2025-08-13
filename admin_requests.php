<?php
session_start();
include 'db.php';
require_once __DIR__ . '/navbar.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Handle filter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$where = '';
switch ($filter) {
    case 'pending':
        $where = "WHERE status = 'pending'";
        break;
    case 'approved':
        $where = "WHERE status = 'approved'";
        break;
    case 'denied':
        $where = "WHERE status = 'denied'";
        break;
    default:
        $where = '';
}

// Get all admin requests (ordered by request_date ASC to show newest at bottom)
$requests_query = "SELECT * FROM admin_requests $where ORDER BY request_date ASC";
$requests_result = mysqli_query($conn, $requests_query);
$requests = mysqli_fetch_all($requests_result, MYSQLI_ASSOC);
?>

<br> <br>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Requests Management</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            border: none;
        }
        .card-header {
            background-color: #343a40;
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            border-left: 4px solid #ffc107;
        }
        .status-approved {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        .status-denied {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        .request-item {
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        .request-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .btn-action {
            margin-right: 5px;
            min-width: 80px;
        }
        .badge-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 500;
        }
        .time-ago {
            font-size: 0.85rem;
            color: #6c757d;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 50px;
            margin-bottom: 20px;
            color: #dee2e6;
        }
        .container-main {
            padding: 20px;
        }
        .filter-active {
            font-weight: bold;
            color: #007bff !important;
        }
    </style>
</head>
<body>
    <div class="container-main">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-user-shield mr-2"></i>Admin Requests</h2>
            <div class="btn-group">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown">
                    Filter: <?php echo ucfirst($filter); ?>
                </button>
                <div class="dropdown-menu">
                    <a class="dropdown-item <?php echo $filter === 'all' ? 'filter-active' : ''; ?>" href="?filter=all">All Requests</a>
                    <a class="dropdown-item <?php echo $filter === 'pending' ? 'filter-active' : ''; ?>" href="?filter=pending">Pending</a>
                    <a class="dropdown-item <?php echo $filter === 'approved' ? 'filter-active' : ''; ?>" href="?filter=approved">Approved</a>
                    <a class="dropdown-item <?php echo $filter === 'denied' ? 'filter-active' : ''; ?>" href="?filter=denied">Denied</a>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list mr-2"></i>Requests List</span>
                <span class="badge badge-light"><?php echo count($requests); ?> <?php echo count($requests) === 1 ? 'request' : 'requests'; ?></span>
            </div>
            <div class="card-body">
                <?php if (empty($requests)): ?>
                    <div class="empty-state">
                        <i class="fas fa-user-clock"></i>
                        <h4>No Admin Requests Found</h4>
                        <p>There are currently no admin requests to display.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($requests as $request): ?>
                        <div class="request-item status-<?php echo $request['status']; ?>">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5><?php echo htmlspecialchars($request['username']); ?></h5>
                                    <p class="mb-1">
                                        <i class="fas fa-envelope mr-1"></i> <?php echo htmlspecialchars($request['email']); ?>
                                        <span class="mx-2">|</span>
                                        <i class="fas fa-user mr-1"></i> User ID: <?php echo $request['user_id']; ?>
                                    </p>
                                    <p class="mb-1">
                                        <span class="badge badge-status badge-<?php 
                                            echo $request['status'] === 'approved' ? 'success' : 
                                                 ($request['status'] === 'denied' ? 'danger' : 'warning'); 
                                        ?>">
                                            <?php echo ucfirst($request['status']); ?>
                                        </span>
                                        <span class="mx-2">|</span>
                                        <i class="fas fa-calendar-alt mr-1"></i> <?php echo date('M j, Y g:i A', strtotime($request['request_date'])); ?>
                                        <span class="time-ago">(<?php echo time_ago($request['request_date']); ?>)</span>
                                    </p>
                                </div>
                                <div class="col-md-4 text-right">
                                    <form method="POST" action="process_admin_request.php" class="d-inline">
                                        <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                        <input type="hidden" name="user_id" value="<?php echo $request['user_id']; ?>">
                                        
                                        <?php if ($request['status'] === 'pending'): ?>
                                            <button type="submit" name="action" value="approve" class="btn btn-success btn-action">
                                                <i class="fas fa-check"></i> Approve
                                            </button>
                                            <button type="submit" name="action" value="deny" class="btn btn-danger btn-action">
                                                <i class="fas fa-times"></i> Deny
                                            </button>
                                        <?php endif; ?>
                                        
                                        <button type="button" onclick="confirmDelete(<?php echo $request['id']; ?>)" class="btn btn-outline-dark btn-action">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
    function confirmDelete(requestId) {
        if (confirm('Are you sure you want to delete this request?')) {
            window.location.href = 'delete_admin_req.php?id=' + requestId + '&filter=<?php echo $filter; ?>';
        }
    }
    </script>
</body>
</html>

<?php
// Helper function to display time ago
function time_ago($datetime) {
    $time = strtotime($datetime);
    $time_difference = time() - $time;

    if ($time_difference < 1) { return 'just now'; }
    
    $condition = array(
        12 * 30 * 24 * 60 * 60 => 'year',
        30 * 24 * 60 * 60 => 'month',
        24 * 60 * 60 => 'day',
        60 * 60 => 'hour',
        60 => 'minute',
        1 => 'second'
    );

    foreach ($condition as $secs => $str) {
        $d = $time_difference / $secs;

        if ($d >= 1) {
            $t = round($d);
            return $t . ' ' . $str . ($t > 1 ? 's' : '') . ' ago';
        }
    }
}
?>