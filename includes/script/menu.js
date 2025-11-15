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








const scrollRevealOption = {
    distance: "50px",
    origin: "bottom",
    duration: 1000,
};

ScrollReveal().reveal(".header_image img", {
    ...scrollRevealOption,
    origin: "right",

});

ScrollReveal().reveal(".header_content div", {
    duration: 1000,
    delay: 500,
});

ScrollReveal().reveal("header_content h1", {
    ...scrollRevealOption,
    delay: 1000,
});

ScrollReveal().reveal(".header_content p", {
    ...scrollRevealOption,
    delay: 1400,
});

ScrollReveal().reveal(".deals__card", {
    ...scrollRevealOption,
    interval: 500,
});

ScrollReveal().reveal(".about__image img", {
    ...scrollRevealOption,
    origin: "right",

});

ScrollReveal().reveal(".about__card", {
    duration: 1000,
    interval: 500,
    delay: 500,
});

ScrollReveal().reveal(".about__header", {
    duration: 2000,
    interval: 1000,
    delay: 500,
});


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


