<?php
session_start();
include '../includes/db/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../log.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Cancel Order Logic (optional from user side)
if (isset($_GET['cancel'])) {
    $id = $_GET['cancel'];
    // Check if the order belongs to this user and is not already cancelled
    $check = mysqli_query($conn, "SELECT * FROM order_items WHERE order_items_id = $id AND user_id = $user_id AND delivery_status != 'cancelled'");
    $checkt = mysqli_query($conn, "SELECT * FROM order_items WHERE order_items_id = $id AND user_id = $user_id AND payment_status != 'cancelled'");
    if (mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "UPDATE order_items SET delivery_status = 'Cancelled'  WHERE order_items_id = $id");

    } else if (mysqli_num_rows($checkt) > 0) {
        mysqli_query($conn, "UPDATE order_items SET payment_status = 'Cancelled' WHERE order_items_id = $id ");
    }
}

// Filter
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$whereClause = $status_filter ? "AND oi.delivery_status = '$status_filter'" : '';

// Fetch user's orders
$sql = "SELECT oi.*, p.product_name AS current_product_name, p.image AS current_image
        FROM order_items oi
        JOIN products p ON oi.product_id = p.product_id
        WHERE oi.user_id = $user_id $whereClause
        ORDER BY oi.ordered_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Orders - Petszoo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background: #f4f4f9;
            font-family: 'Segoe UI', sans-serif;

        }

        .back-link a {
            text-decoration: none;
            color: green;
        }

        .main {
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: forestgreen;
        }

        .order-card {
            background: #fff;
            padding: 20px;
            border-left: 5px solid forestgreen;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ddd;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .product-details {
            display: flex;
            align-items: center;
        }

        .product-details img {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
            margin-right: 15px;
        }

        .info {
            line-height: 1.6;
        }

        .status {
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 5px;
            color: green;
        }

        .status.pending {
            color: orange;
        }

        .status.cancelled {
            color: red;
        }

        .status.shipped {
            color: blue;
        }

        .status.delivered {
            color: darkgreen;
        }





        .actions {
            margin-top: 10px;
        }

        .actions a {
            text-decoration: none;
            color: red;
            font-weight: bold;
        }

        .filter-form {
            margin-bottom: 20px;
            text-align: right;
        }

        .filter-form select {
            padding: 7px 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
    </style>
</head>

<body>
    <?php
    include 'user_nav.php';
    ?>
    <div class="main">
        <div class="container">
            <h2>Track Your Orders</h2>

            <form method="get" class="filter-form">
                <label for="status">Filter by Status:</label>
                <select name="status" id="status" onchange="this.form.submit()">
                    <option value="">All</option>
                    <option value="Pending" <?= $status_filter == 'Pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="Delivered" <?= $status_filter == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                    <option value="Shipped" <?= $status_filter == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                    <option value="Cancelled" <?= $status_filter == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                </select>
            </form>

            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <strong>Order ID:</strong> #<?= $row['order_id'] ?><br>
                                <strong>Item ID:</strong> #<?= $row['order_items_id'] ?><br>
                                <strong>Ordered At:</strong> <?= date('d M Y, h:i A', strtotime($row['ordered_at'])) ?>
                            </div>
                            <div class="status <?= strtolower($row['delivery_status']) ?>">DELIVERY STATUS :
                                <?= ucfirst($row['delivery_status']) ?>
                            </div>
                            <div class="status <?= strtolower($row['payment_status']) ?>">PAYMENT STATUS :
                                <?= ucfirst($row['payment_status']) ?>
                            </div>
                        </div>

                        <div class="product-details">
                            <img src="../includes/images/<?= $row['image'] ?>" alt="Product Image">
                            <div class="info">
                                <strong>Product:</strong> <?= $row['product_name'] ?><br>
                                <strong>Price:</strong> ₹<?= $row['price'] ?> x <?= $row['quantity'] ?><br>
                                <strong>Total:</strong> ₹<?= ($row['price'] * 0.8) * $row['quantity'] ?>
                            </div>
                        </div>

                        <div class="actions">
                            <?php
                            $time_now = time();
                            $ordered_time = strtotime($row['ordered_at']);
                            $diff_minutes = ($time_now - $ordered_time) / 60;
                            if ($row['delivery_status'] != 'cancelled' && $diff_minutes <= 15): ?>
                                <a href="?cancel=<?= $row['order_items_id'] ?>"
                                    onclick="return confirm('Are you sure you want to cancel this order?')">Cancel Order</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No orders found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>