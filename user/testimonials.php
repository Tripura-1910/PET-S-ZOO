<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Testimonials | PetzZoo</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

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






        /* Testimonials styling */

        .testimonials-section {

            padding: 0px 0 50px;
            background: rgb(255, 254, 254);
            object-fit: cover;
            z-index: -1000;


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
            display: flex;
            padding: 60px;
            align-items: center;

            gap: 10px;
            text-transform: uppercase;
            font-size: 1.7rem;
            margin-top: 0;
            color: var(--primary-color);
            font-family: var(--header-font);

        }


        .testimonials-section .little {
            text-align: center;
            margin-bottom: 10px;
            font-size: 25px;
            font-family: "Merriwether";
            font-weight: 800;
            color: var(--text-dark);

        }

        .testimonials-section .little:after {
            content: "";

        }

        .testimonials-section .title::before {
            content: "";
            width: 6px;
            height: 45px;
            display: inline-block;
            gap: 20px;
            border-radius: var(--border-radius-s);
            background: var(--primary-color);
        }

        .testimonials-section .testimonials .user-image {
            width: 200px;
            height: 200px;
            object-fit: cover;
            margin-bottom: 50px;
            border-radius: 5px;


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
</head>

<body>

    <?php include 'user_nav.php'; ?>






    <br>
    <!-- Testimonials section -->
    <section class="testimonials-section" id="testimonials">
        <h2 class="title">Testimonials<br>

        </h2>
        <p class="little">What our customers say!</p>
        <div class="section-content">
            <div class="slider-container swiper-wrapper">
                <div class="slider-wrapper">
                    <ul class="testimonials-list swiper-wrapper">

                        <li class="testimonials swiper-slide">
                            <img src="../includes/images/gou.jpg" alt="" class="user-image">
                            <h3 class="name">Goutham Krishna</h3>
                            <i class="feedback">Very good store. Having more varieties of fishes and accessories.
                                Having
                                good knowledge about the aquarium / fishes / accessories.
                            </i>
                        </li>

                        <li class="testimonials swiper-slide">
                            <img src="../includes/images/anandhu.jpg" alt="" class="user-image">
                            <h3 class="name">Anandhu</h3>
                            <i class="feedback">Excellent store...well maintained tanks and very knowledgeable about
                                fish. Best place to buy fish and dry goods.
                            </i>
                        </li>



                        <li class="testimonials swiper-slide">
                            <img src="../includes/images/dodvin.jpg" alt="" class="user-image">
                            <h3 class="name">Dodvin</h3>
                            <i class="feedback">
                                Its good shop which contains different types of fishes and other aquatic animals I
                                like
                                it very much its good shop for those who have good habit to keep fishes all kinds of
                                other things are also available like filters and heaters and toys and pumps also
                                food
                                and medicines very good shop.
                            </i>
                        </li>
                        <li class="testimonials swiper-slide">
                            <img src="../includes/images/riya2.jpg" alt="" class="user-image">
                            <h3 class="name">Riya Rafeek</h3>
                            <i class="feedback">
                                Its good shop which contains different types of fishes and other aquatic animals I
                                like
                                it very much its good shop for those who have good habit to keep fishes all kinds of
                                other things are also available like filters and heaters and toys and pumps also
                                food
                                and medicines very good shop.
                            </i>
                        </li>
                        <li class="testimonials swiper-slide">
                            <img src="../includes/images/farsana.jpg" alt="" class="user-image">
                            <h3 class="name">Farsana Kareem</h3>
                            <i class="feedback">
                                Its good shop which contains different types of fishes and other aquatic animals I
                                like
                                it very much its good shop for those who have good habit to keep fishes all kinds of
                                other things are also available like filters and heaters and toys and pumps also
                                food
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
    </section>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/scrollreveal"></script>
    <script>

        const scrollRevealOption = {
            distance: "50px",
            origin: "bottom",
            duration: 1000,
        };




        ScrollReveal().reveal(".testimonials-section", {
            duration: 800,
            interval: 100,
            delay: 500,
        });



        // Initialize Swiper

        const swiper = new Swiper('.slider-wrapper', {
            loop: true,
            grabCursor: true,
            spaceBetween: 25,

            // If we need pagination
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
                dynamicBullets: true,
            },

            // Navigation arrows
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },

            // Responsive breakpoints
            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 3
                }
            }
        });



    </script>





    <script>
        setInterval(function () {
            location.reload();

        }, 120000);
    </script>

</body>

</html>