<?php
session_start();
include("../includes/db/config.php");

if (!isset($_SESSION['user_id'])) {
    echo 0;
    exit;
}

$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id=$user_id");
$row = mysqli_fetch_assoc($result);
echo $row['total'] ?? 0;
?>