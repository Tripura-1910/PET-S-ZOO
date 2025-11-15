<?php
include("../includes/db/config.php");
session_start();
include 'user_nav.php';

// ✅ Handle form submission
if (isset($_POST['submit_enquiry'])) {
    $name = $_POST['user_name'];
    $email = $_POST['user_email'];
    $description = $_POST['description'];

    $sql = "INSERT INTO enquiries (user_name, user_email, description) 
            VALUES ('$name', '$email', '$description')";
    if ($conn->query($sql)) {
        echo "<script>alert('Enquiry submitted successfully!'); window.location='enquiry.php';</script>";
    } else {
        echo "<script>alert('Error submitting enquiry');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Enquiry - PetzZoo</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background: #f3f9f4;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
     
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    
.footer {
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

    .main {
        display:flex;
        padding:30px;
        justify-content:center;
    }

    .enquiry-container {
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 8px 16px rgba(34, 139, 34, 0.5);
      width: 100%;
      max-width: 500px;
      border: 1px solid #b7e4c7;
    }

    .enquiry-container h2 {
      text-align: center;
      color: #1b4332;
      margin-bottom: 20px;
      font-size: 28px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #2d6a4f;
    }

    .form-group input,
    .form-group textarea {
      width: 100%;
      padding: 12px;
      border: 2px solid #d8f3dc;
      border-radius: 8px;
      font-size: 15px;
      background: #f9fffc;
      outline: none;
      transition: border-color 0.3s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus {
      border-color: #2d6a4f;
      box-shadow: 0 0 6px rgba(45, 106, 79, 0.3);
    }

    .form-submit {
      text-align: center;
    }

    .form-submit button {
      background-color: #023a0b;
      color: #fff;
      padding: 12px 30px;
      font-size: 16px;
      font-weight: bold;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease, box-shadow 0.3s ease;
    }

    .form-submit button:hover {
      background-color: #098027;
      box-shadow: 0 4px 10px rgba(30, 252, 30, 0.7);
    }
  </style>
</head>
<body>

<div class="main">
      <div class="enquiry-container">
    <h2>Send Us Your Enquiry 🐾</h2>
    <form method="post" action="">
      <div class="form-group">
        <label for="user_name">Your Name</label>
        <input type="text" name="user_name" id="user_name" required>
      </div>

      <div class="form-group">
        <label for="user_email">Your Email</label>
        <input type="email" name="user_email" id="user_email" required>
      </div>

      <div class="form-group">
        <label for="description">Enquiry</label>
        <textarea name="description" id="description" rows="5" required></textarea>
      </div>

      <div class="form-submit">
        <button type="submit" name="submit_enquiry">Submit Enquiry</button>
      </div>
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