<?php
include 'db.php';
session_start();

$client_id = $_GET['id'];
$query = "SELECT * FROM clients WHERE id = '$client_id'";
$result = mysqli_query($conn, $query);
$client = mysqli_fetch_assoc($result);
?>

<div>
    <h2>Client Profile</h2>
    <img src="uploads/<?php echo $client['image']; ?>" width="100">
    <p>Name: <?php echo $client['name']; ?></p>
    <p>Joined: <?php echo $client['created_at']; ?></p>
</div>
