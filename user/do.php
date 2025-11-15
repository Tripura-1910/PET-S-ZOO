<?php
session_start();
include("../includes/db/config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../log.php");
    exit;
}



$user_id = $_SESSION['user_id'];

// Fetch user details
$user_query = $conn->query("SELECT * FROM users WHERE user_id = $user_id");
$user = $user_query->fetch_assoc();

// Fetch cart items
$cart_query = $conn->query("SELECT * FROM cart WHERE user_id = $user_id");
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

    <div class="box">
        <h3>User Details</h3>
        <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone']) ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($user['address']) ?></p>
        <p><strong>Pincode:</strong><?= htmlspecialchars($user['pincode']) ?></p>
    </div>

    <div class="box">
        <h3>Cart Summary</h3>
        <?php

        $total = 0;
        $items = [];

        if (isset($_GET['id'])) {
            $product_id = intval($_GET['id']);
            $stmt = $conn->prepare("SELECT * FROM products WHERE product_id=?");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $result = $stmt->get_result();


            if ($row = $result->fetch_assoc()) {
                $quantity = 1;
                $subtotal = $row['price'] * $quantity;
                $total += $subtotal;

                $items[] = [
                    'product_id' => $product_id,
                    'name' => $row['product_name'],
                    'price' => $row['price'],
                    'quantity' => $quantity,
                    'image' => $row['image'],
                    'subtotal' => $subtotal
                ];
            }
        }

        ?>

        <div class="cart-item">
            <?php

            ?>
        </div>
        <?php
        $total = 0;
        while ($item = $cart_query->fetch_assoc()) {
            $subtotal = ($item['price'] * 0.8) * $item['quantity'];
            $total += $subtotal;
            ?>
            <div class="cart-item">
                <img src="../includes/images/<?= htmlspecialchars($item['image']) ?>" alt="">
                <div class="cart-details">
                    <h4><?= htmlspecialchars($item['product_name']) ?></h4>
                    <p>Price: ₹<?= $item['price'] ?> | Quantity: <?= $item['quantity'] ?></p>
                    <p>Subtotal: ₹<?= number_format($subtotal, 2) ?></p>
                </div>
            </div>
        <?php } ?>
        <div class="total">Total: ₹<?= number_format($total, 2) ?></div>
    </div>

    <form method="post" action="place_order.php">
        <button type="submit" class="btn">Place Order</button>
    </form>

</body>

</html>