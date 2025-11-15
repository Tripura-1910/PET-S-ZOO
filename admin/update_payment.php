<?php
session_start();
include("../includes/db/config.php");

// ensure admin logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../log.php");
    exit();
}

// basic validation
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['order_id']) || empty($_POST['payment_status'])) {
    // bad request -> redirect back
    $back = $_SERVER['HTTP_REFERER'] ?? 'order_details.php';
    header("Location: $back");
    exit();
}

$order_id = intval($_POST['order_id']);
$allowed = ['pending','paid','received'];
$payment_status = trim($_POST['payment_status']);
$lower = strtolower($payment_status);

if (!in_array($lower, $allowed, true)) {
    $back = $_SERVER['HTTP_REFERER'] ?? 'order_details.php';
    header("Location: $back");
    exit();
}

// Normalize status capitalized (optional)
$normalized = ucfirst($lower);

// Update DB
$update = $conn->prepare("UPDATE user_orders SET payment_status = ? WHERE order_id = ?");
if (!$update) {
    // log error if you want
    $back = $_SERVER['HTTP_REFERER'] ?? 'order_details.php';
    header("Location: $back");
    exit();
}
$update->bind_param("si", $normalized, $order_id);
$ok = $update->execute();
$update->close();
$conn->close();

// Redirect back with a simple query param (optional)
$back = $_SERVER['HTTP_REFERER'] ?? 'order_details.php';
if ($ok) {
    // success
    header("Location: ".$back."?msg=payment_updated");
} else {
    header("Location: ".$back."?msg=payment_update_failed");
}
exit();