<div>
  <div class="">
    <div class="">
      <div class="table-header">
        <div class="">
          <h2>Manage Promo Slider</h2>
        </div>
        <div class="">
          <button class="add"><span class="btn-green">Add New Promo Slider</span></button>
        </div>
      </div>
    </div>
    <table>
      <thead>
        <tr>
          <th>Image</th>
          <th>Name</th>
          <th>Availability</th>
          <th style="text-align: center;">Action</th>
        </tr>
      </thead>
      <tbody>
        <!-- row -->

      <?php
      $connection = connect();
      $promo = new Promos();
      $i = 0;
      $promos = $promo->viewPromo($connection);
      while ($row = $promos->fetch_assoc()) {
      
        if($row['archive'] == 1){
          $active = ($row['isActive']) ? 'checked' : '';
          echo "<tr>
                <td><img class='promo-slider' src='{$row['image']}' alt=''></td>
                <td>{$row['name']}</td>
                <td>
                  <input id='food$i' data-promo-id='" . $row['promoId'] . "' class='check-box' type='checkbox'" . $active . ">
                  <label for='food$i' class='check-trail'>
                    <span class='check-handler'></span>
                  </label>
                </td>
                <td>
                  <span class='action'>
                  <button data-promo-id =" . $row['promoId'] . " class='edit'><img src='../../../resources/icons/edit.png' alt='' width='25px'></button>
                  <button data-promo-id =" . $row['promoId'] . " class='delete'><img src='../../../resources/icons/delete.png' alt='' width='25px'></button>
                  </span>
                </td>
                </tr>";
         }
         $i++;
       }
      ?>

        
      </tbody>
    </table>
  </div>
</div>