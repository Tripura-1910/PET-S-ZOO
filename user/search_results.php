<?php
session_start();
include("../includes/db/config.php");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Search Results | PetzZoo</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h2 {
            text-align: center;
            color: #4CAF50;
            margin-bottom: 40px;
        }

        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.6);
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card-content {
            padding: 20px;
        }

        .card-content h3 {
            margin: 0 0 10px;
            font-size: 1.2rem;
            color: #333;
        }

        .price {
            font-weight: bold;
            color: #FF5722;
            margin-bottom: 15px;
        }

        .view-btn {
            display: inline-block;
            text-decoration: none;
            color: white;
            background-color: #4CAF50;
            padding: 10px 20px;
            border-radius: 25px;
            transition: background-color 0.3s ease;
        }

        .view-btn:hover {
            background-color: #388E3C;
        }

        .back-link {
            display: block;
            margin-top: 30px;
            text-align: center;
        }

        .back-link a {
            text-decoration: none;
            color: #555;
            font-size: 1rem;
        }

        .no-results {
            text-align: center;
            margin: 50px 0;
            font-size: 1.2rem;
            color: #888;
        }
    </style>
</head>

<body>
    <div class="container">

        <?php



        if (isset($_GET['query'])) {
            $query = trim($_GET['query']);
            if ($query === '') {
                echo "<script>alert('Please enter a search term');window.history.back();</script>";
                exit;
            }

            $search = mysqli_real_escape_string($conn, $query);

            $sql = "SELECT * FROM products WHERE product_name LIKE '%$search%' OR description LIKE '%$search%' OR product_id LIKE '%$search%'";
            $result = mysqli_query($conn, $sql);

            echo "<h2>Search Results for: <em>" . htmlspecialchars($query) . "</em></h2>";



            if (mysqli_num_rows($result) > 0) {
                echo "<div class='results-grid'>";
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<div class='card'>";
                    echo "<img src='../includes/images/" . htmlspecialchars($row['image']) . "' alt='" . htmlspecialchars($row['product_name']) . "'>";
                    echo "<div class='card-content'>";
                    echo "<h3>" . htmlspecialchars($row['product_name']) . "</h3>";
                    echo "<div class='price'>₹" . htmlspecialchars($row['price']) . "</div>";
                    echo "<a class='view-btn' href='view_product_details.php?pid=" . $row['product_id'] . "'>View Details</a>";
                   
                    echo '<form method="POST" action="add_to_cart.php">
                         <input type="hidden" name="product_id" value="' . $row['product_id'] . '">
                         <input type="hidden" name="add_to_cart" value="1">
                         <button type="submit" class="view-btn">Add to Cart</button>
                         </form>';

                   
                    
                    echo "</div></div>";
                }
                echo "</div>";
            } else {
                echo "<p class='no-results'>No products found matching your search.</p>";
            }

            echo "<div class='back-link'><a href='javascript:history.back();'>&larr; Back to Search</a></div>";
        }
        ?>
    </div>
</body>

</html>