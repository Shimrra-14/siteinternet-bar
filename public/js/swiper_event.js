let swiperInstance = null;
let resizeTimeout = null;

function initSwiper() {
  if (swiperInstance) {
    return;
  }

  swiperInstance = new Swiper(".event-swiper", {
    loop: true,
    grabCursor: true,
    autoplay: {
      delay: 7000,
      disableOnInteraction: false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      0: {
        slidesPerView: 2,
        spaceBetween: 10,
      },
      769: {
        slidesPerView: 3,
        spaceBetween: 20,
      },
    },
  });
}

document.addEventListener("DOMContentLoaded", initSwiper);
