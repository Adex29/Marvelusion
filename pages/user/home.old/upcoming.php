<!-- UPCOMING MOVIES -->
  <div class="upcoming">
    <h2 class="division-title">UPCOMING</h2>

    <!-- Slider main container -->
    <div class="swiper-container container2">
      <div class="swiper-wrapper">
        <!-- Slides -->
        <?php
          require_once('../../../classes/movies.php');
          require_once('../../../database/ConnectDB.php');
          $connection = connect();

          $movie = new Movies();
          $movies = $movie->viewCinema($connection);

          // loop through movies and generate table rows
          while ($row = $movies->fetch_assoc()) {
            $movieid = $row['movieId'];
            if($row['archive']==1){
              if($row['status'] == 0){
                 if($row['isActive'] == 1){
                    echo " <div class='swiper-slide slide2'>";
                    echo " <div class='picture'>";
                    echo "  <img src='{$row['poster']}' alt=''>";
                    echo "</div>";
                    echo "<div class='detail'>";
                    echo "<h3>{$row['title']}</h3>";
                    echo "<span>{$row['start_date']}</span>";
                    echo "</div>";
                    echo "</div>";
                }
              }
            }    
          }
        ?>
      </div>
      <!-- If we need pagination -->
      <div class="swiper-pagination"></div>

      <!-- If we need navigation buttons -->
         <!--  <div class="swiper-button-prev"></div>
          <div class="swiper-button-next"></div> -->
    </div>
  </div>