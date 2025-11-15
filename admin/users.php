<?php
// Start session and include database
session_start();

include("../includes/db/config.php");

// Check if admin is logged in (optional session check)

if (!isset($_SESSION['admin_id'])) {
    header("location:../log.php");
    exit();
}


// Fetch all users
$query = "SELECT * FROM users WHERE role='user' ORDER BY user_id ASC";
$result = mysqli_query($conn, $query);
?>






<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Users - PetzZoo Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
      @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

        :root {
            --primary-color: #043214ff;
            /* PetzZoo green */
            --accent-color: #ffb703;
            /* Accent yellow */
            --background: #f7f9f8;
            --text-dark: #1b4332;
            --text-light: #555;
            --white: #ffffff;
            --max-width: 1200px;

            --border-radius: 12px;
            --font-size-n: 1rem;
            --font-size-l: 1.5rem;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            text-decoration:none;
        }

        body {
            font-family:  Arial, sans-serif;
            background: var(--background);
            color: var(--text-dark);
            
        }




        /* ✅ Users container */
        .container {
            max-width: var(--max-width);
            margin: 2rem auto;
            background: var(--white);
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        h2 {
            margin-bottom: 1.5rem;
            color: var(--primary-color);
            
            font-size: 1.8rem;
        }

        /* ✅ Table wrapper for responsiveness */
        .table-wrapper {
            overflow-x: auto;
        }

        .user-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 800px;
        }

        .user-table th,
        .user-table td {
            padding: 14px 16px;
            text-align: center;
            font-size: 0.95rem;
            border-bottom: 1px solid #ddd;
        }

        .user-table th {
            background: var(--primary-color);
            color: var(--white);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .user-table tr:nth-child(even) td {
            background: #f9f9f9;
        }

        .user-table tr:hover td {
            background: #eef6f2;
        }

        .user-table td {
            color: var(--text-light);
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

        /* ✅ Responsive */
        @media (max-width: 768px) {



            .container {
                margin: 1rem;
                padding: 1rem;
            }

            .user-table th,
            .user-table td {
                font-size: 0.85rem;
                padding: 8px;
            }
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
      <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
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
      <li><a href="users.php"  class="active"><i class="ri-user-3-line"></i><span>Users</span></a></li>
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

    <!-- ✅ Users Table -->
    <div class="container">
        <h2>All Registered Users</h2>
        <div class="table-wrapper">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Status</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $row['user_id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td><?php echo htmlspecialchars($row['address']); ?></td>
                                 <td><?php echo htmlspecialchars($row['user_status']); ?></td>
                                <td><?php echo $row['created_at']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">No users found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
                    </div>

    <!-- ✅ JS for menu -->
    <script>
        const menuBtn = document.getElementById("menu-btn");
        const navLinks = document.getElementById("nav-links");
        const menuBtnIcon = menuBtn.querySelector("i");

        menuBtn.addEventListener("click", () => {
            navLinks.classList.toggle("open");
            const isOpen = navLinks.classList.contains("open");
            menuBtnIcon.setAttribute("class", isOpen ? "ri-close-line" : "ri-menu-line");
        });
    </script>
</body>

</html>