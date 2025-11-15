<?php
session_start();
include("../includes/db/config.php"); // Fetch categories
include("user_nav.php");



$user_id = $_SESSION['user_id'] ?? null;

// Handle rating submission

$categories = mysqli_query($conn, "SELECT * FROM categories"); 
$subcategories = mysqli_query($conn, "SELECT * FROM sub_categories");// If category selected
$category_id = isset($_GET['cat']) ? intval($_GET['cat']) : 0;
$subcategory_id = isset($_GET['subcat']) ? intval($_GET['subcat']) : 0;

$subcategoryMap = [];
while($sub = mysqli_fetch_assoc($subcategories)) {
    $subcategoryMap[$sub['category_id']][] = $sub;
}

if ($subcategory_id > 0) {
    $products = mysqli_query($conn, "SELECT * FROM products WHERE sub_category_id = $subcategory_id");
} elseif ($category_id > 0) {
    $products = mysqli_query($conn, "SELECT * FROM products WHERE category_id = $category_id");
} else {
    $products = mysqli_query($conn, "SELECT * FROM products");
}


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
//$cat_query = mysqli_query($conn, "SELECT * FROM categories");

// Filter
//$category_id = $_GET['category'] ?? null;
//$cat_filter = $category_id ? "WHERE category_id = $category_id" : "";
//$product_query = mysqli_query($conn, "SELECT * FROM products");



if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $user_id = $_SESSION['user_id'];

    // Fetch product details
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($product = $result->fetch_assoc()) {

        // ✅ Check stock before adding
        if ($product['stock'] <= 0 || strtolower($product['stock_status']) === 'out of stock') {
            echo "<script>alert('Out of Stock! Cannot add this product to cart.'); window.location.href='pr.php';</script>";
            exit;
        }

        // Check if already in cart
        $check = $conn->prepare("SELECT cart_id FROM cart WHERE user_id = ? AND product_id = ?");
        $check->bind_param("ii", $user_id, $product_id);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            // Already in cart: increment quantity
            $update = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
            $update->bind_param("ii", $user_id, $product_id);
            $update->execute();
        } else {
            // Insert new cart item
            $insert = $conn->prepare(
                "INSERT INTO cart (user_id, product_id, product_name, category_id, price, quantity, image) VALUES (?, ?, ?, ?, ?, 1, ?)"
            );
            $insert->bind_param(
                "iisiis",
                $user_id,
                $product['product_id'],
                $product['product_name'],
                $product['category_id'],
                $product['price'],
                $product['image']
            );
        
           if ($insert->execute()) {
    echo "<script>alert('Product added to cart');window.location.href='pr.php';</script>";
} else {
    echo "<script>alert('Error adding product');window.location.href='pr.php';</script>";
}
        }
        
     

    }
}



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PetzZoo Products</title>

    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />


   <style>
/* ===== Body ===== */
body {
    font-family: 'Poppins', sans-serif;
    background: #f8f9fa;
    margin: 0;
    scroll-behavior: smooth;
}

/* ===== Back Link ===== */
.back-link a {
    display: inline-block;
    margin: 20px 40px;
    padding: 10px 20px;
    background: #4CAF50;
    color: #fff;
    border-radius: 50px;
    font-weight: 500;
    transition: 0.3s;
    text-decoration: none;
}
.back-link a:hover { background: #388E3C; }

/* ===== Cart ===== */
.cart {
    position: fixed;
    top: 83px;
    right: 20px;
    z-index: 1000;
}
.cart-link {
    background: linear-gradient(45deg, #4CAF50, #2e7d32);
    padding: 12px 16px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    color: #fff;
    font-size: 20px;
    text-decoration: none;
    transition: all 0.3s;
}
.cart-link i { font-size: 24px; margin-right: 6px; }
#cart-count {
    background: #ff3d00;
    color: #fff;
    font-size: 12px;
    padding: 3px 6px;
    border-radius: 50%;
    margin-left: 4px;
    font-weight: bold;
}

/* ===== Category Slider ===== */
.category-filter {
    display: flex;
    overflow-x: auto;
    padding: 10px 20px;
    margin: 20px 0;
    background: #fff;
    border-radius: 50px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    scroll-behavior: smooth;
}
.category-filter a {
    margin-right: 12px;
    padding: 10px 18px;
    background: #e9ecef;
    border-radius: 30px;
    text-decoration: none;
    color: #333;
    font-weight: 500;
    transition: 0.3s;
    white-space: nowrap;
}
.category-filter a.active, .category-filter a:hover {
    background: #4CAF50;
    color: #fff;
    transform: scale(1.1);
}

/* ===== Page Title ===== */
.page-title {
    text-align: center;
    font-size: 32px;
    margin-top: 40px;
    color: #333;
}

/* ===== Product Grid ===== */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    padding: 20px 40px;
}

