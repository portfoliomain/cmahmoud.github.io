<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: fixed_plans.php");
    exit();
}

$plan_id = intval($_POST['plan_id']);
$plan_name = trim($_POST['plan_name']);
$sections = $_POST['sections'] ?? [];

if (empty($plan_name) || empty($sections)) {
    $_SESSION['error'] = "Plan name and sections cannot be empty";
    header("Location: planedit_fixed.php?id=$plan_id");
    exit();
}

// Process sections data
$processed_sections = [];
foreach ($sections as $section) {
    $processed_section = [
        'day_type' => $section['day_type'] ?? 'training',
        'custom_day' => $section['custom_day'] ?? null,
        'exercises' => []
    ];

    foreach ($section['exercises'] as $exercise) {
        $processed_exercise = [
            'name' => $exercise['name'] ?? '',
            'image' => $exercise['image'] ?? '',
            'set1' => ['value' => $exercise['set1']['value'] ?? ''],
            'set2' => ['value' => $exercise['set2']['value'] ?? ''],
            'set3' => ['value' => $exercise['set3']['value'] ?? ''],
            'set4' => ['value' => $exercise['set4']['value'] ?? ''],
            'rest' => $exercise['rest'] ?? '',
            'technique' => $exercise['technique'] ?? '',
            'videoLink' => $exercise['videoLink'] ?? '',
            'alternatives' => []
        ];

        $processed_section['exercises'][] = $processed_exercise;
    }

    $processed_sections[] = $processed_section;
}

$sections_json = json_encode($processed_sections, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

if ($sections_json === false) {
    $_SESSION['error'] = "Failed to encode plan data";
    header("Location: planedit_fixed.php?id=$plan_id");
    exit();
}

// Update only the ftraining_fixed table
$conn->begin_transaction();

try {
    $stmt = $conn->prepare("UPDATE ftraining_fixed SET plan_name = ?, sections_json = ? WHERE id = ?");
    $stmt->bind_param("ssi", $plan_name, $sections_json, $plan_id);
    $stmt->execute();

    $conn->commit();
    $_SESSION['success'] = "Plan updated successfully in ftraining_fixed table";
    header("Location: fixed_plans.php");
    exit();
} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['error'] = "Failed to update plan: " . $e->getMessage();
    header("Location: planedit_fixed.php?id=$plan_id");
    exit();
}
?>
