<?php
session_start();
include("../includes/db/config.php");

$message = "";
$show_reset = false;
$email = "";
$name = "";

// ✅ Step 1: Check email + name
if (isset($_POST['check_user'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);

    $sql = "SELECT * FROM users WHERE email='$email' AND name='$name'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $show_reset = true; // show reset box
        $_SESSION['reset_email'] = $email;
    } else {
        $message = "<p style='color:red;'>No account found with that Name & Email.</p>";
    }
}

// ✅ Step 2: Reset password
if (isset($_POST['reset_password'])) {
    $new_pass = mysqli_real_escape_string($conn, $_POST['new_password']);
    $c_pass = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    if ($new_pass === $c_pass) {
        $email = $_SESSION['reset_email'];
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);

        $sql = "UPDATE users SET password='$hashed', cpassword='$hashed' WHERE email='$email'";
        if (mysqli_query($conn, $sql)) {
            $message = "<p style='color:green;'>✅ Password updated successfully. You can login now.<a href='../log.php'>Click here..</a></p>";
            unset($_SESSION['reset_email']);
        } else {
            $message = "<p style='color:red;'>❌ Error updating password.</p>";
        }
    } else {
        $message = "<p style='color:red;'>Passwords do not match!</p>";
        $show_reset = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <style>
    body {
            background: linear-gradient(to bottom right, #d2facdff, #055001ff);
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            height: 100vh;
            justify-content: center;
            align-items: center;
            margin: 0;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: "";
            position: absolute;
            width: 150px;
            height: 150px;
            background: url('https://cdn-icons-png.flaticon.com/512/616/616408.png') no-repeat center/contain;
            opacity: 0.1;
            top: 20%;
            left: 10%;
            transform: rotate(-30deg);
        }

        body::after {
            content: "";
            position: absolute;
            width: 150px;
            height: 150px;
            background: url('https://cdn-icons-png.flaticon.com/512/616/616408.png') no-repeat center/contain;
            opacity: 0.1;
            bottom: 10%;
            right: 15%;
            transform: rotate(20deg);
        }
    .container {
        background: white;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.6);
            width: 380px;
            z-index: 10;
            text-align: center;
            position: relative;
    }
    h2 {
      text-align: center;
      color: #333;
    }
    input {
      width: 100%;
            padding: 15px;
            margin-bottom: 20px;
            border: 2px solid #073801ff;
            border-radius: 8px;
            font-size: 16px;
            transition: border 0.3s;
    }

    input:focus {
         border-color: #2ae305ff;
            outline: none;
    }
    button {
         background: #0a6703ff;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
      width: 100%;
      padding: 12px;
     
     
      font-size: 16px;
      border-radius: 8px;
     
    }
    button:hover {
      background: #218838;
    }
    .message {
      text-align: center;
      margin: 10px 0;
    }

    
        .note {
            font-size: 14px;
            color: #555;
            margin-top: 10px;
        }

        .note a {
            color: #266217ff;
            text-decoration: none;
            font-weight: bold;
        }

        .note a:hover {
            text-decoration: underline;
        }
  </style>
</head>
<body>
  <div class="container">
    <h2>Forgot Password</h2>
    <div class="message"><?= $message ?></div>

    <?php if (!$show_reset): ?>
      <!-- Step 1: Verify User -->
      <form method="POST">
        <input type="text" name="name" placeholder="Enter your Name" required>
        <input type="email" name="email" placeholder="Enter your Email" required>
        <button type="submit" name="check_user">Verify</button>
      </form>
    <?php else: ?>
      <!-- Step 2: Reset Password -->
      <form method="POST">
        <input type="password" name="new_password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit" name="reset_password">Reset Password</button>
      </form>
    <?php endif; ?>
   
    <div class="note">Already have an account? <a href="../log.php">Login</a></div>
     <div class="note">Don't have an account? <a href="../register.php">Register here</a></div>
  </div>
</body>
</html>