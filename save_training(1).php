<?php
$host = "127.0.0.1:3306"; 
$user = "u397573888_nutrition"; 
$pass = "Eldiary@01154365122"; 
$db = "u397573888_nutrition";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['plan_name']) || !isset($data['plan']) || !isset($data['sections'])) {
  http_response_code(400);
  echo "Invalid data structure.";
  exit;
}

$plan_name = $conn->real_escape_string($data['plan_name']);
$plan = $conn->real_escape_string($data['plan']);
$sections_json = $conn->real_escape_string(json_encode($data['sections']));

$query = "INSERT INTO ftraining (plan_name, plan, sections_json) VALUES ('$plan_name', '$plan', '$sections_json')";

if ($conn->query($query)) {
  echo "Saved successfully";
} else {
  http_response_code(500);
  echo "DB Error: " . $conn->error;
}

$conn->close();
?>