<?php
session_start();
include("../includes/db/config.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../log.php");
    exit();
}


// ✅ Fetch all products
$products = $conn->query("SELECT product_id, product_name, image FROM products ORDER BY product_id ASC");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - Product Ratings & Reviews</title>
      <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
                 @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        
         * {
            margin:0;
            padding:0;
            text-decoration:none;
        }         body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            margin: 0;
        }

        .main {
            margin: 30px;
        }

        .product-box {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .product-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .product-header img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 15px;
        }

        .section-title {
            font-size: 1.2rem;
            margin-top: 10px;
            margin-bottom: 5px;
            color: #222;
        }

        .review,
        .rating {
            border-top: 1px solid #ddd;
            padding: 10px 0;
        }

        .review strong,
        .rating strong {
            color: #333;
        }

        .stars {
            color: #f39c12;
            margin-left: 10px;
        }

        .no-data {
            color: #666;
            font-style: italic;
            margin: 10px 0;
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
      <li><a href="orders.php"><i class="ri-shopping-cart-2-line"></i><span>Manage Orders</span></a></li>
       <li><a href="order_details.php"><i class="ri-info-card-line"></i><span>Order Details</span></a></li>
      <li><a href="users.php"><i class="ri-user-3-line"></i><span>Users</span></a></li>
       <li><a href="enquiries.php"><i class="ri-chat-unread-line"></i><span>Enquiries</span></a></li> 
      <li><a href="feedbacks.php"  class="active"><i class="ri-chat-3-line"></i><span>Feedbacks</span></a></li>
       <li><a href="complaints.php"><i class="ri-discuss-line"></i><span>Complaints</span></a></li>
    </ul>
  </div>

  <!-- Main content -->
  <div class="main-content">
    <div class="main-header">
      <h2><?php echo $_SESSION['admin_name'];?></h2>
      <a href="../user_logout.php" class="logout-btn" onclick="return confirm('Do you want to logout?')">Logout</a>
    </div>
    <div class="main">
        <h1 style="margin-bottom:20px;">📊 Product Ratings & Reviews</h1>

        <?php while ($product = $products->fetch_assoc()): ?>
            <div class="product-box">
                <!-- Product Header -->
                <div class="product-header">
                    <img src="../includes/images/<?php echo htmlspecialchars($product['image']); ?>" alt="">
                    <h2><?php echo htmlspecialchars($product['product_name']); ?></h2>
                </div>

                <!-- ✅ Ratings -->
                <div>
                    <h3 class="section-title">Ratings</h3>
                    <?php
                    $pid = $product['product_id'];
                    $rating_sql = $conn->prepare("SELECT r.rating, u.name 
                                      FROM ratings r 
                                      JOIN users u ON r.user_id = u.user_id 
                                      WHERE r.product_id = ?");
                    $rating_sql->bind_param("i", $pid);
                    $rating_sql->execute();
                    $ratings = $rating_sql->get_result();

                    if ($ratings->num_rows > 0):
                        while ($row = $ratings->fetch_assoc()): ?>
                            <div class="rating">
                                <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                                <span class="stars">
                                    <?php echo str_repeat("★", $row['rating']); ?>
                                    <?php echo str_repeat("☆", 5 - $row['rating']); ?>
                                </span>
                            </div>
                        <?php endwhile;
                    else: ?>
                        <p class="no-data">No ratings yet.</p>
                    <?php endif; ?>
                </div>

                <!-- ✅ Reviews -->
                <div>
                    <h3 class="section-title">Reviews</h3>
                    <?php
                    $review_sql = $conn->prepare("SELECT username, description, reviewed_at 
                                      FROM product_review 
                                      WHERE product_id = ? ORDER BY reviewed_at DESC");
                    $review_sql->bind_param("i", $pid);
                    $review_sql->execute();
                    $reviews = $review_sql->get_result();

                    if ($reviews->num_rows > 0):
                        while ($rev = $reviews->fetch_assoc()): ?>
                            <div class="review">
                                <strong><?php echo htmlspecialchars($rev['username']); ?></strong>
                                <p><?php echo nl2br(htmlspecialchars($rev['description'])); ?></p>
                                <small style="color:#888;">Reviewed on
                                    <?php echo date("M d, Y", strtotime($rev['reviewed_at'])); ?></small>
                            </div>
                        <?php endwhile;
                    else: ?>
                        <p class="no-data">No reviews yet.</p>
                    <?php endif; ?>
                </div>

            </div>
        <?php endwhile; ?>

    </div>
                    </div>
</body>

</html>