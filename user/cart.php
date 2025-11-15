<?php
session_start();
include("../includes/db/config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../log.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle quantity update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'])) {
    $update_id = $_POST['update_id'];
    $new_qty = max(1, intval($_POST['quantity']));
    mysqli_query($conn, "UPDATE cart SET quantity=$new_qty WHERE cart_id=$update_id AND user_id=$user_id");
    echo "<script>alert('Cart quantity updated');
    window.location.href='cart.php';</script>";

}

// Handle remove single item
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    mysqli_query($conn, "DELETE FROM cart WHERE cart_id=$remove_id AND user_id=$user_id");

    echo "<script>alert('Item removed from cart');
    window.location.href='cart.php';</script>";

    exit;
}

// Handle delete all
if (isset($_GET['delete_all']) && $_GET['delete_all'] == '1') {
    mysqli_query($conn, "DELETE FROM cart WHERE user_id=$user_id");
    echo "<script>alert('Cart cleared');
    window.location.href='cart.php';</script>";

    exit;
}

// Fetch cart items
$sql = "SELECT c.cart_id, p.product_name, p.price, p.image, c.quantity
        FROM cart c
        JOIN products p ON c.product_id = p.product_id
        WHERE c.user_id = $user_id";
$result = mysqli_query($conn, $sql);


$cartQry = mysqli_query($conn, "SELECT COUNT(*) AS total FROM cart WHERE user_id=$user_id");
$row = mysqli_fetch_assoc($cartQry);
$cart_count = $row['total'];

?>



<!DOCTYPE html>
<html>

<head>
    <title>Your Cart</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f7f9fc;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .back-link {
            margin-top: 20px;
        }


        h2 {
            margin-top: 30px;
            font-size: 2em;
            color: #222;
        }

        table {
            width: 95%;
            margin: 30px auto;
            border-collapse: separate;
            border-spacing: 0 12px;
        }

        th {
            background: #ffffff;
            color: #555;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 0.05em;
            padding: 15px;
            text-align: center;
            border-bottom: 2px solid #eee;
        }

        td {
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            text-align: center;
            vertical-align: middle;
            padding: 15px;
            border: none;
        }

        tr td:first-child {
            border-top-left-radius: 12px;
            border-bottom-left-radius: 12px;
        }

        tr td:last-child {
            border-top-right-radius: 12px;
            border-bottom-right-radius: 12px;
        }

        img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
        }

        input[type='number'] {
            width: 60px;
            padding: 6px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        button,
        a.btn {
            display: inline-block;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 500;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        button:hover,
        a.btn:hover {
            background: #388e3c;
            transform: translateY(-1px);
        }

        a.remove {
            background: #e53935;
        }

        a.remove:hover {
            background: #c62828;
        }

        .top-actions {
            text-align: center;
            margin: 30px auto;
        }

        .top-actions a.btn,
        .top-actions button.btn {
            margin: 0 10px 15px 10px;
        }

        h3 {
            text-align: center;
            font-size: 1.6em;
            color: #222;
            margin: 40px 0;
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

        /* Responsive improvements */
        @media (max-width: 768px) {

            table,
            tr,
            td,
            th {
                font-size: 12px;
            }

            img {
                width: 50px;
                height: 50px;
            }

            button,
            a.btn {
                padding: 8px 12px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>
    <?Php include 'user_nav.php';

    echo "<div class='back-link'><a href='javascript:history.back();' style='color:black'>&larr; Back to Shop</a></div>";

    ?>
    <h2>🛒 Your Cart</h2>

    <div class="top-actions">
        <a href="cart.php?delete_all=1" class="btn remove" onclick="return alert('Do you want to clear Cart');">🗑
            Delete All</a>
        <?php if ($cart_count > 0): ?>
            <a href="checkout.php" class="btn">Proceed to Checkout</a>
        <?php else: ?>
            <button type="button" class="btn" onclick="alert('Add something in cart');">Proceed to Checkout</button>
        <?php endif; ?>
        <a href="user_orders.php" class="btn">View orders</a>
    </div>

    <table>
        <tr>
            <th>Product</th>
            <th>Image</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
            <th>Action</th>
        </tr>

        <?php
        $grand_total = 0;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $total = ($row['price'] * 0.8) * $row['quantity'];
                $grand_total += $total;
                echo "
        <tr>
          <td>{$row['product_name']}</td>
          <td><img src='../includes/images/{$row['image']}'></td>
          <td>
            <form method='post'>
              <input type='hidden' name='update_id' value='{$row['cart_id']}'>
              <input type='number' name='quantity' value='{$row['quantity']}' min='1'>
              <button type='submit'>Update</button>
            </form>
          </td>
          <td>{$row['price']}</td>
          <td>₹$total</td>
          <td><a href='cart.php?remove={$row['cart_id']}' class='btn remove'>Remove</a></td>
        </tr>
      ";
            }
        } else {
            echo "<tr><td colspan='6'>Your cart is empty</td></tr>";
        }
        ?>
    </table>

    <?php if ($grand_total > 0): ?>
        <h3>Grand Total: ₹<?php echo $grand_total; ?></h3>
    <?php endif; ?>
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
                     <li><a href="enquiry.php">Enquiries</a></li>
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
</body>

</html>