<?php
session_start();
include("../includes/db/config.php");

if (!isset($_SESSION['admin_id'])) {
    header("location:../log.php");
    exit();
}

// Insert Product
if (isset($_POST['btn_add'])) {
    $Product_name = $_POST['txt_name'];
    $category_id = $_POST['sel_category'];
    $subcategory_id = $_POST['sel_sub_category'];
    $stockqty = $_POST['txt_stock'];

    $Product_photo = $_FILES['file_photo']['name'];
    $temp = $_FILES['file_photo']['tmp_name'];
    move_uploaded_file($temp, '../includes/images/' . $Product_photo);

    $Product_rate = $_POST['txt_rate'];
    $Product_description = $_POST['txt_description'];

    $insQry = "INSERT INTO products (product_name, image, price, description, category_id,sub_category_id,stock)
               VALUES ('$Product_name', '$Product_photo', '$Product_rate', '$Product_description', '$category_id','$subcategory_id','$stockqty')";

    if ($conn->query($insQry)) {
        echo "<script>alert('Product Added'); window.location='add_new_product.php';</script>";
    } else {
        echo "<script>alert('Error adding product');</script>";
    }
}

// Delete Product
if (isset($_GET['Did'])) {
    $delQry = "DELETE FROM products WHERE product_id = '" . $_GET['Did'] . "'";
    if ($conn->query($delQry)) {
        echo "<script>alert('Product Deleted'); window.location='add_new_product.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Petszoo Admin - Add Product</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
         @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
          * {
            margin:0;
            padding:0;
            text-decoration:none;
        }
        body {
 font-family:  Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f2f7f2;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 30px;
        }

        h2 {
            color: #205c2f;
            text-align: center;
            margin-bottom: 25px;
        }

        form {
            background: #ffffff;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-radius: 12px;
            margin-bottom: 40px;
        }

        form table {
            width: 100%;
        }

        form td {
            padding: 12px;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #d0d0d0;
            border-radius: 8px;
        }

        input[type="file"] {
            border: none;
        }

        input[type="submit"] {
            background-color: #2e8b57;
            color: #fff;
            padding: 10px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #256d46;
        }

        .product-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .product-table th,
        .product-table td {
            padding: 12px 16px;
            text-align: center;
            border-bottom: 1px solid #e0e0e0;
        }

        .product-table th {
            background-color: #2e8b57;
            color: white;
        }

        .product-table img {
            width: 100px;
            height: auto;
            border-radius: 8px;
        }

        .action-btn {
            display: inline-block;
            padding: 6px 12px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: background 0.3s ease;
        }

        .action-btn:hover {
            background: #a71d2a;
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
        @media (max-width: 768px) {

            .product-table th,
            .product-table td {
                font-size: 14px;
                padding: 10px;
            }

            .product-table img {
                width: 70px;
            }
        }
    </style>
</head>

<body>
       <!-- Top Navbar -->
    <div class="sidebar">
    <div class="logo">🐾 Pet's Zoo</div>
    <ul>
      <li><a href="admin_dashboard.php"><i class="ri-dashboard-line"></i><span>Dashboard</span></a></li>
      <li><a href="add_new_product.php"  class="active"><i class="ri-box-3-line"></i><span>Manage Products</span></a></li>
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
      <h2><?php echo $_SESSION['admin_name'];?></h2>
      <a href="../user_logout.php" class="logout-btn" onclick="return confirm('Do you want to logout?')">Logout</a>
    </div>

    <div class="container">
        <h2>Add New Product</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <table>
                <tr>
                    <td>Category</td>
                    <td>
                        <select name="sel_category" required>
                            <option value="">--Select Category--</option>
                            <?php
                            $SelQry = "SELECT * FROM categories";
                            $result = $conn->query($SelQry);
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='{$row["category_id"]}'>{$row["category_name"]}</option>";
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Sub Category</td>
                    <td>
                        <select name="sel_sub_category" required>
                            <option value="">--Select Category--</option>
                            <?php
                            $SelQry = "SELECT * FROM sub_categories";
                            $result = $conn->query($SelQry);
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='{$row["sub_category_id"]}'>{$row["sub_category_name"]}</option>";
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Product Name</td>
                    <td><input type="text" name="txt_name" required></td>
                </tr>
                <tr>
                    <td>Photo</td>
                    <td><input type="file" name="file_photo" required></td>
                </tr>
                <tr>
                    <td>Rate</td>
                    <td><input type="text" name="txt_rate" required></td>
                </tr>
                <tr>
                    <td>Description</td>
                    <td><textarea name="txt_description" required></textarea></td>
                </tr>

                <tr>
                    <td>Stock Quantity</td>
                    <td><input type="text" name="txt_stock" required></td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align:center">
                        <input type="submit" name="btn_add" value="ADD"
                            onclick="return confirm('Are you sure you want to add this product?')">
                    </td>
                </tr>
            </table>
        </form>

        <h2>All Products</h2>
        <table class="product-table">
            <tr>
                <th>Sl.No</th>
                <th>Name</th>
                <th>Photo</th>
                <th>Rate</th>
                <th>Stock Quantity</th>
                <th>Description</th>
                <th>Delete</th>
                <th>Edit</th>
            </tr>
            <?php
            $i = 0;
            $selQry = "SELECT * FROM products";
            $result = $conn->query($selQry);
            while ($row = $result->fetch_assoc()) {
                $i++;
                echo "<tr>
                    <td>$i</td>
                    <td>{$row['product_name']}</td>
                    <td><img src='../includes/images/{$row['image']}'></td>
                    <td>₹ {$row['price']}</td>
                    <td>{$row['stock']}</td>
                    <td>{$row['description']}</td>
                    <td>
                        <a href='add_new_product.php?Did={$row['product_id']}' class='action-btn' onclick='return confirm('Do you want to delete this product?')'>Delete</a>
                        
                    </td>
                    <td><a href='EditProduct.php?Pid={$row['product_id']}' class='action-btn'>Edit</a></td>
                </tr>";
            }
            ?>
        </table>
    </div>
        </div>
</body>

</html>