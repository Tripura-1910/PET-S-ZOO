<?php
session_start();
include("../includes/db/config.php"); // your DB connection



$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: ../log.php");
    exit();
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Orders - PetzZoo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f7f9;

        }

        .orders_main .status_track a {
            color: grey;
            font-size: 1.3rem;
        }

        .orders_main .status_track a:hover {
            color: green;
        }

        .back-link {
            margin-top: 20px;
        }

        .orders_main {
            padding: 20px;
        }

        .orders-container {
            max-width: 1000px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.6);
            margin-top: 30px;
        }

        .orders-container h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .order-group {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            margin-bottom: 30px;
            padding: 20px;
            background-color: #fafafa;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-weight: bold;
            color: #444;
        }

        .order-items {
            border-top: 1px solid #ddd;
            margin-top: 10px;
            padding-top: 10px;
        }

        .item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .item img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 6px;
            margin-right: 15px;
        }

        .item-details {
            flex-grow: 1;
        }

        .item-details h4 {
            margin: 0;
            color: #333;
        }

        .item-details p {
            margin: 4px 0;
            color: #666;
            font-size: 0.9rem;
        }

        .status {
            font-weight: bold;
            color: green;
        }

        .status.pending {
            color: orange;
        }

        .status.cancelled {
            color: red;
        }
        footer {
            background-color: var(--primary-color);

            height: max-content;

        }

        .footer__container {
            display: grid;
            gap: 4rem 2rem;
            margin-left: 1rem;
            margin-top: 1rem;
        }

        .footer__logo {
            margin-bottom: 1rem;

        }

        .footer__logo .logo {
            color: var(--white);
        }

        .footer__col p {
            margin-bottom: 2rem;
            color: var(--extra-light);
            opacity: 0.8;
        }

        .footer__socials {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .footer__socials a {
            font-size: 1.5rem;
            color: var(--white);
        }


        .footer__socials a:hover {
            opacity: 0.5;
        }

        .footer__col h4 {
            margin-bottom: 1rem;
            font-size: 1.2rem;
            font-weight: 400;
            color: var(--white);
        }

        .footer__links {
            display: grid;
            gap: 1rem;


        }

        .footer__links a {
            color: var(--extra-light);
            opacity: 0.8;
        }

        .footer__links a:hover {
            opacity: 1;
        }

        .footer__bar {
            padding: 1rem;
            font-size: 0.9rem;
            color: var(--extra-light);
            opacity: 0.8;
            text-align: center;
        }

        a {
            text-decoration: none;
            transition: 0.3s;

        }

        ul {
            list-style: none;


        }

        html,
        body {
            scroll-behavior: smooth;

        }
         @media (width > 540px) {
             .footer__container {
                grid-template-columns: repeat(2, 1fr);
            }
         }

         
        @media (width>768px) {
             .footer__container {
                grid-template-columns: repeat(4, 1fr);
            }
        }
    </style>
</head>
<?php
include 'user_nav.php';

echo "<div class='back-link'><a href='javascript:history.back();' style='color:black'>&larr; Back to Shop</a></div>";

?>

<body>
    <div class="orders_main">
        <p class="status_track"><a href="order_status.php">Track Order Status</a></p>
        <div class="orders-container">
            <h2>🛍 My Orders</h2>


            <?php

            $query = "SELECT * FROM user_orders WHERE user_id = $user_id ORDER BY order_date DESC";
            $result = mysqli_query($conn, $query);
            // Fetch distinct orders
            $orders_sql = "SELECT DISTINCT order_id, ordered_at FROM order_items WHERE user_id = ? ORDER BY ordered_at DESC";
            $stmt = $conn->prepare($orders_sql);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $orders = $stmt->get_result();

            if ($orders->num_rows > 0):
                while ($order = $orders->fetch_assoc()):
                    $order_id = $order['order_id'];
                    $ordered_at = $order['ordered_at'];

                    // Fetch items for this order
                    $items_sql = "SELECT * FROM order_items WHERE user_id = ? AND order_id = ?";
                    $item_stmt = $conn->prepare($items_sql);
                    $item_stmt->bind_param("ii", $user_id, $order_id);
                    $item_stmt->execute();
                    $items = $item_stmt->get_result();
                    ?>

                    <div class="order-group">
                        <div class="order-header">
                            <span>Order ID: #<?= $order_id ?></span>
                            <span>Date: <?= date("Y-m-d H:i", strtotime($ordered_at)) ?></span>

                        </div>

                        <div class="order-items">
                            <?php
                            $total = 0;
                            while ($row = $items->fetch_assoc()):
                                $subtotal = $row['quantity'] * ($row['price'] * 0.8); // If you store price
                                $total += $subtotal;
                                ?>
                                <div class="item">
                                    <img src="../includes/images/<?= $row['image'] ?>" alt="<?= $row['product_name'] ?>">
                                    <div class="item-details">
                                        <h4><?= $row['product_name'] ?></h4>
                                        <p>Quantity: <?= $row['quantity'] ?></p>
                                        <p>Payment Status:
                                            <span class="status <?= strtolower(str_replace(' ', '-', $row['payment_status'])) ?>">
                                                <?= $row['payment_status'] ?>
                                            </span>

                                        </p>
                                        <p>Delivery Status:
                                            <span class="status <?= strtolower(str_replace(' ', '-', $row['delivery_status'])) ?>">
                                                <?= $row['delivery_status'] ?>
                                            </span>

                                        </p>
                                        <p>Delivery Time :
                                            <span class="status" style="color:darkgreen;">2-7 Days</span>
                                        </p>

                                    </div>
                                </div>
                            <?php endwhile; ?>
                            <p><strong>Total: ₹<?= number_format($total, 2) ?></strong></p>

                        </div>





                    </div>

                    <?php
                endwhile;
            else:
                echo "<p>You haven't placed any orders yet.</p>";
            endif;
            ?>
        </div>
    </div>
     <footer class="footer">
        <div class="section__container footer__container">
            <div class="footer__col"><br><br>
                <div class="footer__logo">
                    <a href="#" class="logo">Pet's zoo</a>
                </div>
                <p>
                    Pet's zoo is a pet store that provides a wide variety of pets and pet supplies.Join us to get the
                    best pet care and pet supplies.
                </p>
                <ul class="footer__socials" id="contact">

                    <li><a href="https://www.facebook.com/share/1AkkucjXS8/"><i class="ri-facebook-circle-fill"></i></a>
                    </li>
                    <li><a href="https://wa.me/917909162192"><i class="ri-whatsapp-line"></i></a></li>
                    <li><a href="https://www.instagram.com/petszoo_1621?utm_source=qr&igsh=cXo5a245YXhqcmM3"><i
                                class="ri-instagram-line"></i></a></li>

                </ul>
            </div>
            <div class="footer__col"><br>
                <h4>About</h4>
                <ul class="footer__links">
                    <li><a href="../learnmore.php">About Us</a></li>
                    <li><a href="../policies.html">Policies</a></li>
                    <li><a href="testimonials.php">Testimonials</a></li>
                    <li><a href="../privacystatement.php">Privacy Statement</a></li>
                    <li><a href="../terms.html">Terms of Services</a></li>
                    <li><a href="register_complaints.php" onclick="return checkLogin()">Register Complaints</a>
                    </li>

                </ul>
            </div>
            <div class="footer__col"><br>
                <h4>Help</h4>
                <ul class="footer__links">
                    <li><a href="order_status.php" onclick="return checkLogin1()">Track Order</a></li>
                   <li>
                        <a onclick="return checkLogin2()"
                            href="mail.php<?php echo isset($_SESSION['user_id']) ? '' : '?redirect=../log.php'; ?>">
                            Email Us
                        </a>
                    </li>
                     <li><a href="user/enquiry.php">Enquiries</a></li>
                    <li><a href="../refund_policy.html">Return & Refund policy</a></li>
                    <li><a href="../refund_policy.html">Cancellation Policy</a></li>



                </ul>
            </div>
            <div class="footer__col"><br>
                <h4>Registered Address</h4>
                <ul class="footer__links">
                    <li><a href="#">Pet's zoo</a></li>
                    <li><a href="#">Near Lakshmi Hospital</a></li>
                    <li><a href="#">Ernakulam District</a></li>
                    <li><a href="#">Piravom</a></li>
                    <li><a href="#">Pincode : 686664</a></li>
                    <li><a href="#">Phone : 7902*****32</a></li>



                </ul>
            </div>

        </div>

        <div class="footer__bar">
            Copyright © 2025 Pet's Zoo(Designed by tripura).All rights reserved.
        </div>

    </footer>
    <script>
        setInterval(function () {
            location.reload();

        }, 120000);
    </script>
</body>

</html>