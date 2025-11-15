<?php
session_start();
include("../includes/db/config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location:../log.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Validate product ID
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    echo "<script>alert('Invalid product ID'); window.location.href='../index.php';</script>";
    exit;
}

$product_id = intval($_GET['id']);
$sql = "SELECT * FROM products WHERE product_id=$product_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<script>alert('Product not found'); window.location.href='index.php';</script>";
    exit;
}

$product = mysqli_fetch_assoc($result);

// ✅ Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    if ($quantity < 1)
        $quantity = 1;

    // Check if product already in cart
    $check = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
    $check->bind_param("ii", $user_id, $product_id);
    $check->execute();
    $existing = $check->get_result()->fetch_assoc();

    if ($existing) {
        // Update quantity
        $update = $conn->prepare("UPDATE cart SET quantity = quantity + ? WHERE cart_id = ?");
        $update->bind_param("ii", $quantity, $existing['cart_id']);
        if ($update->execute()) {
            $message = "✅ Product quantity updated in cart.";
        } else {
            $message = "❌ Error updating cart.";
        }
    } else {
        // Insert new cart item
        $insert = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $insert->bind_param("iii", $user_id, $product_id, $quantity);
        if ($insert->execute()) {
            $message = "✅ Product added to cart successfully.";
        } else {
            $message = "❌ Error adding to cart.";
        }
    }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($product['product_name']); ?> - PetzZoo</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background: #f4f6f8;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
        }

        .product-header {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }

        .product-image {
            flex: 1 1 350px;
            text-align: center;
        }

        .product-image img {
            width: 100%;
            max-width: 420px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
        }

        .product-info {
            flex: 1 1 500px;
        }

        .product-info h1 {
            margin-top: 0;
            font-size: 28px;
            color: #222;
        }

        .price-box {
            margin: 15px 0;
        }

        .discounted-price {
            font-size: 24px;
            font-weight: bold;
            color: #28a745;
            margin-right: 15px;
        }

        .original-price {
            text-decoration: line-through;
            color: #888;
        }

        .discount {
            color: #d9534f;
            font-weight: bold;
            margin-left: 10px;
        }

        .desc {
            margin: 20px 0;
            font-size: 15px;
            line-height: 1.6;
        }

        .actions {
            margin-top: 25px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            padding: 12px 22px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-right: 15px;
        }

        .btn-cart {
            background: #28a745;
            color: #fff;
            border: none;
        }

        .btn-cart:hover {
            background: #218838;
        }

        .btn-buy {
            background: #ff5722;
            color: #fff;
            border: none;
        }

        .btn-buy:hover {
            background: #e64a19;
        }

        .back-link {
            display: inline-block;
            margin: 20px 0 0;
            color: #555;
            text-decoration: none;
            font-size: 15px;
        }

        .back-link:hover {
            color: #111;
        }

        /* Rating Stars */
        .stars {
            margin: 12px 0;
        }

        .star {
            font-size: 22px;
            color: #ccc;
            cursor: pointer;
        }

        .star.filled {
            color: gold;
        }

        .success {
            color: green;
            margin: 10px 0;
        }

        .error {
            color: red;
            margin: 10px 0;
        }

        /* Responsive */
        @media(max-width: 768px) {
            .product-header {
                flex-direction: column;
                text-align: center;
            }

            .product-info {
                margin-top: 20px;
            }
        }
    </style>
</head>

<body>
    <?php
    include 'user_nav.php';

    ?>
    <div class="container">
        <?php if (!empty($message)): ?>
            <div class="alert <?php echo (strpos($message, '✅') !== false) ? 'alert-success' : 'alert-error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        <div class="product-header">
            <!-- Product Image -->
            <div class="product-image">
                <img src="../includes/images/<?php echo htmlspecialchars($product['image']); ?>"
                    alt="<?php echo htmlspecialchars($product['product_name']); ?>">
            </div>

            <!-- Product Info -->
            <div class="product-info">
                <h1><?php echo htmlspecialchars($product['product_name']); ?></h1>

                <div class="price-box">
                    <span class="discounted-price">₹<?php echo $product['price'] * 0.8; ?></span>
                    <span class="original-price">₹<?php echo $product['price']; ?></span>
                    <span class="discount">20% OFF</span>
                </div>

                <div class="stars">
                    <span class="star filled">&#9733;</span>
                    <span class="star filled">&#9733;</span>
                    <span class="star filled">&#9733;</span>
                    <span class="star">&#9733;</span>
                    <span class="star">&#9733;</span>
                    <small>(4.0)</small>
                </div>

                <p class="desc"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

                <div class="actions">
                    <form action="" method="POST" class="btn">
                        <button name="add_to_cart" class="btn btn-cart">
                            <i class="ri-shopping-cart-2-line" style="margin-right:6px;"></i> Add to Cart
                        </button>
                    </form>


                </div>
            </div>
        </div>

        <a href="javascript:history.back();" class="back-link">
            ← Back to Products
        </a>
    </div>
    <script>
        function addToCart(productId) {


            fetch("add_to_cart.php", {
                method: "POST",
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: "product_id=" + encodeURIComponent(productId)
            })
                .then(res => res.text())
                .then(data => {
                    if (data === 'added') {
                        updateCartCount();


                    } else if (data === 'not_logged_in') {
                        alert("Please login to add items to your cart.");
                        window.location.href = "../log.php"; // Redirect to login
                    }
                })
                .catch(err => console.error("Error:", err));
        }
        function updateCartCount() {

            fetch("get_cart_count.php")


                .then(res => res.text())

                .then(count => {
                    document.getElementById("cart-count").textContent = count;

                })
                .catch(err => console.error("Error:", err));
        }


        window.onload = updateCartCount;

        function cartLogin() {
            // This variable is set by PHP depending on session status
            var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

            if (isLoggedIn) {
                header("location:cart.php");
                return true; // Proceed to href
            } else {
                alert("Please login to view.");
                header("location:../log.php");
                return false; // Prevent navigation
            }
        }


    </script>
</body>

</html>