<?php
session_start();
include 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$plan_id = $_GET['id'];

// Delete the plan
$query = "DELETE FROM meal_plans WHERE id = '$plan_id'";
mysqli_query($conn, $query);

header('Location: plan.php?id=' . $_SESSION['user_id']);
exit;
?>