/* ===== Product Card ===== */
.product-card {
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: transform 0.3s, box-shadow 0.3s;
}
.product-card:hover { transform: translateY(-8px); box-shadow: 0 12px 30px rgba(0,0,0,0.12); }

.product-card img {
    width: 100%;
    border-radius: 12px;
    height: 180px;
    object-fit: cover;
    margin-bottom: 12px;
    transition: transform 0.3s;
}
.product-card img:hover { transform: scale(1.05); }

.product-card h3 {
    font-size: 18px;
    margin: 5px 0;
    color: #222;
}

.product-card .desc {
    font-size: 13px;
    margin: 5px 0;
    height: 20px;
    overflow: hidden;
}

.product-card p {
    font-size: 14px;
    margin: 3px 0;
    color: #555;
}

.product-card .price { font-weight: 600; color: #2e7d32; }

.product-card button, .product-card .btn_cart {
    padding: 8px 12px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    background: linear-gradient(45deg,#4CAF50,#2e7d32);
    color: #fff;
    margin-top: 8px;
    font-weight: 500;
    transition: 0.3s;
}
.product-card button:hover, .product-card .btn_cart:hover { background: linear-gradient(45deg,#2e7d32,#4CAF50); transform: scale(1.05); }

.star { color: #ccc; font-size: 16px; }
.star.filled { color: gold; }

/* ===== Footer ===== */
    .footer {
            background-color: var(--primary-color);

            height: max-content;

        }

        .footer__container {
            display: grid;
            gap: 4rem 2rem;
            margin-left: 1rem;
            margin-top: 1rem;
        }

        .footer__logo {
            margin-bottom: 1rem;

        }

        .footer__logo .logo {
            color: var(--white);
        }

        .footer__col p {
            margin-bottom: 2rem;
            color: var(--extra-light);
            opacity: 0.8;
        }

        .footer__socials {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .footer__socials a {
            font-size: 1.5rem;
            color: var(--white);
        }


        .footer__socials a:hover {
            opacity: 0.5;
        }

        .footer__col h4 {
            margin-bottom: 1rem;
            font-size: 1.2rem;
            font-weight: 400;
            color: var(--white);
        }

        .footer__links {
            display: grid;
            gap: 1rem;


        }

        .footer__links a {
            color: var(--extra-light);
            opacity: 0.8;
        }

        .footer__links a:hover {
            opacity: 1;
        }

        .footer__bar {
            padding: 1rem;
            font-size: 0.9rem;
            color: var(--extra-light);
            opacity: 0.8;
            text-align: center;
        }

/* ===== Responsive ===== */
@media(max-width:768px){
    .product-card img { height: 150px; }
    .product-card h3 { font-size: 16px; }
    .product-card p { font-size: 13px; }
}
@media(max-width:480px){
    .product-card img { height: 130px; }
    .category-filter a { font-size: 12px; padding: 6px 10px; }
    .product-grid { padding: 10px; gap: 15px; }
}

    @media (width > 540px) 
    {
         .footer__container {
                grid-template-columns: repeat(2, 1fr);
            }
    }
     @media (width>768px) {
         .footer__container {
                grid-template-columns: repeat(4, 1fr);
            }
     }
</style>

</head>

<body>

    <?php
    echo "<div class='back-link'><a href='javascript:history.back();' style='color:black'>&larr; Back to Shop</a></div>";
    ?>
    <div class="main_product_body">
        <div class="cart">
            <a href="cart.php" class="cart-link" onclick="return cartLogin()">
                <i class="ri-shopping-bag-3-line"></i>
                <span id="cart-count">0</span>
            </a>
        </div>
        <h2 class="page-title">Our Products</h2>

        <!-- Category Filter -->
<div class="category-filter">
    <a href="pr.php" class="<?= ($category_id == 0 && $subcategory_id == 0) ? 'active' : '' ?>">All</a>
    <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
        <a href="pr.php?cat=<?= $cat['category_id'] ?>"
           class="<?= ($category_id == $cat['category_id']) ? 'active' : '' ?>">
           <?= htmlspecialchars($cat['category_name']) ?>
        </a>
    <?php endwhile; ?>
</div>

<!-- Subcategory Filter -->
<div class="category-filter" id="subcat-filter" style="display:<?= $category_id ? 'flex' : 'none' ?>;">
    <a href="pr.php?cat=<?= $category_id ?>" 
       class="<?= ($subcategory_id == 0) ? 'active' : '' ?>">All Subcategories</a>
    <?php 
    if ($category_id > 0 && isset($subcategoryMap[$category_id])): 
        foreach ($subcategoryMap[$category_id] as $sub): ?>
            <a href="pr.php?cat=<?= $category_id ?>&subcat=<?= $sub['sub_category_id'] ?>"
               class="<?= ($subcategory_id == $sub['sub_category_id']) ? 'active' : '' ?>">
               <?= htmlspecialchars($sub['sub_category_name']) ?>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

        <div class="product-grid">
            <?php while ($row = mysqli_fetch_assoc($products)):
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
                <div class="product-card">
                    <img src="../includes/images/<?= $row['image'] ?>" alt="<?= htmlspecialchars($row['product_name']) ?>">

                    <h3><?= htmlspecialchars($row['product_name']) ?></h3>

                    <p class="desc" style=""> <a style="color:green;"
                            href="view_product_details.php?pid=<?= $row['product_id'] ?>" class="view-btn">View
                            Product
                            Details</a></p>
                    <p class="price"><strong>Dicounted Price :</strong> ₹<?= ($row['price'] * 0.8); ?></p>
                    <p class="price"><strong>Price :</strong> ₹<?= $row['price'] ?></p>
                    <p class="price"><strong>Discount :</strong> 20%</p>
                    <p class="price"><strong>Stock :</strong> <?= $row['stock'] ?><span style="color:red;"> left!</span></p>
                    <p class="price"><strong>Stock Status :</strong> <?= $row['stock_status'] ?><span
                            style="color:red;"></span></p>

                    <p><strong>Ratings :</strong>
                        <?php
                        $rounded_avg = round($avg);
                        for ($i = 1; $i <= 5; $i++) {
                            echo '<span class="star ' . ($i <= $rounded_avg ? 'filled' : '') . '">&#9733;</span>';
                        }
                        ?>
                        <small>(<?= $avg ?: '0.0' ?>)</small>
                    </p>
                    <form method="POST" class="d-flex">
              
                        <?php if(isset($_SESSION['user_id'])) : ?>
                                      <input type="hidden" name="product_id" value="<?= $pid ?>">
                        <select name="rating" class="form-select me-2" style="width:auto">
                            
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <option value="<?= $i ?>" <?= ($i == $user_rating) ? 'selected' : '' ?>><?= $i ?> ★
                                </option>
                            <?php endfor; ?>

                        </select>
                        
                        <button type="submit"  class="btn btn-sm btn-primary">Rate</button>
                        <button type="submit" name="add_to_cart" class="btn_cart" value="(<?php echo $row['product_id']; ?>)">Add
                            to cart</button>
                        
                            <?php endif;?>

                    </form>






                </div>
            <?php endwhile; ?>

        </div>



    </div>
    </div>
     <footer class="footer">
        <div class="section__container footer__container">
            <div class="footer__col"><br><br>
                <div class="footer__logo">
                    <a href="#" class="logo">Pet's zoo</a>
                </div>
                <p>
                    Pet's zoo is a pet store that provides a wide variety of pets and pet supplies.Join us to get the
                    best pet care and pet supplies.
                </p>
                <ul class="footer__socials" id="contact">

                    <li><a href="https://www.facebook.com/share/1AkkucjXS8/"><i class="ri-facebook-circle-fill"></i></a>
                    </li>
                    <li><a href="https://wa.me/917909162192"><i class="ri-whatsapp-line"></i></a></li>
                    <li><a href="https://www.instagram.com/petszoo_1621?utm_source=qr&igsh=cXo5a245YXhqcmM3"><i
                                class="ri-instagram-line"></i></a></li>

                </ul>
            </div>
            <div class="footer__col"><br>
                <h4>About</h4>
                <ul class="footer__links">
                    <li><a href="../learnmore.php">About Us</a></li>
                    <li><a href="../policies.html">Policies</a></li>
                    <li><a href="testimonials.php">Testimonials</a></li>
                    <li><a href="../privacystatement.php">Privacy Statement</a></li>
                    <li><a href="../terms.html">Terms of Services</a></li>
                    <li><a href="register_complaints.php" onclick="return checkLogin()">Register Complaints</a>
                    </li>

                </ul>
            </div>
            <div class="footer__col"><br>
                <h4>Help</h4>
                <ul class="footer__links">
                    <li><a href="order_status.php" onclick="return checkLogin1()">Track Order</a></li>
                   <li>
                        <a onclick="return checkLogin2()"
                            href="mail.php<?php echo isset($_SESSION['user_id']) ? '' : '?redirect=../log.php'; ?>">
                            Email Us
                        </a>
                    </li>
                     <li><a href="enquiry.php">Enquiries</a></li>
                    <li><a href="../refund_policy.html">Return & Refund policy</a></li>
                    <li><a href="../refund_policy.html">Cancellation Policy</a></li>



                </ul>
            </div>
            <div class="footer__col"><br>
                <h4>Registered Address</h4>
                <ul class="footer__links">
                    <li><a href="#">Pet's zoo</a></li>
                    <li><a href="#">Near Lakshmi Hospital</a></li>
                    <li><a href="#">Ernakulam District</a></li>
                    <li><a href="#">Piravom</a></li>
                    <li><a href="#">Pincode : 686664</a></li>
                    <li><a href="#">Phone : 7902*****32</a></li>



                </ul>
            </div>

        </div>

        <div class="footer__bar">
            Copyright © 2025 Pet's Zoo(Designed by tripura).All rights reserved.
        </div>

    </footer>
    <script>
        setInterval(function () {
            location.reload();

        }, 120000);
    </script>
    
<script>
/* ===== Animate Cart Icon ===== */
function triggerCartAnimation() {
    const cartLink = document.querySelector('.cart-link');
    if(!cartLink) return;
    cartLink.classList.add('animate');
    setTimeout(()=>cartLink.classList.remove('animate'),500);
}

/* ===== Update Cart Count ===== */
function updateCartCount() {
    fetch("get_cart_count.php")
    .then(res=>res.text())
    .then(count=>{ document.getElementById("cart-count").textContent = count; })
    .catch(err=>console.error(err));
}
window.onload = updateCartCount;

/* ===== Add to Cart with Animation ===== */

/* ===== Add to Cart with Guest Mode Handling ===== */
function addToCart(productId){
    // PHP sets this variable
    var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

    if(!isLoggedIn){
        // Guest mode warning
        alert("You must login/register to add products to cart.");
        window.location.href = "../log.php?redirect=pr.php"; // redirect back to product page after login
        return false;
    }

    // Logged-in users: normal flow
    fetch("add_to_cart.php",{
        method:"POST",
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:"product_id="+encodeURIComponent(productId)
    })
    .then(res=>res.text())
    .then(data=>{
        if(data==='added'){
            updateCartCount();
            triggerCartAnimation();
        } else {
            alert("Error adding product. Try again!");
        }
    }).catch(err=>console.error(err));
}

</script>
    <script>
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