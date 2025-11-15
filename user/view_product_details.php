<?php
session_start();
include("../includes/db/config.php");

// ✅ Ensure user is logged in




$message = "";

// ✅ Validate and get product ID from URL
if (!isset($_GET['pid']) || !ctype_digit($_GET['pid'])) {
    echo "<script>alert('Invalid product ID'); window.location.href='';</script>";
    exit;
}


$product_id = intval($_GET['pid']);

// ✅ Fetch product details
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo "<script>alert('Product not found'); window.location.href='';</script>";
    exit;
}



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product['product_name']); ?> - Product Details</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f8f9fa;
            color: #333;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: flex-start;
            max-width: 1100px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .product-image {
            flex: 1 1 50%;
            background: #fafafa;
            padding: 30px;
            text-align: center;
        }

        .product-image img {
            max-width: 100%;
            max-height: 500px;
            object-fit: contain;
            border-radius: 10px;
        }

        .product-details {
            flex: 1 1 50%;
            padding: 40px;
        }

        .product-details h1 {
            font-size: 2rem;
            margin-bottom: 15px;
            color: #222;
        }

        .price {
            font-size: 1.8rem;
            color: #28a745;
            font-weight: bold;
            margin: 15px 0;
        }

        .description {
            line-height: 1.6;
            margin: 20px 0;
            color: #555;
        }

        .stock {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .in-stock {
            background: #d4edda;
            color: #155724;
        }

        .out-stock {
            background: #f8d7da;
            color: #721c24;
        }

        form {
            margin-top: 20px;
        }

        input[type="number"] {
            width: 70px;
            padding: 8px;
            font-size: 1rem;
            margin-right: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .btn {
            padding: 10px 20px;
            background: #28a745;
            color: #fff;
            font-size: 1rem;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .btn:hover {
            background: #218838;
        }

        .success {
            color: #28a745;
            margin: 15px 0;
            font-weight: bold;
        }

        .error {
            color: #dc3545;
            margin: 15px 0;
            font-weight: bold;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .product-image,
            .product-details {
                flex: 1 1 100%;
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <?php
    include 'user_nav.php';
    ?>

    <div class="container">
        <!-- Left Side - Product Image -->
        <div class="product-image">
            <img src="../includes/images/<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image">
        </div>

        <!-- Right Side - Product Details -->
        <div class="product-details">
            <h1><?php echo htmlspecialchars($product['product_name']); ?></h1>
            <p class="price">Original Price :₹<?php echo number_format($product['price'], 2); ?></p>
             <p class="price">Discounted Price :₹<?php echo number_format($product['price']*0.8, 2); ?></p>
            <?php if ($product['stock'] > 0): ?>
                <span class="stock in-stock">In Stock (<?php echo $product['stock']; ?> available)</span>
            <?php else: ?>
                <span class="stock out-stock">Out of Stock</span>
            <?php endif; ?>

            <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>

            <!-- ✅ Add to Cart Form -->
            <?php if ($product['stock'] > 0): ?>
           
            <?php  echo '<form method="POST" action="addtocart_details_viewpage.php">
                         <input type="hidden" name="product_id" value="' . $product_id . '">
                         <input type="hidden" name="add_to_cart" value="1">
                         <button type="submit" class="btn">Add to Cart</button>
                         </form>'; ?>
            <?php endif; ?>

            <!-- ✅ Show Message -->
            <?php if ($message): ?>
                <p class="<?php echo (strpos($message, '✅') !== false) ? 'success' : 'error'; ?>">
                    <?php echo $message; ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
    <?php
    $reviews_stmt = $conn->prepare("
    SELECT r.description, r.reviewed_at, u.name
    FROM product_review r
    JOIN users u ON r.user_id = u.user_id
    WHERE r.product_id = ?
    ORDER BY r.reviewed_at DESC
    ");
    $reviews_stmt->bind_param("i", $product_id);
    $reviews_stmt->execute();
    $reviews = $reviews_stmt->get_result();
    ?>

    <!-- ✅ Product Reviews Section -->
    <div class="container" style="margin-top:20px; flex-direction: column;">
        <h2 style="margin-bottom:15px;">Customer Reviews</h2>

        <?php if ($reviews->num_rows > 0): ?>
            <?php while ($rev = $reviews->fetch_assoc()): ?>
                <div style="border-bottom:1px solid #ddd; padding:15px 0;">
                    <strong><?php echo htmlspecialchars($rev['name']); ?></strong>

                    <p style="margin:10px 0;"><?php echo nl2br(htmlspecialchars($rev['description'])); ?></p>
                    <small style="color:#888;">Reviewed on <?php echo date("M d, Y", strtotime($rev['reviewed_at'])); ?></small>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color:#666;">No reviews yet. Be the first to review this product!</p>
        <?php endif; ?>
    </div>
   
  
</body>

</html>