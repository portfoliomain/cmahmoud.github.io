<?php
// process_plan.php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plan_name = mysqli_real_escape_string($conn, $_POST['plan_name']);
    $data = json_decode($_POST['selected_items'], true);

    $meals = json_encode($data['meals']);
    $days = json_encode($data['days']);
    $items = json_encode($data['items']);

    $meals = mysqli_real_escape_string($conn, $meals);
    $days = mysqli_real_escape_string($conn, $days);
    $items = mysqli_real_escape_string($conn, $items);

    $sql = "INSERT INTO nutrition_plan (plan_name, meals, days, items) VALUES ('$plan_name', '$meals', '$days', '$items')";

    if (mysqli_query($conn, $sql)) {
        header("Location: plans_list.php?success=1&plan_name=" . urlencode($plan_name));
    } else {
        header("Location: plans_list.php?error=" . urlencode(mysqli_error($conn)));
    }
    exit();
}
?>