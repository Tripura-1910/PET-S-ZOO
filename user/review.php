<?php
session_start();
include("../includes/db/config.php"); // Your database connection

// Make sure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../log.php");
    exit();
}

$products = [];

$stmt = $conn->prepare("
   SELECT DISTINCT  p.product_id ,p.product_name FROM order_items oi
   JOIN products p ON oi.product_id= p.product_id WHERE  oi.user_id = ?
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
$stmt->close();

// Check if form submitted
if (isset($_POST['submit'])) {
    $user_id = $_SESSION['user_id'];
    $user_name = $_SESSION['name']; // Make sure you set this during login
    $product_id = intval($_POST['product_id']);

    $description = trim($_POST['complaint_description']);

    // Validation (you can add more)
    // if (empty($subject) || empty($description)) {
    // echo "<script>alert('All fields are required!'); window.history.back();</script>";
    // exit();
    //}

    // Prepare & insert
    $stmt = $conn->prepare("INSERT INTO product_review (user_id, username, product_id ,description) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isis", $user_id, $user_name, $product_id, $description);

    if ($stmt->execute()) {
        echo "<script>alert('Review posted successfully!'); window.location.href='posted_reviews.php';</script>";
    } else {
        echo "<script>alert('Error posting review.'); window.history.back();</script>";
    }
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Review Products | Pet's zoo</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fefefeff, #001700ff);
            min-height: 100vh;
            margin: 0;

            justify-content: center;
            align-items: center;
        }

        .formboxy {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fefefeff, #001700ff);
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .complaint-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            max-width: 500px;
            width: 100%;
            text-align: center;
        }

        .complaint-container h2 {
            color: #02370eff;
            margin-bottom: 25px;
            font-size: 28px;
        }

        .complaint-container input,
        .complaint-container select,
        .complaint-container textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 2px solid #9b9c9bff;
            border-radius: 10px;
            outline: none;
            font-size: 16px;
            transition: 0.3s;
        }

        .complaint-container input:focus,
        .complaint-container select:focus,
        .complaint-container textarea:focus {
            border-color: #084a0dff;
            box-shadow: 0 0 5px rgba(33, 2, 10, 0.3);
        }

        .complaint-container button {
            background-color: #135803ff;
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 14px 28px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.3s;
        }

        .complaint-container button:hover {
            background-color: #e6004c;
            transform: translateY(-2px);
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

<body>
    <?php include 'user_nav.php'; ?>

    <div class="formboxy">
        <div class="complaint-container">
            <h2>Review About The Product You Bought</h2>
            <form action="" method="POST">
                <label for="product">Select Product:</label>
                <select id="product" name="product_id" required>
                    <option value="">--Choose Products--</option>
                    <?php foreach ($products as $prod): ?>
                        <option value="<?= $prod['product_id']; ?>"><?= htmlspecialchars($prod['product_name']); ?></option>
                    <?php endforeach; ?>
                </select>


                <textarea name="complaint_description" rows="5" placeholder="Describe your Review in detail..."
                    required></textarea>

                <button type="submit" name="submit" id="submit">Submit Complaint</button>
                <a href="posted_reviews.php">My reviews</a>
            </form>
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
</body>

</html>