<?php
session_start();
include("../includes/db/config.php");

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../log.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$user_query = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$user_query->bind_param("i", $user_id);
$user_query->execute();
$user = $user_query->get_result()->fetch_assoc();

$total = 0;
$items = [];

// ✅ Case 1: Direct Buy Now (product_id in URL)
if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $product_id = intval($_GET['id']);

    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $quantity = 1; // default for buy now
        $subtotal = ($row['price'] * 0.8) * $quantity;
        $total += $subtotal;

        $items[] = [
            'product_id' => $row['product_id'],
            'name' => $row['product_name'],
            'price' => $row['price'],
            'quantity' => $quantity,
            'image' => $row['image'],
            'subtotal' => $subtotal
        ];
    }

    // ✅ Case 2: Normal Cart Checkout
} else {
    $cart_query = $conn->prepare("SELECT c.quantity, p.* 
        FROM cart c 
        JOIN products p ON c.product_id = p.product_id 
        WHERE c.user_id = ?");
    $cart_query->bind_param("i", $user_id);
    $cart_query->execute();
    $cart_result = $cart_query->get_result();

    while ($row = $cart_result->fetch_assoc()) {
        $subtotal = ($row['price'] * 0.8) * $row['quantity'];
        $total += $subtotal;

        $items[] = [
            'product_id' => $row['product_id'],
            'name' => $row['product_name'],
            'price' => $row['price'],
            'quantity' => $row['quantity'],
            'image' => $row['image'],
            'subtotal' => $subtotal
        ];
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Checkout</title>
    <style>
        body {
            font-family: Arial;
            margin: 20px;
        }

        .box {
            border: 1px solid #ccc;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 10px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .cart-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            margin-right: 15px;
            border-radius: 8px;
        }

        .cart-details {
            flex-grow: 1;
        }

        .total {
            font-weight: bold;
            font-size: 18px;
            text-align: right;
        }

        .btn {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #218838;
        }
    </style>
</head>

<body>

    <h2>Checkout</h2>

    <!-- ✅ User Details -->
    <div class="box">
        <h3>User Details</h3>
        <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone']) ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($user['address']) ?></p>
        <p><strong>Pincode:</strong> <?= htmlspecialchars($user['pincode']) ?></p>
    </div>

    <!-- ✅ Cart / Buy Now Summary -->
    <div class="box">
        <h3>Order Summary</h3>

        <?php if (!empty($items)): ?>
            <?php foreach ($items as $item): ?>
                <div class="cart-item">
                    <img src="../includes/images/<?= htmlspecialchars($item['image']) ?>" alt="">
                    <div class="cart-details">
                        <h4><?= htmlspecialchars($item['name']) ?></h4>
                        <p>Price: ₹<?= $item['price'] ?> | Quantity: <?= $item['quantity'] ?></p>
                        <p>Subtotal: ₹<?= number_format($item['subtotal'], 2) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No items found.</p>
        <?php endif; ?>

        <div class="total">Total: ₹<?= number_format($total, 2) ?></div>
    </div>

    <!-- ✅ Place Order -->
    <form method="post" action="place_order.php">
        <!-- Pass buy now product_id if exists -->
        <?php if (isset($product_id)): ?>
            <input type="hidden" name="buy_now" value="1">
            <input type="hidden" name="product_id" value="<?= $product_id ?>">
        <?php endif; ?>
        <button type="submit" class="btn">Place Order</button>
    </form>

</body>

</html>