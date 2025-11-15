<?php
include("../includes/db/config.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    header("location:../log.php");
}

$selQry = "SELECT * FROM users WHERE user_id='" . $_SESSION['user_id'] . "'";
$rowEditProfile = $conn->query($selQry);
$DataUser = $rowEditProfile->fetch_assoc();

if (isset($_POST['btn_update'])) {
    $Name = $_POST['name'];
    $Email = $_POST['email'];
    $Contact = $_POST['phone'];
    $Address = $_POST['address'];

    $profile_image = $DataUser['profile_image']; // default old image
    if (isset($_FILES['profile_image']['name']) && $_FILES['profile_image']['name'] != "") {
        $target_dir = "../includes/images/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

        $file_name = time() . "_" . basename($_FILES["profile_image"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
            $profile_image = $file_name;
        }
    }

    $upQry = "UPDATE users 
              SET name='" . $Name . "', 
                  email='" . $Email . "', 
                  phone='" . $Contact . "', 
                  address='" . $Address . "', 
                  profile_image='" . $profile_image . "' 
              WHERE user_id=" . $_SESSION['user_id'];

    if ($conn->query($upQry)) {
        echo "<script>alert('Profile Updated'); window.location='user_profile.php'</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Profile - PetzZoo</title>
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
.topbar img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
}

/* Main content */
.main-content { flex: 1; padding: 30px; }
.form-card {
    background: var(--card-bg);
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    max-width: 600px;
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
.form-group input[type="file"],
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 2px solid #d8f3dc;
    border-radius: 8px;
    font-size: 15px;
    outline: none;
    background-color: #f9fffc;
    transition: border-color 0.3s ease;
}
.form-group input[type="text"]:focus,
.form-group textarea:focus { border-color: var(--accent-color); box-shadow: 0 0 6px rgba(45, 106, 79, 0.2); }
.form-submit { text-align: center; }
.form-submit input[type="submit"] {
    background-color: var(--primary-color);
    color: white;
    font-weight: bold;
    padding: 12px 30px;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
}
.form-submit input[type="submit"]:hover {
    background-color: var(--secondary-color);
    box-shadow: 0 4px 10px rgba(30, 252, 30, 0.5);
}
.profile-preview img {
    margin-top:10px;
    border-radius:8px;
    border:1px solid #ccc;
    width:100px; height:100px;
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

<!-- Main Content -->
<div class="main-content">
    <div class="topbar">
        <h1>Edit Profile</h1>
        <img src="../includes/images/<?= htmlspecialchars($DataUser['profile_image']) ?>" alt="Profile Picture" id="profilePic">
    </div>

    <div class="form-card">
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="profile_image">Profile Image</label>
                <input type="file" name="profile_image" id="profile_image" accept="image/*">
                <?php if (!empty($DataUser['profile_image'])) { ?>
                    <div class="profile-preview">
                        <img src="../includes/images/<?php echo $DataUser['profile_image']; ?>" alt="Profile Image">
                    </div>
                <?php } ?>
            </div>

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($DataUser['name']) ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email (readonly)</label>
                <input type="text" name="email" value="<?= htmlspecialchars($DataUser['email']) ?>" readonly>
            </div>

            <div class="form-group">
                <label for="phone">Contact</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($DataUser['phone']) ?>" required>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea name="address" rows="4" required><?= htmlspecialchars($DataUser['address']) ?></textarea>
            </div>

            <div class="form-submit">
                <input type="submit" name="btn_update" value="Update">
            </div>
        </form>
    </div>
</div>

<!-- Modal for full-size profile image -->
<div id="profileModal" style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.8);">
    <span id="closeModal" style="position:absolute; top:20px; right:35px; color:#fff; font-size:40px; font-weight:bold; cursor:pointer;">&times;</span>
    <img id="modalImg" style="margin:auto; display:block; max-width:90%; max-height:90%; margin-top:5%;">
</div>

<script>
// Profile image modal
const modal = document.getElementById("profileModal");
const modalImg = document.getElementById("modalImg");
const profilePic = document.getElementById("profilePic");
const closeModal = document.getElementById("closeModal");

profilePic.onclick = function() {
    modal.style.display = "block";
    modalImg.src = this.src;
}
closeModal.onclick = function() { modal.style.display = "none"; }
modal.onclick = function(e) { if(e.target == modal) modal.style.display = "none"; }
</script>

</body>
</html>