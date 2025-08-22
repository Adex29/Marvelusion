let swiper2 = new Swiper(".container2", {
  effect: "coverflow",
  grabCursor: true,
  centeredSlides: true,
  slidesPerView: "auto",
  coverflowEffect: {
    rotate: 20,
    stretch: 0,
    depth: 350,
    modifier: 1,
    slideShadows: true
  },
  pagination: {
    el: ".swiper-pagination"
  },
  autoplay: {
    delay: 3000, // change delay time in milliseconds as per your requirement
    disableOnInteraction: false // this will prevent autoplay from stopping when the user interacts with the swiper
  }
});
