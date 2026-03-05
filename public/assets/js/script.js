// HERO SLIDER
var heroSwiper = new Swiper('.heroSwiper', {
  slidesPerView: 1,
  loop: true,
  autoplay: {
    delay: 3000,
    disableOnInteraction: false
  },
  effect: 'fade',
});

// CATEGORY SLIDER
var categorySwiper = new Swiper('.categorySwiper', {
  slidesPerView: 4,
  spaceBetween: 30,
  loop: true,
  allowTouchMove: true,
  preventClicks: false,
  preventClicksPropagation: false,
  breakpoints: {
    1200:{slidesPerView:4},
    900:{slidesPerView:3},
    600:{slidesPerView:2},
    0:{slidesPerView:1}
  }
});


// OUR COLLECTIONS SLIDER 

var swiper = new Swiper('.collectionSwiper', {
    slidesPerView: 3,
    spaceBetween: 30,
    loop: true,
    autoplay: true,
    breakpoints:{
        1200:{
            slidesPerView:3,
        },
        900:{
            slidesPerView: 2,
        },
        500:{
            slidesPerView: 1,
        },
    },
});

// BLOGS SLIDER 

var swiper = new Swiper('.blogSwiper', {
    slidesPerView: 3,
    spaceBetween: 30,
    loop: true,
    autoplay: true,
    breakpoints:{
        1200:{
            slidesPerView:3,
        },
        900:{
            slidesPerView: 2,
        },
        500:{
            slidesPerView: 1,
        },
    },
});

// FOLLOW US SLIDER 

var swiper = new Swiper('.followSwiper', {
    slidesPerView: 5,
    spaceBetween: 10,
    loop: true,
    autoplay: true,
    breakpoints:{
        1200:{
            slidesPerView:5,
        },
        900:{
            slidesPerView: 3,
        },
        500:{
            slidesPerView: 1,
        },
    },
});

// MIXITUP (products filter)
if (document.querySelector('.product_cards')) {
    mixitup('.product_cards');
}