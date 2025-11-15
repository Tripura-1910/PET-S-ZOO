<?php
session_start();
include("../includes/db/config.php"); // Your DB connection file

if (!isset($_SESSION['order_id']) || !isset($_SESSION['user_id'])) {
    header("Location: ../user/cart.php");
    exit();
}

$order_id = $_SESSION['order_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cod'])) {
        // ✅ Update payment status to Cash on Delivery
        $update = "UPDATE order_items SET payment_status = 'Cash on delivery' WHERE order_id = ?";
        $stmt = $conn->prepare($update);
        $stmt->bind_param("s", $order_id);
        $stmt->execute();
        $product_id = intval($_POST['product_id']);


        $stmt->close();

        header("Location: ../user/order_summary.php");
        exit();
    }

    if (isset($_POST['online'])) {
        // You can leave this unchanged
        header("Location: Payment.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Select Payment Method</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .payment-container {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 90%;
            max-width: 500px;
        }

        h2 {
            color: #333;
            margin-bottom: 30px;
        }

        .btn {
            display: block;
            width: 100%;
            margin: 10px 0;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .btn-cod {
            background-color: #28a745;
            color: white;
        }

        .btn-cod:hover {
            background-color: #218838;
        }

        .btn-online {
            background-color: #007bff;
            color: white;
        }

        .btn-online:hover {
            background-color: #0069d9;
        }
    </style>
</head>

<body>

    <div class="payment-container">
        <h2>Choose Your Payment Method</h2>
        <form method="post">
            <button class="btn btn-cod" name="cod" onclick="return confirm('Confirm your Order?');">Cash on Delivery</button>
            <button class="btn btn-online" name="online">Pay Online (Debit/Credit)</button>
        </form>
    </div>
</body>

</html>