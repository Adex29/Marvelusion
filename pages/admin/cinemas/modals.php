

<!-- Add Modal HTML -->
<div id="addCinemaModal" class="modal-container">
  <div class="">
      <div class="">
      <form action="" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h4 class="">Add Cinema</h4>
          <button type="button" class="close">&times;</button>
        </div>
        <div class="modal-body">
            <div class="inputs-container">
                <div class="">
                    <label>Cinema Name</label>
                    <input type="text" class="" name="name" required>
                </div>
                <div class="">
                    <label>Ticket Price</label>
                    <input type="text" class="" name="price" required>
                </div>
                <div class="">
                    <label>Start Date</label>
                    <input type="date" class="" name="start" required>
                </div>
                <div>
                <label>End Date</label>
                    <input type="date" class="" name="end" required>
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
        </div>
        <div class="modal-footer">
          <input type="button" class="btn-default" value="Cancel">
          <input type="submit" name="add" class="btn-green" value="Add">
        </div>
      </form>

      <?php
            //  require '../../../database/ConnectDB.php';
      //      $connection = connect();

            if(isset($_POST['name'])){
                $name = $_POST['name'];
            }
            if(isset($_POST['price'])){
                $price = $_POST['price'];
            }
             if(isset($_POST['movieId'])){
                $movieId = $_POST['movieId'];
            }
            if(isset($_POST['start'])){
                $start = $_POST['start'];
            }
            if(isset($_POST['end'])){
                $end = $_POST['end'];
            }
            


             if(isset($_POST['add'])){
                $cinema = new Cinemas($name, $movieId, $price, $start, $end);
                $cinema->addCinema($connection);
                echo "<meta http-equiv='refresh' content='0;url=cinemas.php'>";
                $connection->close();
                exit();
            }
        ?>
    </div>
  </div>
</div>

<!-- Edit Modal HTML -->
<div id="editCinemaModal" class="modal-container">
<div class="">
      <div class="">
        <form action="" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h4 class="">Edit Cinema</h4>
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

            if(isset($_POST['cinemaId'])){
                $cinemaId = $_POST['cinemaId'];
            }
                
            if(isset($_POST['edit'])){
            $cinema = new Cinemas($name, $movieId, $price, $start, $end);
            $cinema->editCinema($connection, $cinemaId);
            echo "<meta http-equiv='refresh' content='0;url=cinemas.php'>";
            $connection->close();
            exit();
            }

        ?>
    </div>
  </div>
</div>

<!-- Delete Modal HTML -->
<div id="deleteCinemaModal" class="modal-container">
  <div class="">
    <div class="">
      <form action="" method="get">
        <div class="modal-header">
          <h4 class="">Delete Cinema</h4>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        </div>
        <div id="delete-modal-body" class="modal-body">
          <p>Are you sure you want to delete this Cinema?</p>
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