const movieCards = document.getElementsByClassName("movie");
  for (let i = 0; i < movieCards.length; i++) {
    movieCards[i].addEventListener("click", function() {
      /* const movieId = this.getAttribute("data-movie-id"); */
      /* window.location.href = "movie.html?id=" + movieId; */
      window.location.href = "movie-details.php";
    });
  };