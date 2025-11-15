<?php
session_start();
include("includes/db/config.php");

// ✅ If user is logged in, set status to Offline before logout
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $updateStatus = "UPDATE users SET user_status='Offline' WHERE user_id='$userId'";
    $conn->query($updateStatus);
}

session_unset();
session_destroy();

header("Refresh: 5; url=index.php"); // Redirect to login after 5 seconds
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Logging Out | PetzZoo</title>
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

        .logout-text {
            font-size: 24px;
            font-weight: bold;
            margin-top: 40px;
            color: #444;
        }

        .logout-text .dots::after {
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
    <div class="logout-text">Logging you out<span class="dots"></span></div>

    <script>
        function checkLogin() {
            console.log("CheckLogin loaded");
            var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

            if (isLoggedIn) {
                alert("Do you want to logout.");
                header("location:../index.php");
                return true;
            }
        }
    </script>
</body>

</html>