<?php
session_start();
include("../includes/db/config.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../log.php");
    exit();
}

$msg = "";

// ✅ Handle Add Subcategory
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_subcat'])) {
    $category_id = intval($_POST['category_id']);
    $sub_category_name = trim($_POST['sub_category_name']);

    if (!empty($category_id) && !empty($sub_category_name)) {
        $stmt = $conn->prepare("INSERT INTO sub_categories (category_id, sub_category_name) VALUES (?, ?)");
        $stmt->bind_param("is", $category_id, $sub_category_name);
        if ($stmt->execute()) {
            $msg = "<p style='color:green;'>✅ Subcategory added successfully!</p>";
        } else {
            $msg = "<p style='color:red;'>❌ Error: " . $conn->error . "</p>";
        }
        $stmt->close();
    } else {
        $msg = "<p style='color:red;'>⚠ Please fill all fields.</p>";
    }
}

// ✅ Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM sub_categories WHERE sub_category_id=$id");
    header("Location: manage_subcategory.php");
    exit();
}

// ✅ Handle Edit (Update)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_subcat'])) {
    $id = intval($_POST['sub_category_id']);
    $name = trim($_POST['sub_category_name']);
    $cat_id = intval($_POST['category_id']);
    if (!empty($id) && !empty($name)) {
        $stmt = $conn->prepare("UPDATE sub_categories SET sub_category_name=?, category_id=? WHERE sub_category_id=?");
        $stmt->bind_param("sii", $name, $cat_id, $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: manage_subcategory.php");
    exit();
}

// ✅ Fetch categories
$categories = $conn->query("SELECT category_id, category_name FROM categories");

// ✅ Fetch subcategories with category names
$subcategories = $conn->query("
    SELECT s.sub_category_id, s.sub_category_name, c.category_name, s.category_id
    FROM sub_categories s
    JOIN categories c ON s.category_id = c.category_id
    ORDER BY c.category_name, s.sub_category_name ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Subcategories - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
    * {margin:0;padding:0;box-sizing:border-box;font-family:Arial, sans-serif; text-decoration:none;}
    body { background:#f5f7fa; padding:20px; }
    .sidebar {
      position: fixed; left: 0; top: 0; width: 250px; height: 100%;
      background: #03310b; padding: 20px 0; color: #fff;
    }
    .sidebar .logo { text-align:center; margin-bottom:40px; font-size:1.5rem; font-weight:600; }
    .sidebar ul { list-style:none; padding:0; }
    .sidebar ul li { margin:15px 0; }
    .sidebar ul li a {
      display:flex; align-items:center; padding:12px 20px;
      font-size:15px; font-weight:500; color:#fff; border-radius:8px; transition:0.3s;
    }
    .sidebar ul li a i { margin-right:12px; font-size:18px; }
    .sidebar ul li a:hover, .sidebar ul li a.active { background:#04a73c; }
    .main-content { margin-left:250px; padding:20px; width:calc(100% - 250px); }
    .main-header {
      background:#fff; padding:15px 25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08);
      margin-bottom:20px; display:flex; align-items:center; justify-content:space-between;
    }
    .logout-btn { background:#e53935; color:#fff; padding:8px 16px; border-radius:8px; text-decoration:none; font-size:14px; transition:0.3s; }
    .logout-btn:hover { background:#c62828; }
    .form-container, .table-container {
      background:#fff; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08);
      max-width:900px; margin-bottom:20px;
    }
    h2 { color:#03310b; margin-bottom:15px; }
    label { display:block; margin:10px 0 5px; font-weight:500; }
    select, input[type="text"] {
      width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; margin-bottom:15px;
    }
    button {
      background:#03310b; color:#fff; padding:8px 14px; border:none; border-radius:6px; font-size:14px; cursor:pointer; transition:0.3s;
    }
    button:hover { background:#04a73c; }
    table { width:100%; border-collapse:collapse; margin-top:15px; }
    th, td { padding:10px; border-bottom:1px solid #ddd; text-align:left; }
    th { background:#03310b; color:white; }
    tr:hover { background:#f1f1f1; }
    .actions button { margin-right:5px; }
    .edit-btn { background:#ffa500; }
    .delete-btn { background:#e53935; }
  </style>
</head>
<body>
  <div class="sidebar">
    <div class="logo">🐾 Pet's Zoo</div>
    <ul>
      <li><a href="admin_dashboard.php"><i class="ri-dashboard-line"></i><span>Dashboard</span></a></li>
      <li><a href="add_new_product.php"><i class="ri-box-3-line"></i><span>Manage Products</span></a></li>
      <li><a href="manage_category.php"><i class="ri-table-view"></i><span>Manage Category</span></a></li>
      <li><a href="add_new_subcategory.php" class="active"><i class="ri-node-tree"></i><span>Manage Subcategories</span></a></li>
      <li><a href="orders.php"><i class="ri-shopping-cart-2-line"></i><span>Manage Orders</span></a></li>
      <li><a href="order_details.php"><i class="ri-info-card-line"></i><span>Order Details</span></a></li>
      <li><a href="users.php"><i class="ri-user-3-line"></i><span>Users</span></a></li>
      <li><a href="enquiries.php"><i class="ri-chat-unread-line"></i><span>Enquiries</span></a></li>
      <li><a href="feedbacks.php"><i class="ri-chat-3-line"></i><span>Feedbacks</span></a></li>
      <li><a href="complaints.php"><i class="ri-discuss-line"></i><span>Complaints</span></a></li>
    </ul>
  </div>

  <div class="main-content">
    <div class="main-header">
      <h2><?php echo $_SESSION['admin_name']; ?></h2>
      <a href="../user_logout.php" class="logout-btn" onclick="return confirm('Do you want to logout?')">Logout</a>
    </div>

    <!-- Add Form -->
    <div class="form-container">
      <h2>➕ Add New Subcategory</h2>
      <?= $msg; ?>
      <form method="POST">
        <label for="category_id">Select Category</label>
        <select name="category_id" required>
          <option value="">-- Select Category --</option>
          <?php 
          $catRes = $conn->query("SELECT category_id, category_name FROM categories");
          while ($cat = $catRes->fetch_assoc()) { ?>
            <option value="<?= $cat['category_id']; ?>"><?= htmlspecialchars($cat['category_name']); ?></option>
          <?php } ?>
        </select>

        <label for="sub_category_name">Subcategory Name</label>
        <input type="text" name="sub_category_name" placeholder="Enter subcategory name" required>

        <button type="submit" name="add_subcat">Add Subcategory</button>
      </form>
    </div>

    <!-- Subcategories Table -->
    <div class="table-container">
      <h2>📋 Existing Subcategories</h2>
      <table>
        <tr>
          <th>ID</th>
          <th>Subcategory Name</th>
          <th>Category</th>
          <th>Actions</th>
        </tr>
        <?php while ($row = $subcategories->fetch_assoc()) { ?>
          <tr>
            <td><?= $row['sub_category_id']; ?></td>
            <td><?= htmlspecialchars($row['sub_category_name']); ?></td>
            <td><?= htmlspecialchars($row['category_name']); ?></td>
            <td class="actions">
              <!-- Edit Form -->
              <form method="POST" style="display:inline-block;">
                <input type="hidden" name="sub_category_id" value="<?= $row['sub_category_id']; ?>">
                <input type="hidden" name="category_id" value="<?= $row['category_id']; ?>">
                <input type="text" name="sub_category_name" value="<?= htmlspecialchars($row['sub_category_name']); ?>" required>
                <button type="submit" name="edit_subcat" class="edit-btn">Edit</button>
              </form>
              <!-- Delete -->
              <a href="manage_subcategory.php?delete=<?= $row['sub_category_id']; ?>" onclick="return confirm('Delete this subcategory?')">
                <button type="button" class="delete-btn">Delete</button>
              </a>
            </td>
          </tr>
        <?php } ?>
      </table>
    </div>
  </div>
</body>
</html>