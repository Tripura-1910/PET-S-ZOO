<?php
session_start();
include("../includes/db/config.php");

if (!isset($_SESSION['admin_id'])) {
    header("location:../log.php");
    exit();
}

// Fetch product details
if (!isset($_GET['Pid'])) {
    echo "<script>alert('No product selected'); window.location='add_new_product.php';</script>";
    exit;
}

$Pid = $_GET['Pid'];
$selQry = "SELECT * FROM products WHERE product_id = '$Pid'";
$result = $conn->query($selQry);
if (!$row = $result->fetch_assoc()) {
    echo "<script>alert('Product not found'); window.location='add_new_product.php';</script>";
    exit;
}

if (isset($_POST['btn_update'])) {
    $Product_name = $_POST['txt_name'];
    $category_id = $_POST['sel_category'];
    $Product_rate = $_POST['txt_rate'];
    $Product_description = $_POST['txt_description'];
    $stockqty = $_POST['txt_stock'];
    $stockStatus = $_POST['txt_stock_status'];

    // Handle optional new image
    if ($_FILES['file_photo']['name'] != "") {
        $Product_photo = $_FILES['file_photo']['name'];
        $temp = $_FILES['file_photo']['tmp_name'];
        move_uploaded_file($temp, '../includes/images/' . $Product_photo);
    } else {
        $Product_photo = $row['product_photo']; // Retain old image
    }

    $updateQry = "UPDATE products SET 
        product_name = '$Product_name', 
        image = '$Product_photo',
        price = '$Product_rate', 
        description = '$Product_description', 
        stock='$stockqty',
        stock_status='$stockStatus',
        category_id = '$category_id' 
        WHERE product_id = '$Pid'";

    if ($conn->query($updateQry)) {
        echo "<script>alert('Product Updated'); window.location='add_new_product.php';</script>";
    } else {
        echo "<script>alert('Update failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Product - Petszoo Admin</title>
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

        .preview-img {
            margin-top: 10px;
        }

        .preview-img img {
            width: 100px;
            border-radius: 8px;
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
        <h2>Edit Product</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <table>
                <tr>
                    <td>Category</td>
                    <td>
                        <select name="sel_category" required>
                            <option value="">--Select Category--</option>
                            <?php
                            $SelCatQry = "SELECT * FROM categories";
                            $catResult = $conn->query($SelCatQry);
                            while ($cat = $catResult->fetch_assoc()) {
                                $selected = ($cat['category_id'] == $row['category_id']) ? "selected" : "";
                                echo "<option value='{$cat["category_id"]}' $selected>{$cat["category_name"]}</option>";
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Product Name</td>
                    <td><input type="text" name="txt_name" value="<?php echo $row['product_name']; ?>" required></td>
                </tr>
                <tr>
                    <td>Change Photo</td>
                    <td>
                        <input type="file" name="file_photo">
                        <div class="preview-img">
                            <label>Current Image:</label><br>
                            <img src="../includes/images/<?php echo $row['image']; ?>">
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>Rate</td>
                    <td><input type="text" name="txt_rate" value="<?php echo $row['price']; ?>" required></td>
                </tr>
                <tr>
                    <td>Description</td>
                    <td><textarea name="txt_description" required><?php echo $row['description']; ?></textarea></td>
                </tr>
                <tr>
                    <td>Stock Quantity</td>
                    <td><input type="text" name="txt_stock" value="<?php echo $row['stock']; ?>" required></td>
                </tr>
                <tr>
                    <td>
                        <select name="txt_stock_status">
                            <option value="On Stock">On Stock</option>
                            <option value="Out of Stock">Out of Stock</option>

                        </select>
                    </td>

                </tr>
                <tr>
                    <td colspan="2" style="text-align:center">
                        <input type="submit" name="btn_update" value="UPDATE">
                    </td>
                </tr>
            </table>
        </form>
    </div>
                        </div>
</body>

</html>