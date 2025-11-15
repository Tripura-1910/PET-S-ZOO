<?php
session_start();
include '../includes/db/config.php';

if (!isset($_SESSION['admin_id'])) {
    header("location:../log.php");
    exit();
}
// your DB connection path

// Cancel or Update Status actions
if (isset($_GET['cancel'])) {
    $id = $_GET['cancel'];
    mysqli_query($conn, "UPDATE order_items SET delivery_status = 'Cancelled' WHERE order_items_id = $id");
}

if (isset($_POST['update_status'])) {
    $id = $_POST['order_items_id'];
    $new_status = $_POST['new_status'];
    mysqli_query($conn, "UPDATE order_items SET delivery_status = '$new_status' WHERE order_items_id = $id");
}

// Filter
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$whereClause = $status_filter ? "WHERE oi.delivery_status = '$status_filter'" : '';

// Fetch orders
$sql = "SELECT oi.*, u.name, u.email, u.phone, u.address, u.pincode,
               p.product_name AS current_product_name, p.image AS current_image
        FROM order_items oi
        JOIN users u ON oi.user_id = u.user_id
        JOIN products p ON oi.product_id = p.product_id
        $whereClause
        ORDER BY oi.ordered_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - User Orders</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
      <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
                 @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        
         * {
            margin:0;
            padding:0;
            text-decoration:none;
        }
                 body {
            background: #f4f4f9;
            font-family:  Arial, sans-serif;
            padding: 0;
            margin: 0;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: forestgreen;
        }

        .order-card {
            background: #fff;
            padding: 20px;
            border-left: 5px solid forestgreen;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ddd;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .product-details {
            display: flex;
            align-items: center;
        }

        .product-details img {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
            margin-right: 15px;
        }

        .info {
            line-height: 1.6;
        }

        .status {
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 5px;
            background-color: black;
            color: white;
        }

        .status.pending {
            background: #ff9900;
        }

        .status.delivered {
            background: green;
        }

        .status.cancelled {
            background: red;
        }

        .status.paid.via.card {
            background: blue;
        }

        .status.cash.on.delivery {
            background: palegreen;
            color: darkgreen;
        }

        .status.shipped {
            background: darkgreen;
        }



        .user-info,
        .order-meta {
            margin-top: 10px;
        }

        .actions {
            margin-top: 15px;
            display: flex;
            gap: 15px;
        }

        .actions form,
        .actions a {
            display: inline-block;
        }

        .actions select,
        .actions button {
            padding: 6px 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .filter-form {
            margin-bottom: 20px;
            text-align: right;
        }

        .filter-form select {
            padding: 7px 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

         /* Sidebar */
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
      <li><a href="orders.php"  class="active"><i class="ri-shopping-cart-2-line"></i><span>Manage Orders</span></a></li>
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
        <h2>User Orders (Admin Panel)</h2>

        <form method="get" class="filter-form">
            <label for="status">Filter by Status:</label>
            <select name="status" id="status" onchange="this.form.submit()">
                <option value="">All</option>
                <option value="Pending" <?= $status_filter == 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Delivered" <?= $status_filter == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                <option value="Shipped" <?= $status_filter == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                <option value="Cancelled" <?= $status_filter == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </form>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <strong>Order ID:</strong> <?= $row['order_id'] ?><br>
                            <strong>Order Item ID:</strong> <?= $row['order_items_id'] ?><br>
                            <strong>Ordered At:</strong> <?= date('d M Y, h:i A', strtotime($row['ordered_at'])) ?>
                        </div>
                        <div class="status <?= strtolower($row['payment_status']) ?>">Payment Status :
                            <?= ucfirst($row['payment_status']) ?>
                        </div>
                        <div class="status <?= strtolower($row['delivery_status']) ?>">Delivery Status :
                            <?= ucfirst($row['delivery_status']) ?>
                        </div>
                    </div>

                    <div class="product-details">
                        <img src="../includes/images/<?= $row['image'] ?>" alt="Product Image">
                        <div class="info">
                            <strong>Product:</strong> <?= $row['product_name'] ?><br>
                            <strong>Price:</strong> ₹<?= $row['price'] ?> x <?= $row['quantity'] ?><br>
                            <strong>Total:</strong> ₹<?= $row['price'] * $row['quantity'] ?>
                        </div>
                    </div>

                    <div class="user-info">
                        <strong>Ordered By:</strong> <?= $row['name'] ?> (<?= $row['email'] ?>)<br>
                        <strong>Phone:</strong> <?= $row['phone'] ?><br>
                        <strong>Address:</strong> <?= $row['address'] ?> - <?= $row['pincode'] ?>
                    </div>

                    <div class="actions">
                        <?php if ($row['payment_status'] != 'cancelled'): ?>
                            <a href="?cancel=<?= $row['order_items_id'] ?>" onclick="return confirm('Cancel this order item?')"
                                style="color: red;">Cancel Order</a>
                        <?php endif; ?>

                        <form method="post" style="display:inline;">
                            <input type="hidden" name="order_items_id" value="<?= $row['order_items_id'] ?>">
                            <select name="new_status" required>
                                <option value="">--Update Status--</option>
                                <option value="Pending">Pending</option>
                                <option value="Delivered">Delivered</option>
                                <option value="Shipped">Shipped</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                            <button type="submit" name="update_status">Update</button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No orders found.</p>
        <?php endif; ?>
    </div>
        </div>
</body>

</html>