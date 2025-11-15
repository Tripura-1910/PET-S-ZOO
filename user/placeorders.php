<?php
session_start();
include("../includes/db/config.php");



if (!isset($_SESSION['user_id'])) {
    header("Location: ../log.php");
    exit();
}




$user_id = $_SESSION['user_id'];


// Get user info from users table
$user_query = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$user_query->bind_param("i", $user_id);
$user_query->execute();
$user_result = $user_query->get_result();
$user = $user_result->fetch_assoc();

$user_name = $user['name'];
$email = $user['email'];
$phone = $user['phone'];
$address = $user['address'];
$pincode = $user['pincode'];

// Fetch user's cart items
$cart_query = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
$cart_query->bind_param("i", $user_id);
$cart_query->execute();
$cart_result = $cart_query->get_result();

$total_amount = 0;
$cart_items = [];

while ($item = $cart_result->fetch_assoc()) {
    $product_id = $item['product_id'];
    $subtotal = ($item['price'] * 0.8) * $item['quantity'];
    $total_amount += $subtotal;
    $cart_items[] = [
        'product_name' => $item['product_name'],
        'image' => $item['image'],
        'price' => $item['price'],
        'quantity' => $item['quantity'],
        'total_amount' => $total_amount
    ];
}

// Insert into order_details
$order_query = $conn->prepare("INSERT INTO user_orders (user_id, user_name, email, phone, address, pincode, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?)");
$order_query->bind_param("isssssd", $user_id, $user_name, $email, $phone, $address, $pincode, $total_amount);
$order_query->execute();
$order_id = $conn->insert_id;
// get the last inserted order ID

// Insert each cart item into order_items
foreach ($cart_items as $item) {

    $insert_item = $conn->prepare("INSERT INTO order_items (order_id, user_id,product_id,product_name, image, price, quantity) VALUES (?,?,?, ?, ?, ?, ?)");
    $insert_item->bind_param("iiisssi", $order_id, $user_id, $product_id, $item['product_name'], $item['image'], $item['price'], $item['quantity']);
    $insert_item->execute();
}




// Clear user's cart
$clear_cart = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
$clear_cart->bind_param("i", $user_id);
$clear_cart->execute();

$_SESSION['order_id'] = $order_id;
$_SESSION['total_amount'] = $total_amount;
$product_id = intval($_POST['product_id']);

header("Location: ../payment/payment_method.php");
exit();

?>