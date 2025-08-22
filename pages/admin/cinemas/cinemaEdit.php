<?php
    require '../../../classes/movies.php';
    require '../../../classes/cinemas.php';
    require '../../../database/ConnectDB.php';
    $connection = connect();
    $cinemaId = $_POST['cinemaId'];
    $cinema = new Cinemas();
    $cinemas = $cinema->viewIndivCinema($connection, $cinemaId);
    while($row = $cinemas->fetch_assoc()){
?>
<div class="inputs-container">
                <div class="">
                    <label>Cinema Name</label>
                    <input type="text" class="" name="name" value="<?php echo $row['name'] ?>" required>
                    <input type="hidden" class="" name="cinemaId" value="<?php echo $row['cinemaId'] ?>" required>
                </div>
                <div class="">
                    <label>Ticket Price</label>
                    <input type="text" class="" name="price" value="<?php echo $row['ticket_price'] ?>" required>
                </div>
                <div class="">
                    <label>Start Date</label>
                    <input type="date" class="" name="start" value="<?php echo $row['start_date'] ?>" required>
                </div>
                <div>
                <label>End Date</label>
                    <input type="date" class="" name="end" value="<?php echo $row['end_date'] ?>" required>
                </div>
                <div class="">
                    <label>Movie</label>
                    <select name="movieId">
                        <?php
                            $connection = connect();
                            $movie = new Movies();
                                $movies = $movie->viewMovie($connection);

                                // loop through movies and generate table rows
                                while ($row = $movies->fetch_assoc()) {
                                    if($row['archive']==1){
                                        if($row['status'] == 1){
                                            echo "<option value='{$row['movieId']}'>{$row['title']}</option>";
                                        } 
                                    }    
                                }
                        ?>
                    </select>
                </div>
            </div>
 
<?php } ?>