<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title></title>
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


        .search-bar {
            position: relative;
            height: 36px;
            display: flex;
            align-items: center;
        }

        .search-bar input {
            width: 0;
            padding: 0;
            border: 1px solid #ccc;
            font-size: 14px;
            outline: none;
            transition: width .25s ease, padding .25s ease;
        }


        .search-bar button {
            background: transparent;
            border: none;
            cursor: pointer;
            height: 36px;
            width: 36px;
        }

        .search-bar input:focus,
        .search-bar input:not(:placeholder-shown) {
            width: 180px;
            padding: 0 12px;
        }


        .section_container {
            max-width: var(--max-width);
            margin: auto;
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

        body {
            font-family: "Poppins", sans-serif;
            /* background: url('images/1.jpg');*/
            background-position: center;
            background-attachment: fixed;
            background-size: cover;
            background-repeat: no-repeat;
        }



        nav {
            position: fixed;
            isolation: isolate;
            width: 100%;
            max-width: var(--max-width);
            margin-inline: auto;
            z-index: 9;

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
            z-index: -1;
            transform: translateY(-680px);
        }

        .nav__links.open {

            transform: translateY(0);
        }


        .nav__links a {
            font-weight: 400;
            color: var(--white);

        }

        .nav__search input {
            border: none;
            height: 30px;
        }




        .header__container {
            display: grid;
            overflow: hidden;
        }

        .header_image {
            grid-area: 1/1/2/2;

        }

        .header_image img {
            max-width: 900px;
            height: 550px;
            border-radius: 15px;
            margin-left: auto;
            border: none;


        }

        .header_content {
            grid-area: 1/1/2/2;
            display: flex;
            align-items: center;


        }

        .header_content>div {
            max-width: 500px;
            padding: 4rem 2rem;
            background-color: rgba(255, 254, 254, 0.5);
            backdrop-filter: blur(10px);
            border-radius: 15px;

        }

        .header_content h1 {
            margin-bottom: 1rem;
            font-size: 4rem;
            font-weight: 600;
            font-family: var(--header-font);
            color: var(--primary-color);

        }

        .header_content p {
            font-size: 1.2rem;
            color: var(--text-light);

        }

        .deals__container {
            display: grid;
            gap: 2rem;

        }

        .deals__container span {
            display: inline-block;
            margin-bottom: .5rem;
            font-size: 2rem;

        }

        .deals__container h4 {
            margin-bottom: 0.5rem;
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .deals__container p {
            color: var(--text-light);
        }

        .about__header {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .about__header .section__description {
            max-width: 600px;
        }


        .about__btn {
            width: fit-content;
            padding: .8rem 1.8rem;
            outline: none;
            border: none;
            font-size: 1rem;
            color: var(--white);
            white-space: nowrap;
            background-color: var(--primary-color);
            border-radius: 5px;
            transition: 0.3s;
            cursor: pointer;
            margin-left: 10px;
        }

        .about__content {
            margin-top: 2rem;
            display: grid;
            gap: 2rem;
        }

        .about__grid {
            display: grid;
            gap: 2rem;
        }

        .about__image {
            overflow: hidden;


        }



        .about__card h3 {
            margin-bottom: 0.5rem;
            font-size: 2.5rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-left: 10px;
        }

        .about__card h4 {
            margin-bottom: .5rem;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-left: 10px;
        }

        .about__card p {
            color: var(--text-light);
            margin-left: 10px;
        }

        .product__grid {
            margin-top: 4rem;
            display: grid;
            gap: 1rem;
        }

        .product_card {
            position: relative;
            isolation: isolate;
            padding: 2rem;


        }

        .product_card::before {
            position: absolute;
            content: "";
            top: 0;
            left: 0;
            width: 100%;
            height: 60%;
            background-color: var(--extra-light);
            z-index: -1;
            transition: 0.3s;
        }

        .product_card:hover::before {
            height: 100%;
        }

        .product_card h4 {
            font-size: 1.5rem;
            font-weight: 500;
            color: var(--text-dark);
        }

        .product_card button {
            margin-bottom: 2rem;
            font-size: 1.9rem;
            color: var(--text-light);
        }

        .product_card img {
            max-width: 280px;
            margin-inline: auto;
        }



        .section__description {
            margin-left: 1px;
        }



        /* Testimonials styling */

        .testimonials-section {
            padding: 100px 0 50px;
            background: rgb(255, 254, 254);
            object-fit: cover;

        }

        .testimonials-section .slider-wrapper {
            overflow: hidden;
            margin: 0px 60px 50px;
        }

        .testimonials-section .testimonials {
            display: flex;
            padding: 35px;
            text-align: center;
            flex-direction: column;
            align-items: center;


        }

        .testimonials-section .title {
            text-align: center;
            padding: 60px;
            text-transform: uppercase;
            font-size: 1.7rem;
            margin-top: 0;
            color: var(--primary-color);
            font-family: var(--header-font);

        }

        .title::after {
            content: "";
            width: 80px;
            height: 5px;
            display: block;
            margin: 10px auto 0;
            border-radius: var(--border-radius-s);
            background: var(--primary-color);
        }

        .testimonials-section .testimonials .user-image {
            width: 200px;
            height: 200px;
            object-fit: cover;
            margin-bottom: 50px;
            border-radius: var(--border-radius-circle);

        }

        .testimonials-section .testimonials .name {
            margin-bottom: 16px;
            font-size: var(--font-size-m);
            color: var(--text-dark);
        }

        .testimonials-section .testimonials a {
            color: red;
        }

        .testimonials-section .testimonials .feedback {
            line-height: 25px;
            color: var(--text-light);
        }

        .testimonials-section .swiper-pagination-bullet {
            width: 12px;
            height: 12px;
            opacity: 1;
            background-color: rgb(8, 91, 20);
        }

        .testimonials-section .swiper-pagination-bullet:hover {
            background: rgb(46, 73, 6);
        }

        .testimonials-section .swiper-slide-button {
            margin-top: -50px;
            color: #10861a;
            transition: 0.3s ease;
        }

        .testimonials-section .swiper-slide-button:hover {
            color: rgb(46, 73, 6);
        }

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

        @media (width > 540px) {
            .deals__container {
                grid-template-columns: repeat(2, 1fr);
            }

            .about__grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .product__grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer__container {
                grid-template-columns: repeat(2, 1fr);
            }

        }



        @media (width>768px) {
            nav {
                position: static;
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



            .header__container {
                padding-top: 0;
            }

            .deals__container {
                grid-template-columns: repeat(3, 1fr);
            }

            .deals__card:nth-child(1) {
                grid-column: 1/4;
            }

            .about__header {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }

            .about__content {
                grid-template-columns: repeat(2, 1fr);
                align-items: center;
            }

            .about__image {
                grid-area: 1/2/2/3;
            }

            .product__grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .footer__container {
                grid-template-columns: repeat(4, 1fr);
            }

        }

        @media screen (width > 1024px) {
            .deals__container {
                grid-template-columns: repeat(4, 1fr);
            }

            .deals__card:nth-child(1) {
                grid-column: unset;
            }

            .about__grid {
                gap: 4rem 2rem;
            }


        }

        @media screen and (max-width:900px) {

            .testimonials-section {

                width: 100%;
            }

            .testimonials-section .section-content {


                width: 100%;

            }


            .testimonials-section .section-content .slider-container {
                width: 100%;

            }

            .testimonials-section .section-content .slider-container .swiper-slide-button {
                display: none;
            }
        }
    </style>

    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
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
            <li><a href="#about"><i class="ri-questionnaire-line"></i>About</a></li>
            <li><a href="#contact"><i class="ri-contacts-book-3-line"></i>Contact</a></li>
            <li>

            </li>
        </ul>







    </nav>
    <header class="section__container header__container" id="home">
        <div class="header_image">
            <img src="includes/pics/img2.jpg" alt="header">
        </div>
        <div class="header_content">
            <div>
                <h1>WELCOME TO PET'S ZOO ONLINE SERVICES.</h1>
                <p>We provide better service & quality products.We value our customers.</p>
            </div>
        </div>
    </header>

    <section class="section__container deals__container">
        <div class="deals__card">
            <h2 class="section_header">Hot🔥deals for you</h2>
            <p>Online shopping for retail sales direct to consumers</p>

        </div>
        <div class="deals__card">
            <span><i class="ri-cash-line"></i></span>
            <h4>2% discount</h4>
            <p>Earn a 2% discount on every purchases above Rs.2000!</p>
        </div>

        <div class="deals__card">
            <span><i class="ri-calendar-schedule-line"></i></span>
            <h4>30 day terms</h4>
            <p>Take advantage of our 30-day payment terms,completely interest-free!</p>
        </div>

        <div class="deals__card">
            <span><i class="ri-money-rupee-circle-line"></i></span>
            <h4>Save money</h4>
            <p>Discover unbeatable prices and save big money on top-quality products!</p>
        </div><br>
    </section>
    <section class="section__container about__container" id="about">
        <div class="about__header">
            <div>
                <h2 class="section_header">About us</h2>
                <p class="section__description">Pet'szoo is a new way of doing aquatic business. We’ve learned that our
                    customers are environmentally friendly, price conscious and want high-quality fish and products.
                    Most would say that those three things are mutually exclusive. However, with the support of our
                    customers, we strive to meet these needs.</p>
            </div>
            <a href="learnmore.php"><button class="about__btn">Learn More</button></a>

        </div>
        <div class="about__content">
            <div class="about__image">
                <img src="includes/pics/shop.jpg" alt="" height="650px">
            </div>
            <div class="about__grid">
                <div class="about__card">

                    <h3>1.</h3>
                    <h4>Who are we</h4>
                    <p>
                        The Petshop is the leading specialist retailer of pet goods, accessories and aquatics in the
                        Ernakulam. Founded in 2023 by Samuel T Thomas and Sarath T Thomas, the company grew from their
                        small villa piravom into the largest retailer of pet food and supplies in the region. </p>
                </div>
                <div class="about__card">

                    <h3>2.</h3>
                    <h4>Fast and Convenient Delivery</h4>
                    <p>
                        Your time is important to us. That is why we offer door-to-door delivery across the India, seven
                        days a week.

                        Enjoy free deliveries on orders with Rs.1000 or above. Pay online or cash at your door. Ordering
                        all your furry friend’s favourite things has never been this easy!</p>
                </div>
                <div class="about__card">

                    <h3>3.</h3>
                    <h4>Exclusive Brands</h4>
                    <p>
                        We understand the relationship you have with your pet, which is why as a rule we do not cut
                        corners or disregard the need for high-quality products and risk their well-being. Our range of
                        pet products includes a large variety of pet food, toys, healthcare, supplements, grooming and
                        other accessories. With our selection of exclusive brands and products, we strive to fulfil all
                        the requirements for both you and your pet whether by pet breed, size, age and more.

                        Royal Canin, Trixie, Lily’s Kitchen, Danish Design, Mutts & Hounds, Green & Wilds, Taste of the
                        Wild, Orijen and Ziwi Peak are just a few of the well-known brands we have in our range of 500+
                        brands.
                    </p>
                </div>
                <div class="about__card">

                    <h3>4.</h3>
                    <h4>Aquatic Experts</h4>
                    <p>
                        Our extensive knowledge and experience make us a trusted resource for the aquatics community in
                        the Kerala and beyond. We can design, engineer and install your dream aquarium. Our team of
                        specialists can create a unique aquarium paradise in any available space, one that will satisfy
                        you and your aquatic species.

                        If you are interested in acquiring unique aquatic species like freshwater and marine water
                        fishes, corals and reef, drop by any of our stores. We maintain regular shipments of rare and
                        exotic fish that are ethically sourced from all over the world. Contact us if you would like to
                        learn more about some of the amazing creatures that could find their new home in your aquarium.
                    </p>
                </div>
            </div>

        </div>
    </section><br><br><br>

    <section class="section__container product__container" id="product">
        <h2 class="section_header">Categories</h2>
        <div class="product__grid">
            <div class="product_card">
                <h4>FISH'S</h4>

                <img src="includes/pics/fishs.jpg">
            </div>
            <div class="product_card">
                <h4>BIRDS</h4>

                <img src="includes/pics/conure.jpg">
            </div>
            <div class="product_card">
                <h4>CAGES</h4>

                <img src="includes/pics/cages.jpg">
            </div>
            <div class="product_card">
                <h4>FILTERS</h4>

                <img src="includes/pics/filters.jpg" alt="">
            </div>
            <div class="product_card">
                <h4>TANKS</h4>

                <img src="includes/pics/tanks.jpg">
            </div>
            <div class="product_card">
                <h4>DOG PRODUCTS</h4>

                <img src="includes/pics/dogproducts.jpg">
            </div>
            <div class="product_card">
                <h4>CAT PRODUCTS</h4>

                <img src="includes/pics/catproducts.jpg" alt="">
            </div>
            <div class="product_card">
                <h4>LED'S</h4>

                <img src="includes/pics/leds.jpg" alt="">
            </div>
            <div class="product_card">
                <h4>TOYS</h4>

                <img src="includes/pics/toys2.jpg" alt="">
            </div>

            <div class="product_card">
                <h4>DECORS</h4>

                <img src="includes/pics/decors.jpg">
            </div>
            <div class="product_card">
                <h4>LIVE PLANTS</h4>

                <img src="includes/pics/plants.jpg">
            </div>
            <div class="product_card">
                <h4>DRIFT WOOD & STONES</h4>

                <img src="includes/pics/drift1.jpg">
            </div>
        </div>
    </section>
    <section class="section__container about__container" id="about">
        <div class="about__header">

            <a href="user/pr.php"><button class="about__btn">View Our Products</button></a>

        </div>



    </section>



    <!-- Testimonials section -->
    <section class="testimonials-section" id="testimonials">
        <h2 class="title">Testimonials</h2>
        <div class="section-content">
            <div class="slider-container swiper-wrapper">
                <div class="slider-wrapper">
                    <ul class="testimonials-list swiper-wrapper">

                        <li class="testimonials swiper-slide">
                            <img src="includes/images/dodvin.jpg" alt="" class="user-image">
                            <h3 class="name">Dodvin</h3>
                            <i class="feedback">Very good store. Having more varieties of fishes and accessories. Having
                                good knowledge about the aquarium / fishes / accessories.
                            </i>
                        </li>

                        <li class="testimonials swiper-slide">
                            <img src="includes/images/anandhu.jpg" alt="" class="user-image">
                            <h3 class="name">Anandhu</h3>
                            <i class="feedback">Excellent store...well maintained tanks and very knowledgeable about
                                fish. Best place to buy fish and dry goods.
                            </i>
                        </li>

                        <li class="testimonials swiper-slide">
                            <img src="includes/images/farsana.jpg" alt="" class="user-image">
                            <h3 class="name">Farsana Kareem</h3>
                            <i class="feedback">Great selection of plants and fish. Price on affordable side.

                            </i>
                        </li>

                        <li class="testimonials swiper-slide">
                            <img src="includes/images/riya2.jpg" alt="" class="user-image">
                            <h3 class="name">Riya Shafeek</h3>
                            <i class="feedback">
                                Its good shop which contains different types of fishes and other aquatic animals I like
                                it very much its good shop for those who have good habit to keep fishes all kinds of
                                other things are also available like filters and heaters and toys and pumps also food
                                and medicines very good shop.
                            </i>
                        </li>

                    </ul>

                    <div class="swiper-pagination"></div>
                    <div class="swiper-slide-button
swiper-button-prev"></div>
                    <div class="swiper-slide-button
swiper-button-next"></div>

                </div>
            </div>
        </div>
    </section><br><br>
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
                    <li><a href="learnmore.php">About Us</a></li>
                    <li><a href="policies.html">Policies</a></li>
                    <li><a href="user/testimonials.php">Testimonials</a></li>
                    <li><a href="privacystatement.php">Privacy Statement</a></li>
                    <li><a href="terms.html">Terms of Services</a></li>
                   

                </ul>
            </div>
            <div class="footer__col"><br>
                <h4>Help</h4>
                <ul class="footer__links">
                    <li><a href="user/order_status.php" onclick="return checkLogin1()">Track Order</a></li>
                    <li>
                        <a onclick="return checkLogin2()"
                            href="user/mail.php<?php echo isset($_SESSION['user_id']) ? '' : '?redirect=log.php'; ?>">
                            Email Us
                        </a>
                    </li>
                    <li><a href="user/enquiry.php">Enquiries</a></li>
                    <li><a href="refund_policy.html">Return & Refund policy</a></li>
                    <li><a href="user/register_complaints.php" onclick="return checkLogin()">Register Complaints</a>
                    </li>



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

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="includes/script/menu.js"></script>




    <script>
        function checkLogin() {
            // This variable is set by PHP depending on session status
            var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

            if (isLoggedIn) {
                header("location:user/register_complaints.php");
                return true; // Proceed to href
            } else {
                alert("Please login to register a complaint.");
                header("location:log.php");

                return false; // Prevent navigation
            }
        }
        function checkLogin1() {
            // This variable is set by PHP depending on session status
            var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

            if (isLoggedIn) {
                header("location:user/order_status.php");
                return true; // Proceed to href
            } else {
                alert("Please login to view.");

                return false; // Prevent navigation
            }
        }
        function checkLogin2() {
            // This variable is set by PHP depending on session status
            var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

            if (isLoggedIn) {
                header("location:user/mail.php");
                return true; // Proceed to href
            } else {
                alert("Please login to send Email");
                header("location:../log.php");

                return false; // Prevent navigation
            }
        }

        function checkLogin3() {
            // This variable is set by PHP depending on session status
            var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

            if (isLoggedIn) {
                header("location:user/cart.php");
                return true; // Proceed to href
            } else {
                alert("Please login to view.");
                header("Refresh: 5; url=log.php");
                return false; // Prevent navigation
            }
        }
        function checkLogin4() {
            // This variable is set by PHP depending on session status
            var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

            if (isLoggedIn) {
                header("location:user/user_orders.php");
                return true; // Proceed to href
            } else {
                alert("Please login to view.");
                header("Refresh: 5; url=log.php");
                return false; // Prevent navigation
            }
        }
    </script>

</body>

</html>