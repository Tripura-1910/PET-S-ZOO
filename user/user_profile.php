<?php
session_start();
include("../includes/db/config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../log.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found!";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard - PetzZoo</title>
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

    .sidebar a:hover {
        background: #333;
        color: #fff;
    }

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

    .topbar h1 {
        font-size: 1.2rem;
        font-weight: 600;
    }

    .topbar img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        cursor: pointer;
    }

    /* Main content */
    .main-content {
        flex: 1;
        padding: 20px;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }

    .card {
        background: var(--card-bg);
        padding: 20px;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s ease;
        cursor: pointer;
    }

    .card:hover { transform: scale(1.03); }

    .card h3 {
        margin-bottom: 10px;
        font-size: 1.1rem;
    }

    .card p {
        font-size: 0.95rem;
        color: #555;
    }

    /* Profile modal */
    #profileModal {
        display:none; position:fixed; z-index:1000; left:0; top:0;
        width:100%; height:100%; overflow:auto;
        background-color: rgba(0,0,0,0.8);
    }
    #profileModal img {
        margin:auto; display:block;
        max-width:90%; max-height:90%; margin-top:5%;
    }
    #closeModal {
        position:absolute; top:20px; right:35px; color:#fff;
        font-size:40px; font-weight:bold; cursor:pointer;
    }

</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="logo">PetzZoo</div>
    <a href="../index.php">Home</a>
     <a href="user_profile.php">Dashboard</a>
    <a href="edit_profile.php">Edit Profile</a>
    <a href="../password_reset.php">Change Password</a>
    <a href="posted_reviews.php">My Reviews</a>
    <a href="user_complaints.php">My Complaints</a>
    <a href="review.php">Review Products</a>
    <a href="../user_logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
</div>

<!-- Main content -->
<div class="main-content">
    <!-- Topbar -->
    <div class="topbar">
        <h1>Welcome, <?= htmlspecialchars($user['name']) ?></h1>
        <img src="../includes/images/<?= htmlspecialchars($user['profile_image']) ?>" alt="Profile Picture" id="profilePic">
    </div>

    <!-- Dashboard Cards -->
    <div class="dashboard-cards">
        <div class="card">
            <h3>Email</h3>
            <p><?= htmlspecialchars($user['email']) ?></p>
        </div>
        <div class="card">
            <h3>Phone</h3>
            <p><?= htmlspecialchars($user['phone']) ?></p>
        </div>
        <div class="card">
            <h3>Gender</h3>
            <p><?= htmlspecialchars($user['gender']) ?></p>
        </div>
        <div class="card">
            <h3>Pincode</h3>
            <p><?= htmlspecialchars($user['pincode']) ?></p>
        </div>
        <div class="card">
            <h3>Address</h3>
            <p><?= nl2br(htmlspecialchars($user['address'])) ?></p>
        </div>
        <div class="card">
            <h3>Joined On</h3>
            <p><?= htmlspecialchars($user['created_at']) ?></p>
        </div>
        <div class="card">
            <h3>Status</h3>
            <p style="color: <?= ($user['user_status'] === 'Active') ? 'green' : 'red'; ?>;">
                <?= htmlspecialchars($user['user_status']) ?>
            </p>
        </div>
    </div>
</div>

<!-- Modal for full-size profile image -->
<div id="profileModal">
    <span id="closeModal">&times;</span>
    <img id="modalImg">
</div>

<script>
    // Modal logic
    const modal = document.getElementById("profileModal");
    const modalImg = document.getElementById("modalImg");
    const profilePic = document.getElementById("profilePic");
    const closeModal = document.getElementById("closeModal");

    profilePic.onclick = function() {
        modal.style.display = "block";
        modalImg.src = this.src;
    }

    closeModal.onclick = function() { modal.style.display = "none"; }
    modal.onclick = function(event) { if(event.target == modal) modal.style.display = "none"; }
</script>

</body>
</html>