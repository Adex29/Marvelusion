<div>
  <div class="">
    <div class="">
      <div class="table-header">
        <div class="">
          <h2>Manage Cinemas</h2>
        </div>
        <div class="">
          <button class="add"><span class="btn-green">Add New Cinema</span></button>
        </div>
      </div>
    </div>
    <table>
      <thead>
        <tr>
          <th>Cinema</th>
          <th>Movie</th>
          <th>Start</th>
          <th>End</th>
          <th>Availability</th>
          <th style="text-align: center;">Action</th>
        </tr>
      </thead>
      <tbody>
        <!-- row -->

         <?php

            $connection = connect();
            $cinema = new Cinemas();
            $cinemas = $cinema->viewCinema($connection);
            $num_result = $cinemas->num_rows;

            for($i=0; $i<$num_result; $i++) {
              $row = $cinemas->fetch_assoc();
              if($row['archive'] == 1){
                $active = ($row['isActive']) ? 'checked' : '';
                echo "<tr>
                      <td>{$row['name']}</td>
                      <td>{$row['title']}</td>
                      <td>{$row['start_date']}</td>
                      <td>{$row['end_date']}</td>
                      <td>
                      <input id='cinema$i' data-id='" . $row['cinemaId'] . "' class='check-box' type='checkbox'" . $active . ">
                        <label for='cinema$i' class='check-trail'>
                          <span class='check-handler'></span>
                        </label>
                      </td>
                      <td>
                        <span class='action'>
                          <button data-cinema-id =" . $row['cinemaId'] . " class='edit'><img src='../../../resources/icons/edit.png' alt='' width='25px'></button>
                          <button data-cinema-id =" . $row['cinemaId'] . " class='delete'><img src='../../../resources/icons/delete.png' alt='' width='25px'></button>
                        </span>
                      </td>
                    </tr>
                  ";
              }
            }
            ?>
       
      </tbody>
    </table>
  </div>
</div>