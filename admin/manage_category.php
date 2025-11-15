<?php
include("../includes/db/config.php");
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../log.php");
    exit();
}


// ✅ Add new category
if (isset($_POST['add_category'])) {
    $category_name = trim($_POST['category_name']);
    if (!empty($category_name)) {
        $stmt = $conn->prepare("INSERT INTO categories (category_name) VALUES (?)");
        $stmt->bind_param("s", $category_name);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: manage_category.php"); 
    exit();
}

// ✅ Update category
if (isset($_POST['update_category'])) {
    $id = $_POST['category_id'];
    $name = trim($_POST['category_name']);
    if (!empty($name)) {
        $stmt = $conn->prepare("UPDATE categories SET category_name=? WHERE category_id=?");
        $stmt->bind_param("si", $name, $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: manage_category.php"); 
    exit();
}

// ✅ Delete category
if (isset($_POST['delete_category'])) {
    $id = $_POST['category_id'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE category_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_category.php"); 
    exit();
}

// ✅ Fetch all categories
$result = $conn->query("SELECT * FROM categories ORDER BY category_id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Categories - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
          @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        * {
            margin:0;
            padding:0;
            text-decoration:none;
        }
        body { font-family: Arial, sans-serif; background: #f8f9fa; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #2e7d32; }
        form { display: flex; gap: 10px; margin-bottom: 20px; }
        input[type="text"] { flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        button { padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
        .add-btn { background: #2e7d32; color: white; }
        .update-btn { background: #0277bd; color: white; }
        .delete-btn { background: #d32f2f; color: white; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
        tr:hover { background: #f1f1f1; }
            .sidebar {
      position: fixed;
      left: 0;
      top: 0;
      width: 250px;
      height: 100%;
      background: #03310b;
      padding: 20px 0;
      transition: all 0.3s ease;
      color: #fff;
    }

   
    .sidebar .logo {
      text-align: center;
      margin-bottom: 40px;
      font-size: 1.5rem;
      font-weight: 600;
      color: #fff;
    }

    .sidebar ul {
      list-style: none;
      padding: 0;
    }

    .sidebar ul li {
      margin: 15px 0;
    }

    .sidebar ul li a {
      display: flex;
      align-items: center;
      padding: 12px 20px;
      font-size: 15px;
      font-weight: 500;
      color: #fff;
      border-radius: 8px;
      transition: all 0.3s;
    }

    .sidebar ul li a i {
      margin-right: 12px;
      font-size: 18px;
    }

    .sidebar ul li a:hover,
    .sidebar ul li a.active {
      background: #04a73c;
      color: #fff;
    }

    /* Main content */
    .main-content {
      margin-left: 250px;
      padding: 20px;
      width: calc(100% - 250px);
      transition: margin-left 0.3s ease;
    }

    .main-header {
      background: #fff;
      padding: 15px 25px;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .main-header h2 {
      font-size: 1.2rem;
      font-weight: 600;
      color: #03310b;
    }

    .logout-btn {
      background: #e53935;
      color: #fff;
      padding: 8px 16px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 14px;
      transition: 0.3s;
    }

    .logout-btn:hover {
      background: #c62828;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .sidebar {
        width: 70px;
      }

      .sidebar .logo {
        font-size: 1rem;
      }

      .sidebar ul li a span {
        display: none;
      }

      .main-content {
        margin-left: 70px;
        width: calc(100% - 70px);
      }
    }
    </style>
</head>
<body>
    <div class="sidebar">
   <div class="logo">🐾 Pet's Zoo</div>
    <ul>
      <li><a href="admin_dashboard.php"><i class="ri-dashboard-line"></i><span>Dashboard</span></a></li>
      <li><a href="add_new_product.php"><i class="ri-box-3-line"></i><span>Manage Products</span></a></li>
       <li><a href="manage_category.php" class="active"><i class="ri-table-view"></i><span>Manage Category</span></a></li>
       <li><a href="manage_subcategory.php"><i class="ri-node-tree"></i><span>Manage Subcategories</span></a></li>
      <li><a href="orders.php"><i class="ri-shopping-cart-2-line"></i><span>Manage Orders</span></a></li>
       <li><a href="order_details.php"><i class="ri-info-card-line"></i><span>Order Details</span></a></li>
      <li><a href="users.php"><i class="ri-user-3-line"></i><span>Users</span></a></li>
        <li><a href="enquiries.php"><i class="ri-chat-unread-line"></i><span>Enquiries</span></a></li>
      <li><a href="feedbacks.php"><i class="ri-chat-3-line"></i><span>Feedbacks</span></a></li>
       <li><a href="complaints.php"><i class="ri-discuss-line"></i><span>Complaints</span></a></li>
    </ul>
  </div>

  <!-- Main content -->
  <div class="main-content">
    <div class="main-header">
      <h2><?php echo $_SESSION['admin_name'];?></h2>
      <a href="../user_logout.php" class="logout-btn" onclick="return confirm('Do you want to logout?')">Logout</a>
    </div>
<div class="container">
    <h2>Manage Categories</h2>

    <!-- Add New Category -->
    <form method="POST">
        <input type="text" name="category_name" placeholder="Enter new category" required>
        <button type="submit" name="add_category" class="add-btn">Add</button>
    </form>

    <!-- Display Categories -->
    <table>
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <form method="POST">
                <td><?= $row['category_id'] ?></td>
                <td>
                    <input type="text" name="category_name" value="<?= htmlspecialchars($row['category_name']) ?>" required>
                </td>
                <td>
                    <input type="hidden" name="category_id" value="<?= $row['category_id'] ?>">
                    <button type="submit" name="update_category" class="update-btn">Update</button>
                    <button type="submit" name="delete_category" class="delete-btn" onclick="return confirm('Delete this category?')">Delete</button>
                </td>
            </form>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
        </div>
</body>
</html>