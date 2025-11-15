<?php
session_start();
include("../includes/db/config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../log.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* -------------------- fetch user -------------------- */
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

/* -------------------- fetch cart -------------------- */
$cart_query = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
$cart_query->bind_param("i", $user_id);
$cart_query->execute();
$cart_result = $cart_query->get_result();

$total_amount = 0;
$cart_items = [];

while ($item = $cart_result->fetch_assoc()) {
    $subtotal = ($item['price'] * 0.8) * $item['quantity']; // your 20% discount
    $total_amount += $subtotal;

    $cart_items[] = [
        'product_id' => $item['product_id'],
        'product_name' => $item['product_name'],
        'image' => $item['image'],
        'price' => $item['price'],
        'quantity' => $item['quantity']
    ];
}

/* -------------------- transaction: order, items, stock -------------------- */
try {
    $conn->begin_transaction();

    // Insert into user_orders
    $order_query = $conn->prepare("INSERT INTO user_orders 
        (user_id, user_name, email, phone, address, pincode, total_amount, order_date, payment_status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), 'Pending')");
    $order_query->bind_param("isssssd", $user_id, $user_name, $email, $phone, $address, $pincode, $total_amount);
    $order_query->execute();
    $order_id = $conn->insert_id;

    // Insert items + decrease stock
    $insert_item = $conn->prepare("INSERT INTO order_items 
        (order_id, user_id, product_id, product_name, image, price, quantity, payment_status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')");

    $update_stock = $conn->prepare("UPDATE products 
        SET stock = stock - ?, 
            stock_status = CASE WHEN stock - ? <= 0 THEN 'Out of Stock' ELSE 'On Stock' END
        WHERE product_id = ? AND stock >= ?");

    foreach ($cart_items as $item) {
        $pid = (int) $item['product_id'];
        $qty = (int) $item['quantity'];
        $name = $item['product_name'];
        $img = $item['image'];
        $prc = $item['price'];

        // decrease stock
        $update_stock->bind_param("iiii", $qty, $qty, $pid, $qty);
        $update_stock->execute();

        if ($update_stock->affected_rows !== 1) {
            throw new Exception("Insufficient stock for product : {$pid}");
        }

        // insert order item
        $insert_item->bind_param("iiissdi", $order_id, $user_id, $pid, $name, $img, $prc, $qty);
        $insert_item->execute();
    }

    // Clear user's cart
    $clear_cart = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $clear_cart->bind_param("i", $user_id);
    $clear_cart->execute();

    $conn->commit();

    $_SESSION['order_id'] = $order_id;
    $_SESSION['total_amount'] = $total_amount;

    header("Location: ../payment/payment_method.php");
    exit();

} catch (Throwable $e) {
    $conn->rollback();
    die("Order failed: " . $e->getMessage());
}