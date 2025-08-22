const movieCards = document.getElementsByClassName("movie");
for (let i = 0; i < movieCards.length; i++) {
  movieCards[i].addEventListener("click", function() {
    const movieId = movieCards[i].getAttribute("data-movie-id");
    window.location.href = "movie-details.php?movieid=" + movieId;
    /* window.location.href = "movie-details.php"; */
    console.log(movieId);
  });
};


const watch = document.getElementById('watch-trailer');
const ticket = document.getElementById('buy-ticket');
const pageMask = document.getElementById('page-mask');

const trailer = document.getElementById('trailer-container');
const ticketModal = document.getElementById('ticket-modal');
const iframe = document.getElementById('trailer');


watch.addEventListener('click', () => {
    trailer.classList.toggle('show');
    pageMask.classList.toggle('page-mask');
    iframe.src = "https://www.youtube.com/embed/tmeOjFno6Do?autoplay=1"
});

ticket.addEventListener('click', () => {
  ticketModal.classList.toggle('show');
  pageMask.classList.toggle('page-mask');
  /* iframe.src = "https://www.youtube.com/embed/tmeOjFno6Do?autoplay=1" */
});

const closeButtons = document.querySelectorAll('.close');

closeButtons.forEach(function(button) {
  button.addEventListener('click', function() {
    pageMask.classList.toggle('page-mask');
    ticketModal.classList.remove('show');
  });
});


const container = document.getElementById('page-mask');
window.addEventListener('click', function(event) {
  if (container.contains(event.target)) {
    pageMask.classList.remove('page-mask');
    trailer.classList.remove('show');
    ticketModal.classList.remove('show');
    iframe.src = ""
    console.log("Found Me");
  }
});



let modal = document.getElementById('trailer-container');

// Pause the video when the modal is hidden
modal.addEventListener('click', function (event) {
  if (event.target === modal) {
      
  }
});
// Play the video when the modal is shown
modal.addEventListener('click', function (event) {
  if (event.target === modal) {
      
  }
});

function pleaseLogin(){
  pageMask.classList.add('page-mask');
}

