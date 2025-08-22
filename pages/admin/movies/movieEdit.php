<?php
    require '../../../classes/movies.php';
    require '../../../database/ConnectDB.php';
    $connection = connect();
    $movieID = $_POST['movieID'];
    $movie = new Movies();
    $movies = $movie->viewIndivMovie($connection, $movieID);
    while($row = $movies->fetch_assoc()){
?>
<div class="poster-container">
    <div class="poster">
        <img id="img-preview-edit" src="<?php echo $row['poster'] ?>" alt="">
    </div>
    <div class="upload-photo">
        <span><input id="file-input-edit" data-preview="img-preview-edit" type="file" name="image"></span>
    </div>
</div>
<div class="inputs-container">
    <div>
    <input type="hidden" name="movieId" value="<?php echo $row['movieId'] ?>" readonly>
    <label>Title</label>
    <input type="text" name="title" value="<?php echo $row['title'] ?>" required>
    </div>
    <div>
    <label>Duration</label>
    <input type="text" name="duration" value="<?php echo $row['duration'] ?>" required>
    </div>
    <div>
    <label>Status</label>
    <input type="text" name="status" value="<?php echo $row['status'] ?>" required>
    </div>
    <div>
    <label>Director</label>
    <input type="text" name="director" value="<?php echo $row['director'] ?>" required>
    </div>
    <div>
    <label>Cast</label>
    <input type="text" name="cast" value="<?php echo $row['cast'] ?>" required>
    </div>
    <div>
    <label>Rating Guide</label>
    <input type="text" name="rating" value="<?php echo $row['rating'] ?>" required>
    </div>
    <div>
    <label>Genre</label>
    <input type="text" name="genre" value="<?php echo $row['genre'] ?>" required>
    </div>
    <div>
    <label>Trailer Link</label>
    <input type="text" name="trailer" value="<?php echo $row['trailer'] ?>" required>
    </div>
    <div>
    <label>Synopsis</label>
    <textarea name="synopsis" required><?php echo $row['synopsis'] ?></textarea>
    </div>
    <input type="hidden" name="poster" value="<?php echo $row['poster'] ?>">
</div>
 
<?php } ?>