<!-- Add Modal HTML -->
<div id="addMovieModal" class="modal-container">
  <div class="">
      <div class="">
      <form action="" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h4 class="">Add Movie</h4>
          <button type="button" class="close">&times;</button>
        </div>
        <div class="modal-body">
            <div class="poster-container">
                <div class="poster">
                    <img id="img-preview-add" src="../../../resources/placeholders/movie-poster-placeholder.jpg" alt="">
                </div>
                <div class="upload-photo">
                  <span><input id="file-input-add" data-preview="img-preview-add" type="file" name="image" required></span>
                </div>
            </div>
            <div class="inputs-container">
                <div class="">
                    <label>Title</label>
                    <input type="text" class="" name="title" required>
                </div>
                <div class="">
                    <label>Duration</label>
                    <input type="text" class="" name="duration" required>
                </div>
                <div class="">
                    <label>Status</label>
                    <input type="text" class="" name="status" required>
                </div>
                <div class="">
                    <label>Director</label>
                    <input type="text" class="" name="director" required>
                </div>
                <div class="">
                    <label>Cast</label>
                    <input type="text" class="" name="cast" required>
                </div>
                <div class="">
                    <label>Rating Guide</label>
                    <input type="text" class="" name="rating" required>
                </div>    
                <div class="">
                    <label>genre</label>
                    <input type="text" class="" name="genre" required>
                </div> 
                <div class="">
                    <label>Trailer Link</label>
                    <input type="text" class="" name="trailer">
                </div>
                <div class="">
                    <label>Synopsis</label>
                    <textarea class="" name="synopsis" required></textarea>
                </div>          
            </div>
        </div>
        <div class="modal-footer">
          <input type="button" class="btn-default" value="Cancel">
          <input type="submit" name="add" class="btn-green" value="Add">
        </div>
      </form>

        <?php

            $connection = connect();
            if(isset($_POST['title'])){
                $title = $_POST['title'];
            }
            if(isset($_POST['duration'])){
                $duration = $_POST['duration'];
            }
            if(isset($_POST['status'])){
                $status = $_POST['status'];
            }
            if(isset($_POST['director'])){
                $director = $_POST['director'];
            }
            if(isset($_POST['cast'])){
                $cast = $_POST['cast'];
            }
            if(isset($_POST['synopsis'])){
                $synopsis = $_POST['synopsis'];
            }
            if(isset($_POST['poster'])){
                $poster = $_POST['poster'];
            }
            if(isset($_POST['rating'])){
                $rating = $_POST['rating'];
            }
            if(isset($_POST['genre'])){
                $genre = $_POST['genre'];
            }
            if(isset($_POST['trailer'])){
                $trailer = $_POST['trailer'];
            }
            

            if(isset($_FILES['image'])){
                $img_name = $_FILES['image']['name'];
                $img_size = $_FILES['image']['size'];
                $tmp_name = $_FILES['image']['tmp_name'];
                $error = $_FILES['image']['error'];

                // Check for upload errors
                if ($error !== UPLOAD_ERR_OK) {
                    echo "Upload failed with error code " . $error;
                } else {
                    // Check file size limit
                    if ($img_size > 12500000) {
                        echo "File size exceeds limit";
                    } else {
                        // Check file extension
                        $ext = pathinfo($img_name, PATHINFO_EXTENSION);
                        $valid_ext = array('jpg', 'jpeg', 'png', 'gif');
                        if (!in_array($ext, $valid_ext)) {
                            echo "Invalid file extension";
                        } else {
                            $poster = "../../../resources/images/movie_poster/$img_name";
                            move_uploaded_file($tmp_name, $poster);
                        }
                    }
                }
            }

            

            if(isset($_POST['add'])){
                $movie = new Movies("$title", "$synopsis", "$cast", "$director", "$duration", "$status", "$poster", "$rating", "$genre", "$trailer");
                $movie->addMovie($connection);
                echo "<meta http-equiv='refresh' content='0;url=movie.php'>";
                $connection->close();
                exit();
            }
        ?>

    </div>
  </div>
</div>

<!-- Edit Modal HTML -->
<div id="editMovieModal" class="modal-container">
<div class="">
      <div class="">
        <form action="" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h4 class="">Edit Movie</h4>
          <button type="button" class="close">&times;</button>
        </div>
        <div id="edit-modal-body" class="modal-body">
            
        </div>
        <div class="modal-footer">
          <input type="button" class="btn-default" value="Cancel">
          <input type="submit" name="edit" class="btn-yellow" value="Update">
        </div>
      </form>
       <?php
            if(isset($_POST['edit'])){
                if(isset($_POST['movieId'])){
                    $movieid = $_POST['movieId'];
                }
                
                $movie = new Movies("$title", "$synopsis", "$cast", "$director", "$duration", "$status", "$poster", "$rating", "$genre", "$trailer");
                $movie->editMovie($connection, $movieid);
                echo "<meta http-equiv='refresh' content='0;url=movie.php'>";
                $connection->close();
                exit();
            } 
        ?>
    </div>
  </div>
</div>

<!-- Delete Modal HTML -->
<div id="deleteMovieModal" class="modal-container">
  <div class="">
    <div class="">
      <form action="" method="get">
        <div class="modal-header">
          <h4 class="">Delete Movie</h4>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        </div>
        <div id="delete-modal-body" class="modal-body">
          <p>Are you sure you want to delete this Movie?</p>
          <p class="text-warning"><small>This action cannot be undone.</small></p>
        </div>
        <div class="modal-footer">
          <input type="button" class="btn-default" value="Cancel">
          <input id="delete" type="submit" name="delete" class="btn-red" value="Delete">
        </div>
      </form>

      
    </div>
  </div>
</div>

<!-- Page Mask -->
<div id="page-mask" class="transition"></div>