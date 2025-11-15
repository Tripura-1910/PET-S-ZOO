<?php

session_start();

include("../includes/db/config.php");

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $sql = mysqli_query($conn, "SELECT name FROM users WHERE user_id = '$user_id'");

    if ($sql && mysqli_num_rows($sql) > 0) {
        $row = mysqli_fetch_array($sql);


    }


}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PetzZoo Search</title>
    <style>
        * {
            text-decoration: none;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f4f4;
        }

        .back-link {
            color: grey;
        }

        .search-container {
            background-color: #fff;
            padding: 20px;
            margin: 30px auto;
            max-width: 900px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .search-bar {
            display: flex;
            margin-bottom: 25px;
        }

        .search-bar input {
            flex: 1;
            padding: 10px;
            border: 2px solid #ccc;
            border-radius: 6px 0 0 6px;
            font-size: 16px;
        }

        .search-bar button {
            padding: 10px 15px;
            background-color: #00b894;
            color: white;
            border: none;
            border-radius: 0 6px 6px 0;
            cursor: pointer;
            font-size: 16px;
        }

        .search-bar button:hover {
            background-color: #019875;
        }

        .categories {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .category-card {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 150px;
            text-align: center;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .category-card:hover {
            transform: scale(1.05);
            background-color: #f9f9f9;
        }

        .category-card span {
            font-weight: bold;
            color: #2d3436;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: transparent;
            z-index: 2000;

        }

        .modal-box {
            width: 90%;
            max-width: 320px;

            margin: 15% auto;
            padding: 24px 28px;
            background: 0px 0px rgba(0, 0, 0, .6);
            border-radius: 8px;
            box-shadow: 0 4px 18px rbga(0, 0, 0, .15);
            text-align: center;
            position: relative;

            justify-items: center;
        }

        .close {
            position: absolute;
            top: 10px;
            right: 14px;
            font-size: 26px;
            cursor: pointer;
            color: white;
        }

        .modal-box img {
            height: 100px;
            width: 100px;
            padding: 14px 6px 3px;
        }

        .modal-box p {
            margin: 0 0 18px;
            color: white;
        }

        .modal-box a {
            padding: 8px 20px;
            border-radius: 4px;
            background: rgb(4, 117, 23);
            color: #fff;
            cursor: pointer;
            text-decoration: none;
            text-transform: uppercase;
            font-family: var(--header-font);
        }

        .modal-box a:hover {
            opacity: .5;
        }

        footer {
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

        a {
            text-decoration: none;
            transition: 0.3s;

        }

        ul {
            list-style: none;


        }

        html,
        body {
            scroll-behavior: smooth;

        }
         @media (width > 540px) {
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
include 'user_nav.php';
    echo "<div class='back-link'><a href='javascript:history.back();' style='color:black'>&larr; Back to Shop</a></div>";
    ?>
    <div class="search-container">

        <form class="search-bar" action="search_results.php" method="GET">
            <input type="text" name="query" placeholder="Search for pets, toys, tanks..." required />
            <button type="submit">🔍</button>
        </form>

        <h3>Browse by Category</h3>
        <div class="categories">
            <!-- Replace with dynamic PHP loop in real code -->
            <div class="category-card" onclick="searchCategory('Dogs')"><span>🐱 Dogs</span></div>
            <div class="category-card" onclick="searchCategory('Cats')"><span>🐱 Cats</span></div>
            <div class="category-card" onclick="searchCategory('Fish')"><span>🐠 Fish</span></div>
            <div class="category-card" onclick="searchCategory('Birds')"><span>🦜 Birds</span></div>
            <div class="category-card" onclick="searchCategory('Decors')"><span>🎁 Decors</span></div>
            <div class="category-card" onclick="searchCategory('Toys')"><span>🧸 Toys</span></div>
            <div class="category-card" onclick="searchCategory('led')"><span>🧽 LED</span></div>
            <div class="category-card" onclick="searchCategory('Tanks')"><span>🐟 Tanks</span></div>
            <div class="category-card"><span><a href="register_complaints.php">Register complaints</a></span></div>
            <div class="category-card"><span><a href="review.php">Review products</a></span></div>
            <!-- Add more if needed -->
        </div>
    </div>

    <div id="profileModal" class="modal">
        <div class="modal-box">
            <span class="close" id="closeModal">&times;</span>
            <?php

            if (isset($_SESSION["user_id"])) {




                $select_user = mysqli_query($conn, "SELECT * FROM `users` WHERE user_id ='$user_id' ") or die('query failed');
                if (mysqli_num_rows($select_user) > 0) {
                    $fetch_user = mysqli_fetch_assoc($select_user);
                }
                ;
            } else {
                $message[] = 'Login first!';
            }
            ?>

            <p><?php echo " Name : " . $row['name']; ?></p>
            <p> email : <span><?php echo $fetch_user['email']; ?></span></p>
            <div class="flex">


                <a href="../user_logout.php?logout=<?php echo $user_id; ?>"
                    onclick="return confirm('Are you sure you want to logout?');" class="delete-btn">logout</a>
            </div>
        </div>

        

        <script>
            function searchCategory(cat) {
                window.location.href = 'search_results.php?query=' + encodeURIComponent(cat);
            }
        </script>


        <script>

            const modal = document.getElementById('profileModal');
            document.getElementById('profileLink').onclick = e => {
                e.preventDefault();
                modal.style.display = 'block';
            };
            document.getElementById('closeModal').onclick = () => modal.style.display = 'none';
            window.onclick = e => {
                if (e.target === modal)
                    modal.style.display = 'none';
            };
        </script>
        
</body>

</html>