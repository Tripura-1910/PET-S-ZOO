<?php
session_start();
include("../includes/db/config.php");

// Detect if request expects JSON / is AJAX
$is_ajax = (
    !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
) || (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false);

// Only accept POST for adding to cart
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['add_to_cart'])) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    } else {
        echo "<script>alert('Invalid request'); window.location.href='search.php';</script>";
    }
    exit;
}

// Check login
if (!isset($_SESSION['user_id'])) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Please login']);
    } else {
        echo "<script>alert('Please login'); window.location.href='../log.php';</script>";
    }
    exit;
}

$user_id = intval($_SESSION['user_id']);
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
if ($product_id <= 0) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Invalid product id']);
    } else {
        echo "<script>alert('Invalid product'); window.location.href='search.php';</script>";
    }
    exit;
}

// Fetch product details
$stmt = $conn->prepare("SELECT product_id, product_name, category_id, price, image, stock, stock_status FROM products WHERE product_id = ?");
if (!$stmt) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Database error (prepare)']);
    } else {
        echo "<script>alert('Database error'); window.location.href='search.php';</script>";
    }
    exit;
}
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$product = $result->fetch_assoc()) {
    // product not found
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Product not found']);
    } else {
        echo "<script>alert('Product not found'); window.location.href='search.php';</script>";
    }
    $stmt->close();
    exit;
}

// Check stock
$stock_count = isset($product['stock']) ? intval($product['stock']) : 0;
$stock_status = isset($product['stock_status']) ? strtolower($product['stock_status']) : '';
if ($stock_count <= 0 || $stock_status === 'out of stock') {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Out of stock']);
    } else {
        echo "<script>alert('Out of Stock! Cannot add this product to cart.'); window.location.href='search.php';</script>";
    }
    $stmt->close();
    exit;
}

// Check if already in cart
$check = $conn->prepare("SELECT cart_id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
$check->bind_param("ii", $user_id, $product_id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    // already in cart -> increment quantity by 1
    $update = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
    $update->bind_param("ii", $user_id, $product_id);
    $ok = $update->execute();
    $update->close();

    if ($is_ajax) {
        header('Content-Type: application/json');
        if ($ok) echo json_encode(['status' => 'success', 'message' => 'Quantity updated']);
        else echo json_encode(['status' => 'error', 'message' => 'Failed to update quantity']);
    } else {
        if ($ok) echo "<script>alert('Product quantity updated in cart'); window.location.href='search.php';</script>";
        else echo "<script>alert('Error updating cart'); window.location.href='search.php';</script>";
    }
    $check->close();
    $stmt->close();
    exit;
}
$check->close();

// Insert new cart item
$insert = $conn->prepare(
    "INSERT INTO cart (user_id, product_id, product_name, category_id, price, quantity, image) VALUES (?, ?, ?, ?, ?, 1, ?)"
);
if (!$insert) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Database error (prepare insert)']);
    } else {
        echo "<script>alert('Database error'); window.location.href='search.php';</script>";
    }
    $stmt->close();
    exit;
}

// Bind types: i (user_id), i (product_id), s (product_name), i (category_id), d (price), s (image)
$price = floatval($product['price']);
$insert->bind_param(
    "iisids",
    $user_id,
    $product['product_id'],
    $product['product_name'],
    $product['category_id'],
    $price,
    $product['image']
);

if ($insert->execute()) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'message' => 'Product added to cart']);
    } else {
        echo "<script>alert('Product added to cart'); window.location.href='search.php';</script>";
    }
} else {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Error adding product']);
    } else {
        echo "<script>alert('Error adding product'); window.location.href='search.php';</script>";
    }
}

$insert->close();
$stmt->close();
$conn->close();
exit;