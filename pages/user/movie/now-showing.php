<div id="now-showing">
  <h2 class="division-title">NOW SHOWING</h2>
  <main class="page-content">
  <!-- Cards -->
  <?php
      $connection = connect();

        $movie = new Movies();
        $movies = $movie->viewCinema($connection);

        while ($row = $movies->fetch_assoc()) {
          $movieId = $row['movieId'];
          $cinemaid = $row['cinemaId'];
          if($row['archive']==1){
            if($row['status'] == 1){
              if($row['isActive'] == 1){

                echo "<div class='movie' data-movie-id='$movieId' data-cinema-id='$cinemaid'>";       
                echo "<div class='menu'><span class='cinema'>{$row['name']}</span></div>";
                echo "<div class='movie-img' style='background-image: url({$row['poster']});'></div>";
                echo "<div class='text-movie-cont'>";
                echo "<div class='mr-grid'>";
                echo "<div class='col1'>";
                echo "<h1>{$row['title']}";
                echo "<ul class='movie-gen'>";
                echo "<li>{$row['rating']}  /</li>";
                echo "<li>{$row['duration']}  /</li>";
                echo "<li>{$row['genre']}</li>";
                echo "</ul>";
                echo "</div>";
                echo "</div>";
                echo "<div class='mr-grid summary-row'>";
                echo "<div class='col2'>";
                echo "<h5>MOVIE RATING</h5>";
                echo "</div>";
                echo "<div class='col2'>";
                echo "<ul class='movie-likes'>";
                echo "<li>7.8/10</li>";
                echo "</ul>";
                echo "</div>";
                echo "</div>";
                echo "<div class='mr-grid actors-row'>";
                echo "<div class='col1'>";
                echo "<p class='movie-actors'>{$row['cast']}</p>";
                echo "</div>";
                echo "</div>";
                echo "<div class='mr-grid action-row'>";
                echo "<div class='col2'>";
                /* echo "<a href=''><div class='buy-btn'><h3>BUY TICKETS</h3></div></a>"; */
                echo "</div>";
                echo "<div class='col2'>";
                echo "<a href='movie-details.php?movieid=$movieId&cinemaid=$cinemaid'><div class='details-btn'><h3><u>MORE DETAILS</u></h3></div></a>";
                echo "</div>";
                echo "</div>";
                echo "</div>";
                echo "</div>";
              }
            }  
          }    
        }
  ?>
     


  </main>
</div>