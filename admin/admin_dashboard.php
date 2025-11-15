<?php
session_start();
include("../includes/db/config.php");

// ✅ Ensure admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../log.php");
    exit();
}

// --- TOTAL USERS ---
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];

// --- TOTAL PRODUCTS ---
$totalProducts = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];

// --- TOTAL ORDERS ---
$totalOrders = $conn->query("SELECT COUNT(*) as total FROM user_orders")->fetch_assoc()['total'];

// --- TOTAL REVENUE ---
$totalRevenue = $conn->query("
    SELECT SUM(oi.quantity * p.price) as revenue 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
")->fetch_assoc()['revenue'] ?? 0;

// --- PENDING COMPLAINTS ---
$pendingComplaints = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE complaint_status='pending'")->fetch_assoc()['total'];

// --- ENQUIRIES ---
$totalEnquiries = $conn->query("SELECT COUNT(*) as total FROM enquiries")->fetch_assoc()['total'];

// --- PRODUCT-WISE ORDERS ---
$productOrders = $conn->query("
    SELECT p.product_name, COUNT(oi.order_items_id) as total_orders
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    GROUP BY p.product_id
    ORDER BY total_orders DESC
");

// --- USER ORDER COUNTS ---
$userOrders = $conn->query("
    SELECT u.name, COUNT(o.order_id) as total_orders
    FROM user_orders o
    JOIN users u ON o.user_id = u.user_id
    GROUP BY u.user_id
    ORDER BY total_orders DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PetzZoo Admin Analytics</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
     <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
          @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        * {
            margin:0;
            padding:0;
            text-decoration:none;
        }
        body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px; }
        h1 { text-align: center; margin-bottom: 20px; }
        .cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .card {
            background: white; padding: 20px; border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center;
        }
        .card h2 { margin: 10px 0; }
        .charts { margin-top: 40px; display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; }
        canvas { background: white; padding: 20px; border-radius: 10px; }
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
      <li><a href="admin_dashboard.php" class="active"><i class="ri-dashboard-line"></i><span>Dashboard</span></a></li>
      <li><a href="add_new_product.php"><i class="ri-box-3-line"></i><span>Manage Products</span></a></li>
       <li><a href="manage_category.php"><i class="ri-table-view"></i><span>Manage Category</span></a></li>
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
      <h2>Welcome, <?php echo $_SESSION['admin_name'];?></h2>
      <a href="../user_logout.php" class="logout-btn" onclick="return confirm('Do you want to logout?')">Logout</a>
    </div>

<h1>📊 Pet'S Zoo Admin Analytics</h1>

<!-- ✅ Stats Cards -->
<div class="cards">
    <div class="card"><h3>Total Users</h3><h2><?= $totalUsers ?></h2></div>
    <div class="card"><h3>Total Products</h3><h2><?= $totalProducts ?></h2></div>
    <div class="card"><h3>Total Orders</h3><h2><?= $totalOrders ?></h2></div>
    <div class="card"><h3>Total Revenue</h3><h2>₹<?= number_format($totalRevenue, 2) ?></h2></div>
    <div class="card"><h3>Pending Complaints</h3><h2><?= $pendingComplaints ?></h2></div>
    <div class="card"><h3>Total Enquiries</h3><h2><?= $totalEnquiries ?></h2></div>
</div>

<!-- ✅ Charts -->
<div class="charts">
    <canvas id="productChart"></canvas>
    <canvas id="userChart"></canvas>
</div>
</div>
<script>
// --- Product Orders Chart ---
const productLabels = <?= json_encode(array_column(iterator_to_array($productOrders), 'product_name')) ?>;
const productData = <?= json_encode(array_column(iterator_to_array($productOrders), 'total_orders')) ?>;

new Chart(document.getElementById('productChart'), {
    type: 'bar',
    data: {
        labels: productLabels,
        datasets: [{ label: 'Orders per Product', data: productData, backgroundColor: '#4CAF50' }]
    }
});

// --- User Orders Chart ---
const userLabels = <?= json_encode(array_column(iterator_to_array($userOrders), 'name')) ?>;
const userData = <?= json_encode(array_column(iterator_to_array($userOrders), 'total_orders')) ?>;

new Chart(document.getElementById('userChart'), {
    type: 'pie',
    data: {
        labels: userLabels,
        datasets: [{ label: 'Orders per User', data: userData, backgroundColor: ['#4CAF50','#2196F3','#FFC107','#E91E63','#9C27B0'] }]
    }
});
</script>

</body>
</html>