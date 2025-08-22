/* Swiper 1 */
let interleaveOffset = 0.5;

let swiperOptions = {
  loop: true,
  speed: 1000,
  grabCursor: true,
  watchSlidesProgress: true,
  mousewheelControl: true,
  keyboardControl: true,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev"
  },
  autoplay: {
    delay: 5000, // Change the value as per your need
    disableOnInteraction: false // Set to false to allow autoplay even when the user interacts with the slider
  },
  on: {
    progress: function() {
      let swiper = this;
      for (let i = 0; i < swiper.slides.length; i++) {
        let slideProgress = swiper.slides[i].progress;
        let innerOffset = swiper.width * interleaveOffset;
        let innerTranslate = slideProgress * innerOffset;
        swiper.slides[i].querySelector(".slide-inner").style.transform =
          "translate3d(" + innerTranslate + "px, 0, 0)";
      }      
    },
    touchStart: function() {
      let swiper = this;
      for (let i = 0; i < swiper.slides.length; i++) {
        swiper.slides[i].style.transition = "";
      }
    },
    setTransition: function(speed) {
      let swiper = this;
      for (let i = 0; i < swiper.slides.length; i++) {
        swiper.slides[i].style.transition = speed + "ms";
        swiper.slides[i].querySelector(".slide-inner").style.transition =
          speed + "ms";
      }
    }
  }
};

let swiper = new Swiper(".container1", swiperOptions);

/* End of Swiper 1 */

/* SWIPER2 */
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
    delay: 3000, 
    disableOnInteraction: false 
  }
});

const movieCards = document.getElementsByClassName("card");
for (let i = 0; i < movieCards.length; i++) {
  movieCards[i].addEventListener("click", function() {
    const movieId = movieCards[i].getAttribute("data-movie-id");
    const cinemaId = movieCards[i].getAttribute("data-cinema-id");
    window.location.href = "../movie/movie-details.php?movieid=" + movieId + '&cinemaid=' + cinemaId;
    /* window.location.href = "movie-details.php"; */                                                                                                                                                                                                                                                                                                                                                                                                                                             
  });
};