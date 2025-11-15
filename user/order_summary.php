<?php
session_start();
include("../includes/db/config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../log.php");
    exit();
}

$order_id = $_SESSION['order_id'] ?? null;
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id || !$order_id) {
    header("Location: ../user/cart.php");
    exit();
}

// ✅ Fetch order items
$sql = "SELECT oi.product_name, oi.image, oi.quantity, oi.payment_status 
        FROM order_items oi
        WHERE oi.order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

// ✅ If order_items is empty (Buy Now case), fetch directly from products
if ($result->num_rows === 0) {
    $sql = "SELECT p.product_name, p.image, 1 as quantity, o.payment_status 
            FROM user_orders o 
            JOIN products p ON p.product_id = o.order_id
            WHERE o.order_id = ? AND o.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $order_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Order Summary</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f5f9;
            margin: 0;
            padding: 0;
        }

        .main_summary {
            padding: 30px;
        }

        .order-summary {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .order-summary h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 20px;
        }

        .item-details {
            flex-grow: 1;
        }

        .item-details h4 {
            margin: 0;
            color: #444;
        }

        .item-details p {
            margin: 5px 0;
            color: #666;
        }

        .status {
            font-weight: bold;
            color: green;
        }

        .status.pending {
            color: orange;
        }

        .status.failed {
            color: red;
        }
    </style>
</head>

<body>
    <?php include "user_nav.php"; ?>
    <div class="main_summary">
        <div class="order-summary">
            <h2>Your Order Summary</h2>

            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="item">
                    <img src="../includes/images/<?php echo htmlspecialchars($row['image']); ?>"
                        alt="<?php echo htmlspecialchars($row['product_name']); ?>">
                    <div class="item-details">
                        <h4><?php echo htmlspecialchars($row['product_name']); ?></h4>
                        <p>Quantity: <?php echo $row['quantity']; ?></p>
                        <p>Payment Status:
                            <span class="status <?php echo strtolower(str_replace(' ', '-', $row['payment_status'])); ?>">
                                <?php echo $row['payment_status']; ?>
                            </span>
                        </p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>

</html>