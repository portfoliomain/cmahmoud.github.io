<?php
// update_plan.php
require_once 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plan_id = $_POST['plan_id'];
    $plan_name = $_POST['plan_name'];
    $meals = $_POST['meals'];
    $days = $_POST['days'];
    $items = $_POST['items'];
    
    $stmt = $conn->prepare("UPDATE nutrition_plan SET plan_name = ?, meals = ?, days = ?, items = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $plan_name, $meals, $days, $items, $plan_id);
    $stmt->execute();
    
    $_SESSION['message'] = "Plan updated successfully";
    header("Location: plans_list.php");
    exit();
}