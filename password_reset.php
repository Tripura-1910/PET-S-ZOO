<?php
session_start();
include("includes/db/config.php");

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first'); window.location = 'log.php';</script>";
    exit;
}

// Fetch current hashed password
$stmt = $conn->prepare("SELECT password FROM users WHERE user_id = ?");
$stmt->bind_param("s", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows !== 1) {
    echo "<script>alert('User not found'); window.location = 'log.php';</script>";
    exit;
}
$row = $result->fetch_assoc();
$currentHashed = $row['password'];

if (isset($_POST['btn_cancel'])) {
    echo "<script>window.location = 'user/user_profile.php';</script>";
    exit;
}

if (isset($_POST['btn_password'])) {
    $Oldpassword = trim($_POST['txt_oldpassword'] ?? '');
    $Newpassword = trim($_POST['txt_newpassword'] ?? '');
    $Retypepassword = trim($_POST['txt_retypepassword'] ?? '');

    if ($Oldpassword === '' || $Newpassword === '' || $Retypepassword === '') {
        echo "<script>alert('All fields are required'); window.location = 'password_reset.php';</script>";
        exit;
    }

    if ($Newpassword !== $Retypepassword) {
        echo "<script>alert('Password Mismatch'); window.location = 'password_reset.php';</script>";
        exit;
    }

    if (strlen($Newpassword) < 6) {
        echo "<script>alert('New password must be at least 6 characters long'); window.location = 'password_reset.php';</script>";
        exit;
    }

    if (!password_verify($Oldpassword, $currentHashed)) {
        echo "<script>alert('Old Password Invalid'); window.location = 'password_reset.php';</script>";
        exit;
    }

    $newHash = password_hash($Newpassword, PASSWORD_DEFAULT);

    $upStmt = $conn->prepare("UPDATE users SET password = ?, cpassword = ? WHERE user_id = ?");
    $upStmt->bind_param("sss", $newHash, $newHash, $_SESSION['user_id']);

    if ($upStmt->execute()) {
        echo "<script>alert('Password Updated'); window.location = 'user/user_profile.php';</script>";
        exit;
    } else {
        echo "<script>alert('Unable to update password. Try again later.'); window.location = 'password_reset.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Change Password - PetzZoo</title>
<link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root {
    --primary-color: #4CAF50;
    --secondary-color: #388e3c;
    --bg-color: #f1f5f9;
    --card-bg: #fff;
    --text-color: #2e3b4e;
    --accent-color: #4CAF50;
}
* { box-sizing: border-box; margin:0; padding:0; }
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: var(--bg-color);
    color: var(--text-color);
    display: flex;
    min-height: 100vh;
}

/* Sidebar */
.sidebar {
    width: 220px;
    background: #202124;
    color: #fff;
    display: flex;
    flex-direction: column;
    padding: 20px;
}
.sidebar .logo {
    font-size: 1.4rem;
    font-weight: 700;
    margin-bottom: 30px;
    text-align: center;
    color: var(--accent-color);
}
.sidebar a {
    color: #ccc;
    padding: 10px;
    text-decoration: none;
    display: block;
    border-radius: 8px;
    margin-bottom: 8px;
    transition: background 0.2s;
}
.sidebar a:hover { background: #333; color: #fff; }

/* Top bar */
.topbar {
    height: 60px;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    border-bottom: 1px solid #ddd;
    position: sticky;
    top: 0;
    z-index: 100;
}
.topbar h1 { font-size: 1.2rem; font-weight: 600; }

/* Main content */
.main-content { flex: 1; padding: 30px; }
.form-card {
    background: var(--card-bg);
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    max-width: 500px;
    margin: auto;
}
.form-card h2 {
    margin-bottom: 25px;
    color: var(--text-color);
    text-align: center;
}
.form-group { margin-bottom: 20px; }
.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
}
.form-group input[type="text"],
.form-group input[type="password"] {
    width: 100%;
    padding: 12px;
    border: 2px solid #d8f3dc;
    border-radius: 8px;
    font-size: 15px;
    outline: none;
    background-color: #f9fffc;
    transition: border-color 0.3s ease;
}
.form-group input:focus { border-color: var(--accent-color); box-shadow: 0 0 6px rgba(45, 106, 79, 0.2); }
.form-actions {
    display: flex;
    justify-content: space-between;
    margin-top: 25px;
}
.form-actions input[type="submit"] {
    background-color: var(--primary-color);
    color: white;
    font-weight: bold;
    padding: 12px 24px;
    font-size: 15px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
}
.form-actions input[type="submit"]:hover {
    background-color: var(--secondary-color);
    box-shadow: 0 4px 10px rgba(30, 252, 30, 0.5);
}
@media (max-width: 600px) {
    .form-actions { flex-direction: column; gap: 10px; }
}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="logo">PetzZoo</div>
    <a href="index.php">Home</a>
    <a href="user/user_profile.php">Dashboard</a>
    <a href="user/edit_profile.php">Edit Profile</a>
    <a href="password_reset.php">Change Password</a>
    <a href="user/posted_reviews.php">My Reviews</a>
    <a href="user/user_complaints.php">My Complaints</a>
    <a href="user/review.php">Review Products</a>
    <a href="user_logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
</div>

<!-- Main content -->
<div class="main-content">
    <div class="topbar">
        <h1>Change Password</h1>
    </div>

    <div class="form-card">
        <form method="post">
            <div class="form-group">
                <label for="txt_oldpassword">Old Password</label>
                <input type="password" name="txt_oldpassword" id="txt_oldpassword" placeholder="Enter Old Password" required />
            </div>

            <div class="form-group">
                <label for="txt_newpassword">New Password</label>
                <input type="password" name="txt_newpassword" id="txt_newpassword" placeholder="Enter New Password" required />
            </div>

            <div class="form-group">
                <label for="txt_retypepassword">Re-Type New Password</label>
                <input type="password" name="txt_retypepassword" id="txt_retypepassword" placeholder="Re-Type Password" required />
            </div>

            <div class="form-actions">
                <input type="submit" name="btn_password" value="Change Password" />
                <input type="submit" name="btn_cancel" value="Cancel" />
            </div>
        </form>
    </div>
</div>

</body>
</html>