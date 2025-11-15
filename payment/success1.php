<?php
session_start();
include("../includes/db/config.php");
$user_id = $_SESSION['user_id'];
$total_amount = $_SESSION['total_amount'];


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PetzZoo - Payment Success</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Lottie & FontAwesome -->
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --success-color: #28a745;
            --main-color: #ff6f61;
            --bg-light: #fff7f0;
            --font: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--bg-light);
            font-family: var(--font);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .success-container {
            background: #ffffff;
            border-radius: 16px;
            padding: 40px;
            width: 90%;
            max-width: 700px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .floating-elements i {
            position: absolute;
            font-size: 2rem;
            opacity: 0.05;
            animation: float 10s linear infinite;
        }

        .floating-elements i:nth-child(1) {
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .floating-elements i:nth-child(2) {
            top: 30%;
            right: 10%;
            animation-delay: 3s;
        }

        .floating-elements i:nth-child(3) {
            bottom: 15%;
            left: 15%;
            animation-delay: 5s;
        }

        .floating-elements i:nth-child(4) {
            bottom: 10%;
            right: 5%;
            animation-delay: 7s;
        }

        @keyframes float {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0);
            }
        }

        .success-header {
            text-align: center;
        }

        .success-animation lottie-player {
            width: 120px;
            height: 120px;
            margin: auto;
        }

        .success-title {
            font-size: 2rem;
            color: var(--success-color);
            margin-top: 10px;
            font-weight: bold;
        }

        .success-subtitle {
            margin-top: 8px;
            font-size: 1rem;
            color: #555;
        }

        .success-content {
            margin-top: 30px;
        }

        .transaction-info {
            background: #f8f9fa;
            border-left: 6px solid var(--main-color);
            border-radius: 10px;
            padding: 20px;
        }

        .info-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .info-icon {
            color: var(--main-color);
            font-size: 1.5rem;
            margin-right: 10px;
        }

        .info-title {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .transaction-details {
            font-size: 0.95rem;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
        }

        .detail-label {
            font-weight: 500;
            color: #444;
        }

        .detail-value {
            font-weight: 600;
            color: #333;
        }

        .btn-action {
            display: inline-block;
            margin-top: 30px;
            background-color: var(--main-color);
            color: #fff;
            padding: 12px 24px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .btn-action i {
            margin-right: 8px;
        }

        .btn-action:hover {
            background-color: #e25a4d;
        }

        @media screen and (max-width: 600px) {
            .detail-row {
                flex-direction: column;
                align-items: flex-start;
            }

            .detail-value {
                margin-top: 4px;
            }
        }
    </style>
</head>

<body>
    <div class="floating-elements">
        <i class="fas fa-paw floating-element"></i>
        <i class="fas fa-bone floating-element"></i>
        <i class="fas fa-fish floating-element"></i>
        <i class="fas fa-dog floating-element"></i>
    </div>

    <div class="success-container">
        <div class="success-header">
            <div class="success-animation">
                <lottie-player src="https://assets4.lottiefiles.com/packages/lf20_jbrw3hcz.json"
                    background="transparent" speed="1" autoplay></lottie-player>
            </div>

            <div class="success-title">Payment Successful!</div>
            <div class="success-subtitle">🎉 Thank you for shopping with PetzZoo!</div>
        </div>

        <div class="success-content">
            <div class="transaction-info">
                <div class="info-header">
                    <div class="info-icon"><i class="fas fa-receipt"></i></div>
                    <div class="info-title">Transaction Details</div>
                </div>

                <div class="transaction-details">
                    <div class="detail-row">
                        <span class="detail-label">Transaction ID:</span>
                        <span class="detail-value" id="transactionId">#TXN-<?php echo rand(100000, 999999); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Date & Time:</span>
                        <span class="detail-value" id="transactionDate">
                            <?php echo date("Y-m-d H:i:s"); ?>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Payment Method:</span>
                        <span class="detail-value">Visa ending in 3456</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value" style="color: var(--success-color);">
                            <i class="fas fa-check-circle"></i> Completed
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Total Amount:</span>
                        <span class="detail-value">Rs.<?php echo $total_amount; ?></span>
                    </div>
                </div>
            </div>

            <div class="action-buttons">
                <a href="../index.php" class="btn-action">
                    <i class="fas fa-paw"></i> Back To Home
                </a>
            </div>
        </div>
    </div>
</body>

</html>