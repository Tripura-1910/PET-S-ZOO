<?php
include "../includes/db/config.php";

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $_SESSION['user_id'] = $row['user_id'];
    $_SESSION['name'] = $row['name'];
    $_SESSION['role'] = $row['role'];

    // Respond with the role to handle redirection in JS
    echo $row['role']; // "user" or "admin"
} else {
    echo "Invalid email or password.";
}
?>