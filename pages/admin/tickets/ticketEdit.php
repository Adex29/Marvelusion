<?php
    require '../../../classes/movies.php';
    require '../../../database/ConnectDB.php';
    $connection = connect();
    $movieID = $_POST['movieID'];
    $movie = new Movies();
    $movies = $movie->viewIndivMovie($connection, $movieID);
    while($row = $movies->fetch_assoc()){
?>
<div class="inputs-container">
    <div class="">
        <label>Cinema Name</label>
        <input type="text" class="" name="title" required>
    </div>
    <div class="">
        <label>Movie</label>
        <select>
            <option value="movie-id-1">Movie Name 1</option>
            <option value="movie-id-2">Movie Name 2</option>
            <option value="movie-id-3">Movie Name 3</option>
            <option value="movie-id-4">Movie Name 4</option>
        </select>
    </div>
</div>
 
<?php } ?>