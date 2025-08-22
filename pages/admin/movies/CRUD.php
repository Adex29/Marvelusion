<div>
  <div class="">
    <div class="">
      <div class="table-header">
        <div class="">
          <h2>Manage Movies</h2>
        </div>
        <div class="">
          <button class="add"><span class="btn-green">Add New Movie</span></button>
          <!-- <a href="" class="btn-green"><span>Add New Movie</span></a> -->
          <!-- <a href="" class="btn-del"><span>Delete</span></a> -->
        </div>
      </div>
    </div>
  
    <table>
      <thead>
        <tr>
          <th>Image</th>
          <th>Title</th>
          <th>Duration</th>
          <th>Status</th>
          <th style="text-align: center;">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
            /* require '../../../classes/movies.php';
            require '../../../database/ConnectDB.php'; */
            $connection = connect();

            $movie = new Movies();
            $movies = $movie->viewMovie($connection);

            // loop through movies and generate table rows
            while ($row = $movies->fetch_assoc()) {
              $movieid = $row['movieId'];
              if($row['archive']==1){
                echo "<tr>";
                echo "<td><img class='movie-poster' src='{$row['poster']}' alt=''></td>";
                echo "<td>{$row['title']}</td>";
                echo "<td>{$row['duration']} mins</td>";
                if($row['status'] == 1){
                  echo "<td>showing</td>";
                }else{
                  echo "<td>upcoming</td>";
                }
                
                echo "<td>";
                echo "<span class='action'>";
                echo "<button data-movie-id =" . $row['movieId'] . " class='edit'><img src='../../../resources/icons/edit.png' alt='' width='25px'></button>";
                echo "<button data-movie-id =" . $row['movieId'] . " class='delete'><img src='../../../resources/icons/delete.png' alt='' width='25px'></button>";
                echo "</span>";
                echo "</td>";
                echo "</tr>";
              }
              
            }
            
          ?>
        <tr>
          <td><img class="movie-poster" src="../../../resources/images/movie_poster/1.jpeg" alt=""></td>
          <td>Movie Title</td>
          <td>120 mins</td>
          <td>Status</td>
          <td>
            <span class="action">
            <button class="edit"><img src="../../../resources/icons/edit.png" alt="" width="25px"></button>
              <button class="delete"><img src="../../../resources/icons/delete.png" alt="" width="25px"></button>
            </span>
          </td>
        </tr>
          
      </tbody>
    </table>
  </div>
</div>