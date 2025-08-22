<!-- NOW SHOWING -->
<div id="snow-showing">
    <h2 class="division-title">NOW SHOWING</h2>
    <main class="page-content">
      <!-- Cards -->

       <?php
          require_once('../../../classes/movies.php');
          require_once('../../../database/ConnectDB.php');
          $connection = connect();

          $movie = new Movies();
          $movies = $movie->viewMovie($connection);

          // loop through movies and generate table rows
          while ($row = $movies->fetch_assoc()) {
            $movieid = $row['movieId'];
            if($row['archive']==1){
              if($row['status'] == 1){
              echo " <div class='card' style='background-image: url({$row['poster']}); background-size: cover;'>";
              echo '<div class="menu"><span class="cinema">Cinema 1</span></div>';
              echo " <div class='content'>";
              echo " <h2 class='title'>{$row['title']}</h2>";
              echo "<p class='copy'>{$row['synopsis']}</p><button class='btn'>Buy Tickets</button>";
              echo "</div>";
              echo "</div>";
              }
             
            }    
          }
        ?>
      <div class="card" style="background-image: url(../../../resources/images/movie_poster/1.jpeg); background-size: cover;">
        <div class='menu'><span class='cinema'>Cinema 1</span></div>
        <div class="content">
          <h2 class="title">Avengers Age of Ultron</h2>
          <p class="copy">Check out all of these gorgeous mountain trips with beautiful views of, you guessed it, the mountains</p><button class="btn">Buy Tickets</button>
        </div>
      </div>


    <!--  <div class="card" style="background-image: url(../../../resources/images/movie_poster/2.jpeg); background-size: cover;">
        <div class="content">
          <h2 class="title">Ang Probinsyano</h2>
          <p class="copy">Plan your next beach trip with these fabulous destinations</p><button class="btn">Buy Tickets</button>
        </div>
      </div>
      <div class="card" style="background-image: url(../../../resources/images/movie_poster/3.jpeg); background-size: cover;">
        <div class="content">
          <h2 class="title">Captain Marvel</h2>
          <p class="copy">It's the desert you've always dreamed of</p><button class="btn">Buy Tickets</button>
        </div>
      </div>
      <div class="card" style="background-image: url(../../../resources/images/movie_poster/4.jpeg); background-size: cover;">
        <div class="content">
          <h2 class="title">Must Be Love</h2>
          <p class="copy">Seriously, straight up, just blast off into outer space today</p><button class="btn">Buy Tickets</button>
        </div>
      </div>
      <div class="card" style="background-image: url(../../../resources/images/movie_poster/5.jpeg); background-size: cover;">
        <div class="content">
          <h2 class="title">Thor Ragnarok</h2>
          <p class="copy">Seriously, straight up, just blast off into outer space today</p><button class="btn">Buy Tickets</button>
        </div>
      </div> -->
    </main>
  </div>