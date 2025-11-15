<?php

include("includes/db/config.php");


session_start();
//echo "User ID from session: " . ($_SESSION['user_id'] ?? 'Not set');

if (isset($_SESSION['user_id'])) {

    header("Refresh: 5; url=index.php");
}

if (isset($_SESSION['admin_id'])) {

    header("Refresh: 5; url=admin/admin_dashboard.php");
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Logging In | PetzZoo</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        .animal-container {
            position: relative;
            width: 100%;
            height: 300px;
            overflow: hidden;
        }

        .animal-walk {
            position: absolute;
            bottom: 30px;
            width: 300px;
            animation: walk 5s linear infinite;
        }

        .shadow {
            position: absolute;
            bottom: 0;
            width: 300px;
            height: 20px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 50%;
            filter: blur(4px);
            animation: walk 5s linear infinite;
        }

        @keyframes walk {
            0% {
                left: -300px;
            }

            100% {
                left: 100%;
            }
        }

        .login-text {
            font-size: 24px;
            font-weight: bold;
            margin-top: 40px;
            color: #444;
        }

        .login-text .dots::after {
            content: '';
            animation: dots 1.5s steps(3, end) infinite;
        }

        @keyframes dots {
            0% {
                content: '';
            }

            33% {
                content: '.';
            }

            66% {
                content: '..';
            }

            100% {
                content: '...';
            }
        }
    </style>
</head>

<body>
    <div class="animal-container">
        <img src="includes/pics/walkinganimal.gif" alt="Walking Animals" class="animal-walk">
        <div class="shadow"></div>
    </div>
    <div class="login-text">Logging you in<span class="dots"></span></div>

</body>

</html>