<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Merriweather:ital,opsz,wght@0,18..144,300..900;1,18..144,300..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');


        :root {
            --primary-color: #03310bff;
            --secondary-color: rgba(247, 247, 249, 1);
            --text-dark: #131212ff;
            --text-light: #3c3c3cff;
            --extra-light: #f5f6f5;
            --white: #ffffff;
            --max-width: 1500px;
            --header-font: "Merriweather", serif;



            /* Border radius */
            --border-radius-s: 8px;
            --border-radius-m: 30px;
            --border-radius-circle: 50%;

            /* Font size */
            --font-size-s: 0.9rem;
            --font-size-n: 1rem;
            --font-size-m: 1.12rem;
            --font-size-l: 1.5rem;
            --font-size-xl: 2rem;
            --font-size-xxl: 2.3rem;

            /* Font weight */
            --font-weight-normal: 400;
            --font-weight-medium: 500;
            --font-weight-semibold: 600;
            --font-weight-bold: 700;



        }

        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
         

        }

        .section_container {
            max-width: var(--max-width);
            margin: 0;
            padding: 5rem 1rem;
        }

        .section_header {
            margin-bottom: 1rem;
            font-size: 2.5rem;
            font-weight: 600;
            font-family: var(--header-font);
            color: var(--primary-color);
        }

        .section_description {
            font-size: 1.1rem;
            color: var(--text-light);
        }

        .logo {
            font-size: 2rem;
            font-weight: 600;
            font-family: var(--header-font);

        }

        img {
            display: flex;
            width: 100%;
            border-radius: 20px;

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


        nav {
            margin-right: 80;
            position: relative;
            isolation: isolate;
            width: 100%;
            max-width: var(--max-width);
            margin-inline: auto;
            z-index: 10;

        }

        .nav_header {
            padding: 1rem;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: var(--primary-color);

        }

        .nav_logo .logo {
            color: var(--white);
        }



        .nav__menu__btn {
            font-size: 1.5rem;
            color: var(--white);
            cursor: pointer;
        }

        .nav__links {
            display: flex;
            flex-direction: column;
            background-color: rgba(1, 32, 6, 1);
            position: absolute;
            top: 65px;
            left: 0;
            width: 100%;
            padding: 2rem;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            transition: 0.5s;
              z-index: 3000;
            transform: translateY(-650px);
        }

        .nav__links.open {

            transform: translateY(0);
        }


        .nav__links a {
            font-weight: 400;
            color: var(--white);

        }








        @media (width>768px) {
            nav {
                position: isolate;
                padding: 2rem 1rem;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 2rem;
            }






            .nav_header {
                flex: 1;
                padding: 0;
                background-color: transparent;
            }

            .nav__menu__btn {
                display: none;
            }

            .nav_logo .logo {
                color: var(--primary-color);
                border-radius: 20px;
            }

            .nav__links {
                position: static;
                padding: 0;
                width: fit-content;
                flex-direction: row;
                gap: 3rem;
                background-color: transparent;
                transform: none;

            }

            .nav__links a {
                color: var(--text-dark);

            }

            .nav__links a:hover {
                color: var(--primary-color);
            }
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">

</head>

<body>


    <nav>
        <div class="nav_header">
            <div class="nav_logo">
                <i class="fa-light fa-fish-fins"></i>
                <a href="#" class="logo">Pet's zoo</a>
            </div>

            <div class="nav__menu__btn" id="menu-btn">
                <i class="ri-menu-line" id="i"></i>
            </div>
        </div>
        <ul class="nav__links" id="nav-links">
             <?php if(isset($_SESSION['user_id'])) : ?>
                <li><a href="user_profile.php"><i class="ri-user-2-fill"></i>Profile</a></li>
                <?php endif; ?>
            <li><a href="../index.php"><i class="ri-home-smile-line"></i>Home</a></li>
            <?php if(isset($_SESSION['user_id'])) : ?>
         
            <li><a href="cart.php" onclick="return checkLogin3()"><i class="ri-shopping-cart-line"></i>Cart</a>
            </li>
             <li><a href="user_orders.php" onclick="return checkLogin4()"><i class="ri-list-unordered"></i>My
                    orders</a></li>
                   
                  
                    <?php else: ?>
                        <li><a href="../log.php"><i class="ri-login-box-line"></i>Login</a></li>
            <?php endif; ?>
           
            <li><a href="search.php"><i class="ri-search-eye-line"></i>Search</a></li>
            


           
            <li><a href="pr.php"><i class="ri-product-hunt-line"></i>Products</a></li>
            <li><a href="../learnmore.php"><i class="ri-questionnaire-line"></i>About</a></li>
            <li><a href="../index.php#contact"><i class="ri-contacts-book-3-line"></i>Contact</a></li>
           
        </ul>







    </nav>


    <script>
        console.log("menu.js loaded");

        const menuBtn = document.getElementById("menu-btn");
        const navLinks = document.getElementById("nav-links");
        const menuBtnIcon = menuBtn.querySelector("i");

        menuBtn.addEventListener("click", (e) => {
            navLinks.classList.toggle("open");
            const isOpen = navLinks.classList.contains("open");
            menuBtnIcon.setAttribute("class", isOpen ? "ri-close-line" : "ri-menu-line");
        });

        navLinks.addEventListener("click", (e) => {
            navLinks.classList.remove("open");
            menuBtnIcon.setAttribute("class", "ri-menu-line");
        });

    </script>


    <script>
        function checkLogin1() {
            // This variable is set by PHP depending on session status
            var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

            if (isLoggedIn) {
                header("location:user/cart.php");
                return true; // Proceed to href
            } else {
                alert("Please login to view.");
                header("Refresh: 5; url=../log.php");
                return false; // Prevent navigation
            }
        }
        function checkLogin2() {
            // This variable is set by PHP depending on session status
            var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

            if (isLoggedIn) {
                header("location:user/user_orders.php");
                return true; // Proceed to href
            } else {
                alert("Please login to view.");
                header("Refresh: 5; url=../log.php");
                return false; // Prevent navigation
            }
        }


    </script>

</body>


</html>