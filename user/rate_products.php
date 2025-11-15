<?php
session_start();
include("../includes/db/config.php");

// Get logged-in user ID
$user_id = $_SESSION['user_id'] ?? null;

// Handle rating submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rating'], $_POST['product_id']) && $user_id) {
    $rating = (int) $_POST['rating'];
    $product_id = (int) $_POST['product_id'];
    $stmt = $conn->prepare("INSERT INTO ratings (user_id, product_id, rating) VALUES (?, ?, ?)
                            ON DUPLICATE KEY UPDATE rating = ?");
    $stmt->bind_param("iiii", $user_id, $product_id, $rating, $rating);
    $stmt->execute();
    $stmt->close();
}

// Get categories
$cat_query = mysqli_query($conn, "SELECT * FROM categories");

// Filter
$category_id = $_GET['category'] ?? null;
$cat_filter = $category_id ? "WHERE category_id = $category_id" : "";
$product_query = mysqli_query($conn, "SELECT * FROM products $cat_filter");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Products Ratings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .product-card {
            border: 1px solid #ccc;
            padding: 15px;
            margin: 10px;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }



        .product-card {
            background-color: #fff;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: 0.3s;
        }

        .product-card:hover {
            transform: scale(1.02);
        }

        .product-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .product-card h3 {
            font-size: 18px;
            margin: 5px 0;
            color: #222;
        }

        .product-card p {
            font-size: 14px;
            color: #555;
            margin: 4px 0;
        }

        .product-card .desc {
            height: 40px;
            overflow: hidden;
            font-size: 13px;
        }

        .product-card button {
            padding: 8px 12px;
            background-color: #28a745;
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .product-card button:hover {
            background-color: #218838;
        }


        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }

        .star {
            color: #ccc;
            font-size: 18px;
            cursor: pointer;
        }

        .star.filled {
            color: gold;
        }

        /* Responsive */
        @media screen and (max-width: 768px) {
            .product-card img {
                height: 150px;
            }

            .product-card h3 {
                font-size: 16px;
            }

            .product-card p {
                font-size: 13px;
            }
        }

        @media screen and (max-width: 480px) {
            .product-card img {
                height: 130px;
            }

            .product-card {
                padding: 10px;
            }

            .category-filter a {
                font-size: 13px;
                padding: 6px 10px;
            }
        }
    </style>
</head>

<body>
    <?php
    include 'user_nav.php';

    ?>
    <div class="container mt-4">

        <h2 class="mb-4">Product Ratings</h2>

        <!-- Category Filter -->
        <form method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <select name="category" class="form-select" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        <?php while ($cat = mysqli_fetch_assoc($cat_query)): ?>
                            <option value="<?= $cat['category_id'] ?>" <?= ($cat['category_id'] == $category_id) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['category_name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
        </form>

        <!-- Products -->
        <div class="product-grid">
            <div class="row">
                <?php while ($row = mysqli_fetch_assoc($product_query)):
                    $pid = $row['product_id'];

                    // Average rating
                    $avg_result = mysqli_query($conn, "SELECT ROUND(AVG(rating),1) as avg_rating FROM ratings WHERE product_id = $pid");
                    $avg = mysqli_fetch_assoc($avg_result)['avg_rating'] ?? 0;

                    // User rating
                    $user_rating = 0;
                    if ($user_id) {
                        $ur = mysqli_query($conn, "SELECT rating FROM ratings WHERE product_id = $pid AND user_id = $user_id");
                        if ($ur_row = mysqli_fetch_assoc($ur)) {
                            $user_rating = $ur_row['rating'];
                        }
                    }
                    ?>
                    <div class="col-md-4">
                        <div class="product-card">
                            <img src="../includes/images/<?= htmlspecialchars($row['image']) ?>" class="product-image mb-2">
                            <h5><?= htmlspecialchars($row['product_name']) ?></h5>
                            <p><strong>Rate:</strong> ₹<?= $row['price'] ?></p>
                            <p class="price"><strong>Dicounted Price :</strong> ₹<?= ($row['price'] * 0.8); ?></p>
                            <p>
                                <?php
                                $rounded_avg = round($avg);
                                for ($i = 1; $i <= 5; $i++) {
                                    echo '<span class="star ' . ($i <= $rounded_avg ? 'filled' : '') . '">&#9733;</span>';
                                }
                                ?>
                                <small>(<?= $avg ?: '0.0' ?>)</small>
                            </p>

                            <?php if ($user_id): ?>
                                <form method="POST" class="d-flex">
                                    <input type="hidden" name="product_id" value="<?= $pid ?>">
                                    <select name="rating" class="form-select me-2" style="width:auto">
                                        <option value="">Rate</option>
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <option value="<?= $i ?>" <?= ($i == $user_rating) ? 'selected' : '' ?>><?= $i ?> ★
                                            </option>
                                        <?php endfor; ?>

                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Rate</button>

                                    <button onclick="addToCart(<?php echo $row['product_id']; ?>)">Add
                                        to cart</button>

                                </form>
                            <?php else: ?>
                                <p><em>Login to rate this product</em></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
    <script>
        console.log("cart_script.js loaded");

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




    </script>
</body>

</html>