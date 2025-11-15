<?php
include("../includes/db/config.php");
session_start();



$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['admin_name']);
    $email = trim($_POST['admin_email']);
    $password = trim($_POST['admin_password']);
    $status = "Active"; // Default status for new admin
    $created_at = date("Y-m-d H:i:s");

    // ✅ Validate inputs
    if (empty($name) || empty($email) || empty($password)) {
        $message = "<p class='error'>All fields are required!</p>";
    } else {
        // ✅ Check if email already exists
        $check = $conn->prepare("SELECT * FROM admin WHERE admin_email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "<p class='error'>Email already registered!</p>";
        } else {
            // ✅ Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // ✅ Insert admin
            $stmt = $conn->prepare("INSERT INTO admin (admin_name, admin_email, admin_password, created_at, status) 
                                    VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $email, $hashed_password, $created_at, $status);

            if ($stmt->execute()) {
                $message = "<p class='success'>Registration successful! <a href='../log.php'>Login here</a></p>";
            } else {
                $message = "<p class='error'>Error: " . $stmt->error . "</p>";
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PetzZoo Admin Registration</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #00c853, #009624);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .register-container {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }

        .register-container h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .input-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .input-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #444;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: #00c853;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #00c853;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #009624;
        }

        .success {
            color: green;
            margin: 10px 0;
        }

        .error {
            color: red;
            margin: 10px 0;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Admin Registration</h2>
        <?= $message ?>
        <form method="post">
            <div class="input-group">
                <label for="admin_name">Name</label>
                <input type="text" name="admin_name" id="admin_name" required>
            </div>
            <div class="input-group">
                <label for="admin_email">Email</label>
                <input type="email" name="admin_email" id="admin_email" required>
            </div>
            <div class="input-group">
                <label for="admin_password">Password</label>
                <input type="password" name="admin_password" id="admin_password" required>
            </div>
            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>