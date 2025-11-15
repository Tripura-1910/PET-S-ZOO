<?php
session_start();
include("../includes/db/config.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../log.php");
    exit();
}


// ✅ Fetch products with orders & user details
$sql = "
SELECT 
    oi.order_items_id,
    p.product_id,
    p.product_name,
    p.price,
    u.user_id,
    u.name AS user_name,
    u.email AS user_email,
    u.phone AS user_phone,
    oi.quantity,
    o.order_id,
    o.order_date,
    o.payment_status,
    oi.delivery_status AS order_status,
    -- total orders per product
    (SELECT COUNT(*) FROM order_items oi2 WHERE oi2.product_id = p.product_id) AS total_orders
FROM order_items oi
INNER JOIN products p ON oi.product_id = p.product_id
INNER JOIN user_orders o ON oi.order_id = o.order_id
LEFT JOIN users u ON o.user_id = u.user_id
ORDER BY o.order_date DESC, p.product_id
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Orders - Admin</title>
     <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
         @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
          * {
            margin:0;
            padding:0;
            text-decoration:none;
        }
        body { font-family: Arial, sans-serif; background: #f5f7fa; padding: 20px; }
        h2 { color: #03310b; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; border-radius: 10px; overflow: hidden; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #03310b; color: white; }
        tr:hover { background: #f1f1f1; }
        .badge { padding: 5px 10px; border-radius: 5px; font-size: 12px; }
        .delivered { background: #0e4d10ff; color: white; }
        .pending { background: #FFA500; color: white; }
        .cancelled { background: #E53935; color: white; }
        .shipped { background: #30bf26ff; color: white; }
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
       <li><a href="manage_category.php"><i class="ri-table-view"></i><span>Manage Category</span></a></li>
       <li><a href="manage_subcategory.php"><i class="ri-node-tree"></i><span>Manage Subcategories</span></a></li>
      <li><a href="orders.php"><i class="ri-shopping-cart-2-line"></i><span>Manage Orders</span></a></li>
       <li><a href="order_details.php"  class="active"><i class="ri-info-card-line"></i><span>Order Details</span></a></li>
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
    <h2>📦 Product Orders Overview</h2>
    <table>
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Total Orders</th>
            <th>User</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Quantity</th>
            <th>Order Date</th>
            <th>Payment Status</th>
            <th>Delivery Status</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($row['product_name']) ?></td>
                <td>₹<?= htmlspecialchars($row['price']) ?></td>
                <td><?= htmlspecialchars($row['total_orders']) ?></td>
                <td><?= htmlspecialchars($row['user_name']) ?></td>
                <td><?= htmlspecialchars($row['user_email']) ?></td>
                <td><?= htmlspecialchars($row['user_phone']) ?></td>
                <td><?= htmlspecialchars($row['quantity']) ?></td>
                <td><?= htmlspecialchars($row['order_date']) ?></td>
                <td>
  <form method="POST" action="update_payment.php" style="display:flex;gap:6px;align-items:center;">
    <input type="hidden" name="order_id" value="<?= htmlspecialchars($row['order_id']); ?>">
    <select name="payment_status" required style="padding:6px;border-radius:6px;border:1px solid #ccc;">
      <option value="Pending" <?= (strtolower($row['payment_status'])==='pending') ? 'selected' : '' ?>>Pending</option>
      <option value="Paid" <?= (strtolower($row['payment_status'])==='paid') ? 'selected' : '' ?>>Paid</option>

    </select>
    <button type="submit" style="padding:6px 10px;border-radius:6px;background:#04a73c;color:#fff;border:0;cursor:pointer;">
      Update
    </button>
  </form>
</td>
                <td>
    <span class="badge 
        <?php 
            $status = strtolower($row['order_status']);
            if ($status == 'delivered') {
                echo 'delivered'; 
            } elseif ($status == 'pending') {
                echo 'pending'; 
            } elseif ($status == 'cancelled') {
                echo 'cancelled'; 
            } elseif ($status == 'shipped') {
                echo 'shipped'; 
            } else {
                echo 'default';
            }
        ?>">
        <?= htmlspecialchars($row['order_status']) ?>
    </span>
</td>
            </tr>
        <?php } ?>
    </table>
        </div>
</body>
</html>