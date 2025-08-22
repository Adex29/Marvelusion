const movieCards = document.getElementsByClassName("movie");
for (let i = 0; i < movieCards.length; i++) {
  movieCards[i].addEventListener("click", function() {
    const movieId = movieCards[i].getAttribute("data-movie-id");
    const cinemaId = movieCards[i].getAttribute("data-cinema-id");
    window.location.href = "movie-details.php?movieid=" + movieId + '&cinemaid=' + cinemaId;
    /* window.location.href = "movie-details.php"; */
  });
};