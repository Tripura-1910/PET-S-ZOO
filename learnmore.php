<?php
session_start();


?>

<!DOCTYPE html>
<html>

<head>
    <title>About Us </title>

    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&display=swap');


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
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "PT Serif", serif;

        }

        .container {
            width: 100%;
            overflow: hidden;

        }

        .about-section {
            width: 80%;
            margin: auto;
        }

        .about-section .about-title {
            width: 60%;
            text-align: center;
            margin: auto;
            margin-top: 70px;
        }

        .about-section .about-title h1 {
            color: #01300c;
            font-size: 45px;
            margin-top: 30px;
            font-weight: 700;
        }



        .about-section .about-title p {
            color: #01300c;
            font-size: 18px;
            line-height: 1.5;
        }


        .content {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: auto;
        }

        .content .card {
            flex: 1;
            margin: 20px 40px;
        }

        .content .card img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }



        .content .card h3 {
            font-size: 26px;
            color: #01300c;
        }

        .content .card h4 {
            font-size: 17px;
            margin-top: 20px;
            text-align: left;
        }

        .content .card p {
            font-size: 15px;
            margin-top: 15px;
            color: #01300c;
            line-height: 1.5;
        }

        .footer__socials {
            display: flex;
            align-items: center;
            gap: 1rem;
            list-style: none;
            justify-content: center;
        }

        .footer__socials a {
            font-size: 1.5rem;
            color: rgb(2, 47, 2);
            text-decoration: none;

        }


        .footer__bar {
            padding: 1rem;
            font-size: 0.9rem;
            color: rgb(1, 57, 1);
            opacity: 0.8;
            text-align: center;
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


.logo {
            font-size: 2rem;
            font-weight: 600;
            font-family: var(--header-font);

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

        @media screen and (max-width:768px) {
            .content {
                flex-direction: column;
            }

        }
    </style>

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
                <li><a href="user/user_profile.php"><i class="ri-user-2-fill"></i>Profile</a></li>
                <?php endif; ?>
            <li><a href="index.php"><i class="ri-home-smile-line"></i>Home</a></li>
            <?php if(isset($_SESSION['user_id'])) : ?>
            
            <li><a href="user/cart.php" onclick="return checkLogin3()"><i class="ri-shopping-cart-line"></i>Cart</a>
            </li>
             <li><a href="user/user_orders.php" onclick="return checkLogin4()"><i class="ri-list-unordered"></i>My
                    orders</a></li>
                   
                  
                    <?php else: ?>
                        <li><a href="log.php"><i class="ri-login-box-line"></i>Login</a></li>
            <?php endif; ?>
           
            <li><a href="user/search.php"><i class="ri-search-eye-line"></i>Search</a></li>
            


           
            <li><a href="user/pr.php"><i class="ri-product-hunt-line"></i>Products</a></li>
            <li><a href="learnmore.php"><i class="ri-questionnaire-line"></i>About</a></li>
            <li><a href="index.php#contact"><i class="ri-contacts-book-3-line"></i>Contact</a></li>
            
        </ul>







    </nav>

    <div class="container">
       
        <div class="about-section">
            <div class="about-title">
                <h1>Our Story</h1>
                <p>Pet's zoo was born out of a love for animals and the lack of affordable pet care
                    options in our area. We're two
                    brothers who turned shared passion for aquariums and aquatic life into something real.In 2023,we
                    opened
                    our small shop with a simple dream
                    -to bring the beauty of exotic fish and aquascaping to our local community.What began as a mini
                    setup
                    with just a few tanks and basic supplies
                    has grown into a vibrant little space filled with life, color, and curiosity.We focus on every kind
                    of
                    and healthy exotic fish,thoughtfully
                    designed aquascapes, and all the essentials a fish lover or petlover needs.While we're still growing
                    ,
                    every step forward is driven by love for what we
                    do and the joy of helping others create their own underwater worlds. At Pet's Zoo, it's not just
                    about selling products - it's about helping others experience the same
                    excitement and
                    wonder they've always felt when building a thriving petslife and underwater world.</p>
            </div>
            <div class="content">
                <div class="card">
                    <img src="includes/pics/scape.jpg">
                    <h4>Our Mission</h4>
                    <p>To inspire and support every aquascaping enthusiast and fish lover by providing
                        healthy exotic fish, quality accessories, and personalized guidance -all
                        from a shop built with passion, care, and trust.</p>
                </div>
                <div class="card">
                    <img src="includes/pics/scape1.jpg">
                    <h4>Our Vision</h4>
                    <p>To grow into a trusted destination for aquarium hobbyists across Kerala and
                        beyond,known for rare aquatic life, beautiful aquascapes, and a deep commitment to quality,
                        service, and the love of the underwater world.</p>
                </div>
                <div class="card">
                    <img src="includes/pics/owners.jpg">
                    <h4>Meet the founders</h4>





                    <p> Samuel & Sarath T Thomas -we both share a lifelong love
                        for aquatic life and pets.What began as a personal hobby quickly turned into a passion project,
                        and in
                        2023, we decided to bring our vision to life by opening
                        a small,dedicated pet shop focused more on aquatic lifes, aquascapings, and other pets.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <ul class="footer__socials" id="contact">
            <li><a href="https://www.facebook.com/share/1AkkucjXS8/"><i class="ri-facebook-circle-fill"></i></a>
            </li>
            <li><a href="https://wa.me/917909162192"><i class="ri-whatsapp-line"></i></a></li>
            <li><a href="https://www.instagram.com/petszoo_1621?utm_source=qr&igsh=cXo5a245YXhqcmM3"><i
                        class="ri-instagram-line"></i></a></li>

        </ul>
        <div class="footer__bar">
            Copyright © 2025 Pet's Zoo(Designed by tripura).All rights reserved.
        </div>
    </footer>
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
</body>

</html>